<?php

declare(strict_types=1);

/**
 * Slajd – Kolejki zadań
 *
 * Opcjonalnie: php "PHP-prezentacja/Kolejki-zadan/przyklady.php"
 */

// ------------------------------------------------------------
// Queues – praca poza cyklem HTTP
// ------------------------------------------------------------
// dispatch() wrzuca Job do kolejki; worker (queue:work) go wykonuje.
// Dzięki temu request nie czeka na e-mail / raport / ciężkie API.
// --tries=3 – ponowienia; failed_jobs + queue:retry przy awariach.
// queue:restart – graceful restart workerów po deployu.
//
// Drivery: database, redis, sqs… RabbitMQ to zewnętrzny broker
// (wymaga pakietu/konfiguracji) – nie jest wbudowanym driverem Laravel.

/*
SendReport::dispatch($reportId); // Zadziała – do kolejki

// php artisan make:job SendReport
// php artisan queue:work --tries=3
// php artisan queue:failed
// php artisan queue:retry all
// php artisan queue:restart
*/

// RabbitMQ = zewnętrzny broker, nie wbudowany driver Laravel
