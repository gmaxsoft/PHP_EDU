<?php

declare(strict_types=1);

/**
 * Slajd – Struktura katalogów: infrastruktura
 *
 * Opcjonalnie: php "PHP-prezentacja/Struktura-katalogow-infrastruktura/przyklady.php"
 */

// ------------------------------------------------------------
// Infrastruktura projektu Laravel
// ------------------------------------------------------------
// bootstrap/app.php – bootstrap aplikacji (middleware, wyjątki…)
// config/           – konfiguracja (cache’owana na prod)
// database/         – migracje, seedery, factory
// resources/views/  – Blade
// routes/           – definicje tras (web, api, console)
// public/           – jedyny katalog wystawiony na www (DocumentRoot)
// storage/          – logi, cache, uploady
// tests/            – PHPUnit/Pest
// .env              – sekrety i środowisko (nie commitować!)
// vendor/           – Composer
//
// Bezpieczeństwo: DocumentRoot → public/, nigdy cały projekt.

/*
bootstrap/app.php
config/database.php
database/migrations/
resources/views/
routes/web.php
routes/console.php
public/index.php
storage/logs/
tests/Feature/
.env
vendor/
*/

// Zadziała: DocumentRoot → public/
// Nie wystawiaj całego projektu zamiast public/
