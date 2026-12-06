<?php

declare(strict_types=1);

/**
 * Front controller – prosty router ścieżek (PDO + Smarty).
 */

$app = require_once dirname(__DIR__) . '/bootstrap.php';

use App\Controllers\CustomersController;
use App\Controllers\HomeController;
use App\Controllers\ReportsController;

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rtrim($path, '/') ?: '/';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$customers = new CustomersController($app['smarty']);
$reports = new ReportsController($app['smarty']);

if ($path === '/') {
    (new HomeController($app['smarty']))->index();
    return;
}

if ($path === '/reports' && $method === 'GET') {
    $reports->index();
    return;
}

if ($path === '/customers' && $method === 'GET') {
    $customers->index();
    return;
}

if ($path === '/customers/data' && $method === 'GET') {
    $customers->data();
    return;
}

if ($path === '/customers/create' && $method === 'GET') {
    $customers->create();
    return;
}

if ($path === '/customers' && $method === 'POST') {
    $customers->store();
    return;
}

if ($path === '/customers/delete' && $method === 'POST') {
    $customers->destroyMany();
    return;
}

if (preg_match('#^/customers/(\d+)/edit$#', $path, $m) === 1 && $method === 'GET') {
    $customers->edit((int) $m[1]);
    return;
}

if (preg_match('#^/customers/(\d+)$#', $path, $m) === 1 && $method === 'GET') {
    $customers->show((int) $m[1]);
    return;
}

if (preg_match('#^/customers/(\d+)$#', $path, $m) === 1 && $method === 'POST') {
    $customers->update((int) $m[1]);
    return;
}

http_response_code(404);
echo '404 – nie znaleziono';
