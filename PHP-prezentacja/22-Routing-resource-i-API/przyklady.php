<?php

declare(strict_types=1);

/**
 * Slajd – Routing: resource i API
 *
 * Opcjonalnie: php "PHP-prezentacja/Routing-resource-i-API/przyklady.php"
 */

// ------------------------------------------------------------
// Resource routing – gotowy CRUD
// ------------------------------------------------------------
// Route::resource rejestruje zestaw tras REST-owych:
// index, create, store, show, edit, update, destroy.
// apiResource pomija create/edit (formularze HTML zbędne w API).
//
// CRUD = Create, Read, Update, Delete.
// install:api – szkielet API (routing, ewentualnie Sanctum).
// route:list --path=api – szybki przegląd tras API.

/*
Route::resource('posts', PostController::class);
// Zadziała – CRUD + create/edit

Route::apiResource('posts', PostApiController::class);
// Zadziała – CRUD bez create/edit

// php artisan install:api
// php artisan route:list --path=api
*/

// CRUD = Create, Read, Update, Delete
