<?php

function view(string $path,$title = '',$header = true,$footer= false, array $data = [])
{
    extract($data);
    $title = $title ?? null;
    if($header){
        require __DIR__ . "/../views/layouts/header.php";
    }
    require __DIR__ . "/../views/{$path}.php";

    if($footer){
        require __DIR__ . "/../views/layouts/footer.php";

    }
}

function redirect(string $url): void
{
    header("Location: {$url}");
    exit;
}

function abort404(): void
{
    http_response_code(404);
    view('errors/404','Not Found',false,false);
    exit;
}

function validate(array $data, array $rules): array
{
    $errors = [];
    foreach ($rules as $field => $rule) {
        $rulesArr = explode('|', $rule);

        foreach ($rulesArr as $r) {
            if ($r === 'required' && empty($data[$field])) {
                $errors[$field][]= 'This field is required';
            }

            if ($r === 'datetime' && !empty($data[$field])) {
                $d = date_create($data[$field]);
                if (!$d) {
                    $errors[$field][]= 'Invalid date/time format';
                }
            }

            if (strpos($r, 'max:') === 0 && !empty($data[$field])) {
                $max = (int) explode(':', $r)[1];
                if (strlen($data[$field]) > $max) {
                    $errors[$field][] = "Must not exceed $max characters";
                }
            }
        }
    }
    return $errors;
}
