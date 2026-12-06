<?php

declare(strict_types=1);

/**
 * Tworzy tabele i zasiewa dane fikcyjne.
 *
 * Uruchomienie z katalogu Composer:
 *   php database/migrate.php
 */

$app = require dirname(__DIR__) . '/bootstrap.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$migrations = [
    __DIR__ . '/migrations/001_create_customers_table.php',
    __DIR__ . '/migrations/002_create_customers_regon_table.php',
    __DIR__ . '/migrations/003_create_customers_pomoc_table.php',
];

$seeders = [
    __DIR__ . '/seeders/CustomersSeeder.php',
    __DIR__ . '/seeders/CustomersRegonSeeder.php',
    __DIR__ . '/seeders/CustomersPomocSeeder.php',
];

echo "Połączenie: " . ($_ENV['DB_DATABASE'] ?? '?') . PHP_EOL;

try {
    Capsule::connection()->getPdo();
} catch (Throwable $e) {
    fwrite(STDERR, 'Błąd połączenia z MySQL: ' . $e->getMessage() . PHP_EOL);
    fwrite(STDERR, 'Sprawdź .env (DB_*) i czy baza istnieje.' . PHP_EOL);
    exit(1);
}

foreach ($migrations as $file) {
    echo 'Migracja: ' . basename($file) . PHP_EOL;
    $run = require $file;
    $run();
}

foreach ($seeders as $file) {
    echo 'Seeder: ' . basename($file) . PHP_EOL;
    $run = require $file;
    $run();
}

$counts = [
    'customers' => Capsule::table('customers')->count(),
    'customers_regon' => Capsule::table('customers_regon')->count(),
    'customers_pomoc' => Capsule::table('customers_pomoc')->count(),
];

echo PHP_EOL . 'Gotowe:' . PHP_EOL;
foreach ($counts as $table => $count) {
    echo "  {$table}: {$count}" . PHP_EOL;
}
