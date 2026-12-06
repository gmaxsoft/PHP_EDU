<?php

declare(strict_types=1);

/**
 * Slajd – Middleware w Laravel 13
 *
 * Opcjonalnie: php "PHP-prezentacja/Middleware-w-Laravel-13/przyklady.php"
 */

// ------------------------------------------------------------
// Middleware – filtr żądania/odpowiedzi
// ------------------------------------------------------------
// handle() może: odrzucić (abort 403), zmodyfikować request,
// wywołać $next($request) i ewentualnie zmienić response.
// Typowe role: auth, CORS, logowanie, limity, locale.
//
// alias() rejestruje krótką nazwę ('admin') używaną w Route::middleware.
// Kolejność middleware ma znaczenie (np. auth przed sprawdzeniem roli).

/*
public function handle(Request $request, Closure $next): Response
{
    abort_unless($request->user()?->is_admin, 403); // Zadziała – odrzucenie
    return $next($request);                         // Zadziała – dalej
}

$middleware->alias([
    'admin' => CheckRole::class, // Zadziała
]);

// Route::middleware(['auth', 'admin'])
*/
