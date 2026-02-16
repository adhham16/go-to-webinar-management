<?php

declare(strict_types=1);

use App\Controllers\RegistrantController;
use App\Controllers\WebinarController;
use App\Repositories\WebinarRepository;
use App\Repositories\RegistrantRepository;
use App\Services\WebinarService;

// ROUTES MAP
$routes = [
    ['GET',  '', 'WebinarController', 'index'],
    ['GET',  'webinar','WebinarController', 'index'],
    ['GET', 'webinar/create','WebinarController', 'createView'],
    ['POST', 'webinar/create','WebinarController', 'create'],
    ['GET', 'webinar/update/{id}','WebinarController', 'updateView'],
    ['POST', 'webinar/update/{id}','WebinarController', 'update'],
    ['POST', 'webinar/delete/{id}','WebinarController', 'delete'],

    ['GET',  'registrant', 'RegistrantController', 'index'],
    ['GET', 'registrant/create','RegistrantController', 'createView'],
    ['POST', 'registrant/create','RegistrantController', 'create'],
    ['POST', 'registrant/delete/{id}','RegistrantController', 'delete'],


];

// Parse URL
$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// Dependency Injection
$db = (new Database())->connect();


$webinarRepo = new WebinarRepository($db);
$gotoService = new \App\Services\GotoWebinarClientService($_ENV['GO_TO_CLIENT_ID'], $_ENV['GO_TO_CLIENT_SECRET'], $_ENV['GO_TO_BASIC_TOKEN'], $_ENV['GO_TO_PAT'], $_ENV['GO_TO_ORGANIZER_KEY']);
$webinarService = new WebinarService($webinarRepo, $gotoService);
$registrantRepo = new RegistrantRepository($db);
$registrantService = new \App\Services\RegistrantService($registrantRepo,$gotoService,$webinarRepo);
// Controllers
$controllers = [
    'WebinarController' => new WebinarController($webinarService),
    'RegistrantController' => new RegistrantController($registrantService,$webinarService),
];

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$method = $_SERVER['REQUEST_METHOD'];

// CSRF Validation
if ($method === 'POST') {

    $token = $_POST['_token'] ?? '';

    if (!$token || !hash_equals($_SESSION['csrf_token'], $token)) {
        throw new Exception('Invalid CSRF token');
    }
}

try {

    foreach ($routes as $route) {
        [$httpMethod, $path, $controllerName, $action] = $route;

        if ($httpMethod !== $method) continue;
        $pattern = preg_replace('#\{[a-zA-Z]+\}#', '([0-9]+)', $path);
        $pattern = "#^{$pattern}$#";

        if (preg_match($pattern, $uri, $matches)) {

            array_shift($matches);

            $controller = $controllers[$controllerName];
            $arg = (!empty($matches)) ? $matches[0] : null;
            $controller->$action($arg);

            exit;
        }
    }

    abort404();

} catch (Throwable $e) {
    echo $e->getMessage();
}

