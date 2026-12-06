<?php

declare(strict_types=1);

/**
 * Slajd – Artisan
 *
 * Opcjonalnie: php "PHP-prezentacja/Artisan/przyklady.php"
 */

// ------------------------------------------------------------
// Artisan – CLI Laravela
// ------------------------------------------------------------
// Generatory (make:*) przyspieszają spójny szkielet kodu.
// list / help / about – odkrywanie komend i diagnostyka.
// optimize – cache konfiguracji/tras/widoków (produkcja).
// optimize:clear – czyści cache (gdy „dziwne” zachowanie po deployu).
// Flaga -m przy make:model od razu tworzy migrację.

/*
php artisan list
php artisan help migrate
php artisan about
php artisan make:model Post -m
php artisan make:controller PostController
php artisan make:request StorePostRequest
php artisan make:middleware CheckRole
php artisan optimize
php artisan optimize:clear
*/

// optimize – cache na produkcji; optimize:clear – czyszczenie
