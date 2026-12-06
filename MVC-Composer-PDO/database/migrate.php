<?php

declare(strict_types=1);

/**
 * Tworzy tabele i zasiewa dane fikcyjne (czyste PDO).
 *
 *   php database/migrate.php
 */

require dirname(__DIR__) . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$port = $_ENV['DB_PORT'] ?? '3306';
$database = $_ENV['DB_DATABASE'] ?? 'composer_mvc_pdo';
$username = $_ENV['DB_USERNAME'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? '';

echo "Połączenie: {$database}" . PHP_EOL;

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $database),
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ],
    );
} catch (Throwable $e) {
    fwrite(STDERR, 'Błąd połączenia z MySQL: ' . $e->getMessage() . PHP_EOL);
    fwrite(STDERR, 'Uruchom database/sql/create_database.sql jako root i sprawdź .env' . PHP_EOL);
    exit(1);
}

echo 'Migracja: drop + create tables' . PHP_EOL;
$pdo->exec('SET FOREIGN_KEY_CHECKS=0');
$pdo->exec('DROP TABLE IF EXISTS customers_regon');
$pdo->exec('DROP TABLE IF EXISTS customers_pomoc');
$pdo->exec('DROP TABLE IF EXISTS customers');
$pdo->exec('SET FOREIGN_KEY_CHECKS=1');

$pdo->exec(<<<'SQL'
CREATE TABLE customers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    krs VARCHAR(10) NOT NULL,
    nip VARCHAR(10) NULL,
    street VARCHAR(255) NULL,
    postal_code VARCHAR(10) NULL,
    city VARCHAR(120) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY customers_krs_unique (krs)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

$pdo->exec(<<<'SQL'
CREATE TABLE customers_regon (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT UNSIGNED NOT NULL,
    regon VARCHAR(14) NOT NULL,
    legal_form VARCHAR(120) NULL,
    pkd_code VARCHAR(10) NULL,
    pkd_description VARCHAR(255) NULL,
    start_date DATE NULL,
    voivodeship VARCHAR(80) NULL,
    county VARCHAR(120) NULL,
    commune VARCHAR(120) NULL,
    employee_count INT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY customers_regon_regon_unique (regon),
    CONSTRAINT customers_regon_customer_id_foreign
        FOREIGN KEY (customer_id) REFERENCES customers (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

$pdo->exec(<<<'SQL'
CREATE TABLE customers_pomoc (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    beneficiary_name VARCHAR(255) NOT NULL,
    krs VARCHAR(10) NULL,
    nip VARCHAR(10) NULL,
    amount DECIMAL(12,2) NOT NULL,
    currency VARCHAR(3) NOT NULL DEFAULT 'PLN',
    granted_at DATE NOT NULL,
    program_name VARCHAR(255) NOT NULL,
    decision_number VARCHAR(64) NULL,
    granting_authority VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

echo 'Seeder: customers (200)' . PHP_EOL;
$prefixes = [
    'Alpha', 'Beta', 'Gamma', 'Delta', 'Nova', 'Prime', 'Vertex', 'Orbit',
    'Nexus', 'Quantum', 'Polar', 'Astra', 'Lumen', 'Forge', 'Summit',
    'Cascade', 'Harbor', 'Pioneer', 'Echo', 'Helix',
];
$cores = [
    'Tech', 'Soft', 'Data', 'Build', 'Trade', 'Logis', 'Med', 'Agro',
    'Energo', 'Finance', 'Media', 'Consult', 'Invest', 'Service', 'Group',
];
$suffixes = ['Sp. z o.o.', 'S.A.', 'Sp.j.', 'Sp.k.', 'Sp. p.'];
$cities = [
    ['Warszawa', '00-001'], ['Kraków', '30-001'], ['Wrocław', '50-001'],
    ['Poznań', '60-001'], ['Gdańsk', '80-001'], ['Łódź', '90-001'],
    ['Katowice', '40-001'], ['Lublin', '20-001'], ['Białystok', '15-001'],
    ['Szczecin', '70-001'], ['Bydgoszcz', '85-001'], ['Rzeszów', '35-001'],
];
$streets = [
    'ul. Kwiatowa', 'ul. Polna', 'ul. Słoneczna', 'ul. Lipowa', 'ul. Długa',
    'ul. Krótka', 'ul. Leśna', 'ul. Ogrodowa', 'al. Niepodległości', 'ul. Przemysłowa',
];

$now = date('Y-m-d H:i:s');
$usedKrs = [];
$insertCustomer = $pdo->prepare(
    'INSERT INTO customers (name, krs, nip, street, postal_code, city, created_at, updated_at)
     VALUES (:name, :krs, :nip, :street, :postal_code, :city, :created_at, :updated_at)',
);

for ($i = 1; $i <= 200; $i++) {
    do {
        $krs = str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
    } while (isset($usedKrs[$krs]));
    $usedKrs[$krs] = true;

    $city = $cities[array_rand($cities)];
    $insertCustomer->execute([
        'name' => sprintf(
            '%s %s %s',
            $prefixes[array_rand($prefixes)],
            $cores[array_rand($cores)],
            $suffixes[array_rand($suffixes)],
        ),
        'krs' => $krs,
        'nip' => str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
        'street' => $streets[array_rand($streets)] . ' ' . random_int(1, 120),
        'postal_code' => $city[1],
        'city' => $city[0],
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

echo 'Seeder: customers_regon (200)' . PHP_EOL;
$legalForms = [
    'SPÓŁKA Z OGRANICZONĄ ODPOWIEDZIALNOŚCIĄ',
    'SPÓŁKA AKCYJNA',
    'SPÓŁKA JAWNA',
    'SPÓŁKA KOMANDYTOWA',
    'SPÓŁKA PARTNERSKA',
];
$pkds = [
    ['62.01.Z', 'Działalność związana z oprogramowaniem'],
    ['62.02.Z', 'Działalność związana z doradztwem w zakresie informatyki'],
    ['46.19.Z', 'Działalność agentów zajmujących się sprzedażą towarów różnego rodzaju'],
    ['41.20.Z', 'Roboty budowlane związane ze wznoszeniem budynków mieszkalnych i niemieszkalnych'],
    ['49.41.Z', 'Transport drogowy towarów'],
    ['70.22.Z', 'Pozostałe doradztwo w zakresie prowadzenia działalności gospodarczej i zarządzania'],
    ['86.21.Z', 'Praktyka lekarska ogólna'],
    ['01.11.Z', 'Uprawa zbóż, roślin strączkowych i roślin oleistych na nasiona'],
    ['35.11.Z', 'Wytwarzanie energii elektrycznej'],
    ['58.29.Z', 'Działalność wydawnicza w zakresie pozostałego oprogramowania'],
];
$voivodeships = [
    'mazowieckie', 'małopolskie', 'dolnośląskie', 'wielkopolskie', 'pomorskie',
    'łódzkie', 'śląskie', 'lubelskie', 'podlaskie', 'zachodniopomorskie',
    'kujawsko-pomorskie', 'podkarpackie',
];

$customers = $pdo->query('SELECT id FROM customers ORDER BY id')->fetchAll();
$usedRegon = [];
$insertRegon = $pdo->prepare(
    'INSERT INTO customers_regon
        (customer_id, regon, legal_form, pkd_code, pkd_description, start_date,
         voivodeship, county, commune, employee_count, created_at, updated_at)
     VALUES
        (:customer_id, :regon, :legal_form, :pkd_code, :pkd_description, :start_date,
         :voivodeship, :county, :commune, :employee_count, :created_at, :updated_at)',
);

foreach ($customers as $customer) {
    do {
        $regon = str_pad((string) random_int(100000000, 999999999), 9, '0', STR_PAD_LEFT);
    } while (isset($usedRegon[$regon]));
    $usedRegon[$regon] = true;

    $pkd = $pkds[array_rand($pkds)];
    $start = (new DateTimeImmutable('2005-01-01'))
        ->modify('+' . random_int(0, 7000) . ' days')
        ->format('Y-m-d');

    $insertRegon->execute([
        'customer_id' => $customer['id'],
        'regon' => $regon,
        'legal_form' => $legalForms[array_rand($legalForms)],
        'pkd_code' => $pkd[0],
        'pkd_description' => $pkd[1],
        'start_date' => $start,
        'voivodeship' => $voivodeships[array_rand($voivodeships)],
        'county' => 'powiat przykładowy',
        'commune' => 'gmina przykładowa',
        'employee_count' => random_int(1, 500),
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

echo 'Seeder: customers_pomoc (120)' . PHP_EOL;
$programs = [
    'Pomoc de minimis – COVID-19',
    'Pomoc de minimis – wsparcie MŚP',
    'Pomoc de minimis – innowacje',
    'Pomoc de minimis – szkolenia',
    'Pomoc de minimis – cyfryzacja',
];
$authorities = ['PARP', 'BGK', 'Urząd Marszałkowski', 'Ministerstwo Rozwoju', 'ZUS'];
$orphanNames = [
    'Fikcyjna Hurtownia ABC', 'Zakład Usługowy Orion', 'Firma Budowlana Atlas',
    'Studio IT Neon', 'Transport Rapid', 'Agro Nova',
];

$sampleCustomers = $pdo->query('SELECT name, krs, nip FROM customers ORDER BY RAND() LIMIT 60')->fetchAll();
$insertPomoc = $pdo->prepare(
    'INSERT INTO customers_pomoc
        (beneficiary_name, krs, nip, amount, currency, granted_at, program_name,
         decision_number, granting_authority, created_at, updated_at)
     VALUES
        (:beneficiary_name, :krs, :nip, :amount, :currency, :granted_at, :program_name,
         :decision_number, :granting_authority, :created_at, :updated_at)',
);

for ($i = 1; $i <= 120; $i++) {
    $granted = (new DateTimeImmutable('2019-01-01'))
        ->modify('+' . random_int(0, 2200) . ' days')
        ->format('Y-m-d');

    $linked = $i <= 60 && $sampleCustomers !== [];
    $customer = $linked ? $sampleCustomers[($i - 1) % count($sampleCustomers)] : null;

    $insertPomoc->execute([
        'beneficiary_name' => $linked
            ? $customer['name']
            : $orphanNames[array_rand($orphanNames)] . ' #' . $i,
        'krs' => $linked
            ? $customer['krs']
            : str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
        'nip' => $linked
            ? $customer['nip']
            : str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
        'amount' => round(random_int(50000, 20000000) / 100, 2),
        'currency' => 'PLN',
        'granted_at' => $granted,
        'program_name' => $programs[array_rand($programs)],
        'decision_number' => sprintf('DM/%d/%04d', random_int(2019, 2025), $i),
        'granting_authority' => $authorities[array_rand($authorities)],
        'created_at' => $now,
        'updated_at' => $now,
    ]);
}

$counts = [
    'customers' => (int) $pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn(),
    'customers_regon' => (int) $pdo->query('SELECT COUNT(*) FROM customers_regon')->fetchColumn(),
    'customers_pomoc' => (int) $pdo->query('SELECT COUNT(*) FROM customers_pomoc')->fetchColumn(),
];

echo PHP_EOL . 'Gotowe:' . PHP_EOL;
foreach ($counts as $table => $count) {
    echo "  {$table}: {$count}" . PHP_EOL;
}
