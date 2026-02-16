<?php
declare(strict_types=1);

namespace App\Controllers;

use RuntimeException;

abstract class Controller
{

    public function __construct()
    {
    }

    public function __call(string $name, array $arguments)
    {
        if (method_exists($this, $name)) {
            return $this->$name(...$arguments);
        }

        throw new RuntimeException("Method {$name} not found in " . static::class);
    }

    protected function request(): array
    {
        $data = $_POST;
        if (empty($data)) {
            $data = json_decode(file_get_contents('php://input'), true) ?? [];
        }
        return $data;
    }
}
