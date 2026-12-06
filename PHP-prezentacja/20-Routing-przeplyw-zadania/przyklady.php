<?php

declare(strict_types=1);

/**
 * Slajd – Routing: przepływ żądania
 *
 * Przykłady Laravel – czytaj; uruchom w projekcie Laravel.
 * Opcjonalnie: php "PHP-prezentacja/Routing-przeplyw-zadania/przyklady.php"
 */

// ------------------------------------------------------------
// Routing – mapowanie URL + metoda HTTP → akcja
// ------------------------------------------------------------
// Żądanie trafia do public/index.php → kernel → router →
// middleware → kontroler/closure → odpowiedź.
//
// GET    – odczyt (bezpieczne, idempotentne)
// POST   – tworzenie / akcja ze skutkiem ubocznym
// PUT    – pełna zamiana zasobu
// PATCH  – częściowa aktualizacja
// DELETE – usunięcie
//
// whereNumber('id') ogranicza parametr trasy do cyfr.
// web.php – sesja, cookies, CSRF; api – zwykle bezstanowe (token).

/*
use Illuminate\Support\Facades\Route;

Route::get('/users', [UserController::class, 'index']);  // Zadziała – GET
Route::post('/users', [UserController::class, 'store']); // Zadziała – POST
Route::get('/users/{id}', [UserController::class, 'show'])
    ->whereNumber('id'); // Zadziała – tylko liczby
*/

// GET odczyt, POST tworzy/akcja, PUT zastępuje, PATCH częściowo, DELETE usuwa
// web = sesja + CSRF; api = zwykle bezstanowe
