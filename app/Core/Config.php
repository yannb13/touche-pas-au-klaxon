<?php
declare(strict_types=1);

namespace App\Core;

final class Config
{
    public static function basePath(): string
    {
        $base = $_ENV['BASE_PATH'] ?? '';
        $base = rtrim($base, '/');
        return $base;
    }

    public static function url(string $path = ''): string
    {
        $base = self::basePath();                 
        $path = '/' . ltrim($path, '/');          

        
        if ($base !== '' && str_starts_with($path, $base . '/')) {
            $path = substr($path, strlen($base));
            $path = '/' . ltrim($path, '/');
        }

        return rtrim($base, '/') . $path;
    }
}