<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\App;

final class Agency
{
    public static function all(): array
    {
        return App::db()->pdo()->query('SELECT * FROM agencies ORDER BY name')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = App::db()->pdo()->prepare('SELECT * FROM agencies WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name): int
    {
        $stmt = App::db()->pdo()->prepare('INSERT INTO agencies(name) VALUES(:name)');
        $stmt->execute(['name' => $name]);
        return (int)App::db()->pdo()->lastInsertId();
    }

    public static function update(int $id, string $name): void
    {
        $stmt = App::db()->pdo()->prepare('UPDATE agencies SET name=:name WHERE id=:id');
        $stmt->execute(['id' => $id, 'name' => $name]);
    }

    public static function delete(int $id): void
    {
        $stmt = App::db()->pdo()->prepare('DELETE FROM agencies WHERE id=:id');
        $stmt->execute(['id' => $id]);
    }
}