<?php
declare(strict_types=1);

/**
 * Usage : php database/02_seed.php
 */

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

$root = realpath(__DIR__ . '/..');
if (is_file($root . '/.env')) {
    Dotenv::createImmutable($root)->safeLoad();
}

$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$port = $_ENV['DB_PORT'] ?? '3306';
$name = $_ENV['DB_NAME'] ?? 'klaxon';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? '';

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);

$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$agencies = [
    "Paris","Lyon","Marseille","Toulouse","Nice","Nantes","Strasbourg","Montpellier","Bordeaux","Lille","Rennes","Reims"
];

$users = [
    ["Martin","Alexandre","0612345678","alexandre.martin@email.fr"],
    ["Dubois","Sophie","0698765432","sophie.dubois@email.fr"],
    ["Bernard","Julien","0622446688","julien.bernard@email.fr"],
    ["Moreau","Camille","0611223344","camille.moreau@email.fr"],
    ["Lefèvre","Lucie","0777889900","lucie.lefevre@email.fr"],
    ["Leroy","Thomas","0655443322","thomas.leroy@email.fr"],
    ["Roux","Chloé","0633221199","chloe.roux@email.fr"],
    ["Petit","Maxime","0766778899","maxime.petit@email.fr"],
    ["Garnier","Laura","0688776655","laura.garnier@email.fr"],
    ["Dupuis","Antoine","0744556677","antoine.dupuis@email.fr"],
    ["Lefebvre","Emma","0699887766","emma.lefebvre@email.fr"],
    ["Fontaine","Louis","0655667788","louis.fontaine@email.fr"],
    ["Chevalier","Clara","0788990011","clara.chevalier@email.fr"],
    ["Robin","Nicolas","0644332211","nicolas.robin@email.fr"],
    ["Gauthier","Marine","0677889922","marine.gauthier@email.fr"],
    ["Fournier","Pierre","0722334455","pierre.fournier@email.fr"],
    ["Girard","Sarah","0688665544","sarah.girard@email.fr"],
    ["Lambert","Hugo","0611223366","hugo.lambert@email.fr"],
    ["Masson","Julie","0733445566","julie.masson@email.fr"],
    ["Henry","Arthur","0666554433","arthur.henry@email.fr"]
];

$adminEmail = $_ENV['ADMIN_EMAIL'] ?? 'admin@klaxon.local';
$adminPass  = $_ENV['ADMIN_PASSWORD'] ?? 'admin123';

$pdo->beginTransaction();

try {
    $stmtAgency = $pdo->prepare('INSERT IGNORE INTO agencies(name) VALUES(:name)');
    foreach ($agencies as $a) $stmtAgency->execute(['name' => $a]);

    $stmtUser = $pdo->prepare('
        INSERT IGNORE INTO users(last_name, first_name, phone, email, password_hash, is_admin)
        VALUES(:last_name,:first_name,:phone,:email,:password_hash,:is_admin)'
    );

    foreach ($users as $u) {
        $stmtUser->execute([
            'last_name' => $u[0],
            'first_name' => $u[1],
            'phone' => $u[2],
            'email' => $u[3],
            'password_hash' => password_hash('password', PASSWORD_BCRYPT),
            'is_admin' => 0,
        ]);
    }

    $stmtUser->execute([
        'last_name' => 'Admin',
        'first_name' => 'Super',
        'phone' => '0102030405',
        'email' => $adminEmail,
        'password_hash' => password_hash($adminPass, PASSWORD_BCRYPT),
        'is_admin' => 1,
    ]);

    $rows = $pdo->query('SELECT id,name FROM agencies')->fetchAll();
    $byName = [];
    foreach ($rows as $r) $byName[$r['name']] = (int)$r['id'];

    $userId1 = (int)$pdo->query("SELECT id FROM users WHERE email='alexandre.martin@email.fr'")->fetchColumn();
    $userId2 = (int)$pdo->query("SELECT id FROM users WHERE email='sophie.dubois@email.fr'")->fetchColumn();

    $stmtTrip = $pdo->prepare('
        INSERT INTO trips(user_id, departure_agency_id, arrival_agency_id, departure_at, arrival_at, total_seats, available_seats)
        VALUES(:user_id,:dep,:arr,:dep_at,:arr_at,:total,:avail)'
    );

    $now = new DateTimeImmutable('now');
    $dep1 = $now->modify('+1 day')->setTime(8, 0);
    $arr1 = $now->modify('+1 day')->setTime(12, 0);

    $dep2 = $now->modify('+2 days')->setTime(9, 30);
    $arr2 = $now->modify('+2 days')->setTime(11, 0);

    $dep3 = $now->modify('+3 days')->setTime(14, 0);
    $arr3 = $now->modify('+3 days')->setTime(18, 0);

    $stmtTrip->execute([
        'user_id' => $userId1,
        'dep' => $byName['Paris'],
        'arr' => $byName['Lyon'],
        'dep_at' => $dep1->format('Y-m-d H:i:s'),
        'arr_at' => $arr1->format('Y-m-d H:i:s'),
        'total' => 4,
        'avail' => 3,
    ]);

    $stmtTrip->execute([
        'user_id' => $userId2,
        'dep' => $byName['Nantes'],
        'arr' => $byName['Rennes'],
        'dep_at' => $dep2->format('Y-m-d H:i:s'),
        'arr_at' => $arr2->format('Y-m-d H:i:s'),
        'total' => 3,
        'avail' => 1,
    ]);

    $stmtTrip->execute([
        'user_id' => $userId2,
        'dep' => $byName['Lille'],
        'arr' => $byName['Reims'],
        'dep_at' => $dep3->format('Y-m-d H:i:s'),
        'arr_at' => $arr3->format('Y-m-d H:i:s'),
        'total' => 2,
        'avail' => 2,
    ]);

    $pdo->commit();
    echo "Seed OK\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    echo "Seed FAILED: ".$e->getMessage()."\n";
    exit(1);
}