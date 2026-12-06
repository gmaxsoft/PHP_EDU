<?php

declare(strict_types=1);

/**
 * Bootstrap – autoload Composera, .env, Capsule (DB), BladeOne.
 */

use Dotenv\Dotenv;
use eftec\bladeone\BladeOne;
use Illuminate\Database\Capsule\Manager as Capsule;

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$capsule = new Capsule();
$capsule->addConnection([
    'driver' => $_ENV['DB_CONNECTION'] ?? 'mysql',
    'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'port' => $_ENV['DB_PORT'] ?? '3306',
    'database' => $_ENV['DB_DATABASE'] ?? 'composer_mvc',
    'username' => $_ENV['DB_USERNAME'] ?? 'root',
    'password' => $_ENV['DB_PASSWORD'] ?? '',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

$viewsPath = __DIR__ . '/src/Views';
$cachePath = __DIR__ . '/storage/cache/views';

if (!is_dir($cachePath)) {
    mkdir($cachePath, 0775, true);
}

$blade = new BladeOne($viewsPath, $cachePath, BladeOne::MODE_AUTO);

return [
    'db' => $capsule,
    'blade' => $blade,
];
