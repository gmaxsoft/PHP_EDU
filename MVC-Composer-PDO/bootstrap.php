<?php

declare(strict_types=1);

/**
 * Bootstrap – autoload Composera, .env, PDO, Smarty.
 */

use App\Database\Connection;
use Dotenv\Dotenv;
use Smarty\Smarty;

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$pdo = Connection::get();

$templatesDir = __DIR__ . '/src/Views';
$compileDir = __DIR__ . '/storage/cache/smarty_compile';
$cacheDir = __DIR__ . '/storage/cache/smarty';

foreach ([$compileDir, $cacheDir] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

$smarty = new Smarty();
$smarty->setTemplateDir($templatesDir);
$smarty->setCompileDir($compileDir);
$smarty->setCacheDir($cacheDir);
$smarty->setEscapeHtml(true);

return [
    'pdo' => $pdo,
    'smarty' => $smarty,
];
