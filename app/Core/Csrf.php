<?php
declare(strict_types=1);

namespace App\Core;

/**
 * CSRF minimal (POST).
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(16));
        }
        return (string)$_SESSION['_csrf'];
    }

    public static function check(?string $token): void
    {
        $session = $_SESSION['_csrf'] ?? null;
        if (!$token || !$session || !hash_equals((string)$session, (string)$token)) {
            Flash::set('danger', 'Jeton CSRF invalide.');
            Response::redirect('/');
        }
    }
}