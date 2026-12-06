<?php

declare(strict_types=1);

/**
 * Slajd – Testy: baza danych i izolacja
 *
 * Opcjonalnie: php "PHP-prezentacja/Testy-baza-danych-i-izolacja/przyklady.php"
 */

// ------------------------------------------------------------
// Izolacja środowiska testowego
// ------------------------------------------------------------
// RefreshDatabase – migracje + czysty stan między testami.
// Używaj osobnej bazy (sqlite :memory: / test DB) – nigdy produkcyjnej.
//
// Mail::fake() / Queue::fake() / Http::fake() – bez skutków ubocznych.
// assertUnauthorized / assertForbidden – kontrakt bezpieczeństwa API.
// Fabryki (factories) budują dane testowe czytelniej niż ręczne inserty.

/*
use RefreshDatabase;

public function test_guest_cannot_create(): void
{
    $this->postJson('/api/posts', [
        'title' => 'PHP',
    ])->assertUnauthorized(); // Zadziała przy trasie z auth
}
*/

// Baza testowa, nigdy produkcyjna
// Fake/mock dla poczty i kolejek
