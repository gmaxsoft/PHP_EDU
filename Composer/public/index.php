<?php

declare(strict_types=1);

/**
 * Front controller – jedyny publiczny punkt wejścia HTTP.
 *
 * Po `composer dump-autoload` można tu dołączyć vendor/autoload.php.
 * Na razie projekt nie ma zależności, więc ładujemy prosty bootstrap.
 */

require_once dirname(__DIR__) . '/bootstrap.php';

use App\Controllers\HomeController;

$controller = new HomeController();
$controller->index();
