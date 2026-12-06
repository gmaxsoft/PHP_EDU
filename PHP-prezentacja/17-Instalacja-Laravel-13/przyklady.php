<?php

declare(strict_types=1);

/**
 * Slajd – Instalacja Laravel 13
 *
 * Opcjonalnie: php "PHP-prezentacja/Instalacja-Laravel-13/przyklady.php"
 */

// ------------------------------------------------------------
// Wymagania i start projektu
// ------------------------------------------------------------
// Laravel 13 wymaga PHP >= 8.3 oraz Composer 2.
// create-project tworzy szkielet aplikacji z zależnościami.
// key:generate – klucz APP_KEY (szyfrowanie sesji/cookie).
// migrate – stosuje migracje schematu.
// serve – wbudowany serwer deweloperski (nie do produkcji).
// npm install && npm run dev – assety (Vite) przy front-endzie.

/*
php -v
composer --version
composer create-project laravel/laravel app "^13.0"
cd app
php artisan key:generate
php artisan migrate
php artisan serve

npm install
npm run dev
*/

// Zadziała: PHP >= 8.3 + Composer 2
// Nie zadziała: Laravel 13 na PHP 8.2
