<?php

declare(strict_types=1);

/**
 * Slajd – Walidacja danych
 *
 * Opcjonalnie: php "PHP-prezentacja/Walidacja-danych/przyklady.php"
 */

// ------------------------------------------------------------
// Form Request – walidacja na granicy HTTP
// ------------------------------------------------------------
// rules() definiuje kontrakt wejścia (required, string, max…).
// validated() zwraca tylko pola z reguł – bezpieczniejsze create().
// Błąd walidacji w API JSON → zwykle HTTP 422 + szczegóły pól.
//
// Walidacja ≠ uprawnienia (Gate/Policy) i ≠ ograniczenia DB (unique).
// Trzy warstwy uzupełniają się, nie zastępują.

/*
// StorePostRequest::rules()
return [
    'title' => ['required', 'string', 'max:255'], // Zadziała
    'body' => ['nullable', 'string'],
];

public function store(StorePostRequest $request)
{
    return Post::create($request->validated()); // Zadziała
}
*/

// JSON + błąd walidacji → zwykle HTTP 422
// Walidacja ≠ uprawnienia i ≠ ograniczenia bazy
