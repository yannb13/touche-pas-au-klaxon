<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

final class TripWriteTest extends TestCase
{
    private \PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        $this->pdo->exec('
            CREATE TABLE trips (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                departure_agency_id INTEGER NOT NULL,
                arrival_agency_id INTEGER NOT NULL,
                departure_at TEXT NOT NULL,
                arrival_at TEXT NOT NULL,
                total_seats INTEGER NOT NULL,
                available_seats INTEGER NOT NULL
            );
        ');
    }

    public function testCreateTrip(): void
    {
        $repo = new TripRepo($this->pdo);

        $id = $repo->create([
            "user_id" => 1,
            "departure_agency_id" => 1,
            "arrival_agency_id" => 2,
            "departure_at" => "2030-01-01 08:00:00",
            "arrival_at" => "2030-01-01 10:00:00",
            "total_seats" => 3,
            "available_seats" => 2,
        ]);

        $this->assertGreaterThan(0, $id);

        $row = $this->pdo->query('SELECT * FROM trips WHERE id='.(int)$id)->fetch(\PDO::FETCH_ASSOC);
        $this->assertSame("2030-01-01 08:00:00", $row["departure_at"]);
        $this->assertSame(2, (int)$row["available_seats"]);
    }

    public function testDeleteTrip(): void
    {
        $repo = new TripRepo($this->pdo);

        $id = $repo->create([
            "user_id" => 1,
            "departure_agency_id" => 1,
            "arrival_agency_id" => 2,
            "departure_at" => "2030-01-01 08:00:00",
            "arrival_at" => "2030-01-01 10:00:00",
            "total_seats" => 3,
            "available_seats" => 2,
        ]);

        $repo->delete($id);

        $count = (int)$this->pdo->query('SELECT COUNT(*) FROM trips WHERE id='.(int)$id)->fetchColumn();
        $this->assertSame(0, $count);
    }
}

final class TripRepo
{
    public function __construct(private \PDO $pdo) {}

    /** @param array<string,mixed> $data */
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('
          INSERT INTO trips(user_id, departure_agency_id, arrival_agency_id, departure_at, arrival_at, total_seats, available_seats)
          VALUES(:user_id,:departure_agency_id,:arrival_agency_id,:departure_at,:arrival_at,:total_seats,:available_seats)
        ');
        $stmt->execute($data);
        return (int)$this->pdo->lastInsertId();
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM trips WHERE id=:id');
        $stmt->execute(['id' => $id]);
    }
}