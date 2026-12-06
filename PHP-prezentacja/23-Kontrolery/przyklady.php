<?php

declare(strict_types=1);

/**
 * Slajd – Kontrolery
 *
 * Opcjonalnie: php "PHP-prezentacja/Kontrolery/przyklady.php"
 */

// ------------------------------------------------------------
// Kontroler – koordynator HTTP
// ------------------------------------------------------------
// Przyjmuje Request (i często model przez binding),
// deleguje logikę, zwraca View / JSON / Redirect.
// Nie powinien zawierać ciężkiej logiki biznesowej ani SQL –
// to miejsce na orkiestrację (Service, Action, Job).
//
// make:controller generuje klasę w app/Http/Controllers.
// Single Action Controller (__invoke) – gdy trasa = jedna akcja.

/*
class UserController extends Controller
{
    public function show(User $user)
    {
        return view('users.show', [
            'user' => $user, // Zadziała – binding + widok
        ]);
    }
}

// php artisan make:controller UserController
*/

// Kontroler koordynuje; logikę biznesową przenieś do usług/akcji
