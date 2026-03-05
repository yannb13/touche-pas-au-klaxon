<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\App;

final class Trip
{
    /**
     * Page d'accueil :
     * - trajets futurs
     * - places dispo > 0
     * - tri par départ croissant
     */
    public static function upcomingWithSeats(): array
    {
        $sql = "
            SELECT t.*,
                a1.name AS departure_agency,
                a2.name AS arrival_agency,
                u.first_name AS author_first_name,
                u.last_name AS author_last_name
            FROM trips t
            JOIN agencies a1 ON a1.id = t.departure_agency_id
            JOIN agencies a2 ON a2.id = t.arrival_agency_id
            JOIN users u ON u.id = t.user_id
            WHERE t.departure_at >= NOW()
              AND t.available_seats > 0
            ORDER BY t.departure_at ASC
        ";
        return App::db()->pdo()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $sql = "
            SELECT t.*,
                a1.name AS departure_agency,
                a2.name AS arrival_agency,
                u.first_name AS author_first_name,
                u.last_name AS author_last_name,
                u.phone AS author_phone,
                u.email AS author_email
            FROM trips t
            JOIN agencies a1 ON a1.id = t.departure_agency_id
            JOIN agencies a2 ON a2.id = t.arrival_agency_id
            JOIN users u ON u.id = t.user_id
            WHERE t.id = :id
            LIMIT 1
        ";
        $stmt = App::db()->pdo()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function all(): array
    {
        $sql = "
            SELECT t.*,
                a1.name AS departure_agency,
                a2.name AS arrival_agency,
                u.first_name AS author_first_name,
                u.last_name AS author_last_name
            FROM trips t
            JOIN agencies a1 ON a1.id = t.departure_agency_id
            JOIN agencies a2 ON a2.id = t.arrival_agency_id
            JOIN users u ON u.id = t.user_id
            ORDER BY t.departure_at DESC
        ";
        return App::db()->pdo()->query($sql)->fetchAll();
    }

    public static function create(array $data): int
    {
        $sql = "
            INSERT INTO trips(
                user_id, departure_agency_id, arrival_agency_id,
                departure_at, arrival_at,
                total_seats, available_seats
            ) VALUES (
                :user_id, :departure_agency_id, :arrival_agency_id,
                :departure_at, :arrival_at,
                :total_seats, :available_seats
            )
        ";
        $stmt = App::db()->pdo()->prepare($sql);
        $stmt->execute($data);
        return (int)App::db()->pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $sql = "
            UPDATE trips SET
                departure_agency_id=:departure_agency_id,
                arrival_agency_id=:arrival_agency_id,
                departure_at=:departure_at,
                arrival_at=:arrival_at,
                total_seats=:total_seats,
                available_seats=:available_seats
            WHERE id=:id
        ";
        $data['id'] = $id;
        $stmt = App::db()->pdo()->prepare($sql);
        $stmt->execute($data);
    }

    public static function delete(int $id): void
    {
        $stmt = App::db()->pdo()->prepare('DELETE FROM trips WHERE id=:id');
        $stmt->execute(['id' => $id]);
    }
    public static function findDetailsById(int $id): ?array
    {
        $pdo = \App\Core\Database::pdo();

        $sql = "
            SELECT
                t.id,
                t.total_seats,
                u.first_name AS author_first_name,
                u.last_name  AS author_last_name,
                u.email      AS author_email,
                u.phone      AS author_phone
            FROM trips t
            JOIN users u ON u.id = t.user_id
            WHERE t.id = :id
            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
