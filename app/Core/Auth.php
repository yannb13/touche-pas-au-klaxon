<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Auth via session.
 */
final class Auth
{
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return self::user() !== null; }
    public static function isAdmin(): bool { return (bool)(self::user()['is_admin'] ?? false); }

    public static function login(array $user): void { $_SESSION['user'] = $user; }
    public static function logout(): void { unset($_SESSION['user']); }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flash::set('warning', 'Veuillez vous connecter.');
            Response::redirect('/login');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            Flash::set('danger', 'Accès refusé.');
            Response::redirect('/');
        }
    }
}