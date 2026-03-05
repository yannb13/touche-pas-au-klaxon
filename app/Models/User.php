<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\App;

final class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = App::db()->pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function all(): array
    {
        return App::db()->pdo()
            ->query('SELECT id,last_name,first_name,phone,email,is_admin FROM users ORDER BY last_name, first_name')
            ->fetchAll();
    }
}