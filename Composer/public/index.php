<?php

declare(strict_types=1);

/**
 * Front controller – jedyny publiczny punkt wejścia HTTP.
 */

$app = require_once dirname(__DIR__) . '/bootstrap.php';

use App\Controllers\HomeController;

$controller = new HomeController($app['blade']);
$controller->index();
