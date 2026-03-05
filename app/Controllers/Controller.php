<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;

abstract class Controller
{
    protected function render(string $view, array $data = [], int $status = 200): void
    {
        Response::view($view, $data, $status);
    }
}