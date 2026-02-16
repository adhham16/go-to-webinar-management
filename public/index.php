<?php
declare(strict_types=1);

//Session and Csrf

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__.'/../vendor/autoload.php';

require_once __DIR__ . '/../helpers/RouteHelper.php';
require_once __DIR__ . '/../routes.php';

