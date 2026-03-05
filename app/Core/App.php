<?php
declare(strict_types=1);

namespace App\Core;

use Dotenv\Dotenv;
use Buki\Router\Router;

/**
 * Boot app : env + session + router.
 */
final class App
{
    private static string $root;
    private static Router $router;

    public static function boot(string $root): void
    {
        self::$root = $root;

        if (is_file(self::$root . '/.env')) {
            Dotenv::createImmutable(self::$root)->safeLoad();
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        self::$router = new Router([
            'paths' => ['views' => self::$root . '/app/Views'],
            'base_folder' => '/touche-pas-au-klaxon/public',
        ]);
    }

    public static function root(): string { return self::$root; }
    public static function router(): Router { return self::$router; }
    public static function db(): Database { return Database::instance(); }
}