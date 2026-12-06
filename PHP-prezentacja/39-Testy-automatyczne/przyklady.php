<?php

declare(strict_types=1);

/**
 * Slajd – Testy automatyczne: po co?
 *
 * Opcjonalnie: php "PHP-prezentacja/Testy-automatyczne/przyklady.php"
 */

// ------------------------------------------------------------
// Po co testy?
// ------------------------------------------------------------
// Chronią przed regresją przy refaktorze i nowych feature’ach.
// Feature test ($this->get) sprawdza pełną ścieżkę HTTP.
// Unit test – izolowana jednostka (bez pełnego bootstrapa, gdy da się).
//
// CI (Continuous Integration) odpala testy przy każdym PR/push.
// make:test tworzy klasę; --filter uruchamia wybrany test.
// Dobre testy opisują zachowanie biznesowe, nie szczegóły implementacji.

/*
public function test_home_is_available(): void
{
    $this->get('/')->assertOk(); // Zadziała
}

// php artisan make:test HomeTest
// php artisan test
// php artisan test --filter=HomeTest
*/

// CI = Continuous Integration
