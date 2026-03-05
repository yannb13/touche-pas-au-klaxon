<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    public static function redirect(string $path): void
    {
    
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            header('Location: ' . $path);
            exit;
        }

        header('Location: ' . \App\Core\Config::url($path));
        exit;
    }

    public static function view(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        extract($data);

        $root = App::root();
        $flash = Flash::get();
        $authUser = Auth::user();

        require $root . '/app/Views/layout.php';
        exit;
    }

    public static function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}