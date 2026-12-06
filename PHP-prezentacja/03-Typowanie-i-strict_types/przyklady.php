<?php

declare(strict_types=1);

/**
 * Slajd 03 – Typowanie i strict_types
 *
 * Opcjonalnie: php "PHP-prezentacja/03-Typowanie-i-strict_types/przyklady.php"
 */

// ------------------------------------------------------------
// declare(strict_types=1)
// ------------------------------------------------------------
// Dyrektywa plikowa (musi być pierwszą instrukcją po <?php).
// Włącza ścisłe sprawdzanie typów skalarnych w wywołaniach
// z TEGO pliku: PHP nie zrobi cichej konwersji „5” → 5.
//
// Co obejmuje: argumenty i wartości zwracane funkcji/metod
// wywoływanych z tego pliku (int, float, string, bool).
// Czego NIE obejmuje: walidacji HTTP, całej aplikacji ani
// kodu w innych plikach bez własnego declare.
// Bez strict_types PHP nadal może „pomagać” koercją typów.

function podwoj(int $liczba): int
{
    return $liczba * 2;
}

podwoj(5);    // Zadziała
// podwoj('5'); // Nie zadziała (TypeError: string zamiast int)

// ------------------------------------------------------------
// Union type – int|string (PHP 8.0)
// ------------------------------------------------------------
// Unia typów: wartość musi należeć do jednej z wymienionych.
// Kolejność w zapisie nie ma znaczenia praktycznego dla runtime,
// ale warto trzymać czytelność (np. od najbardziej konkretnego).
// Nie mylić z intersection (A&B) – to „obie naraz” (PHP 8.1).

function etykieta(int|string $id): string
{
    return (string) $id;
}

etykieta(42);     // Zadziała
etykieta('ABC');  // Zadziała
// etykieta(3.14); // Nie zadziała (TypeError: float nie jest w unii)

// ------------------------------------------------------------
// Nullable – ?string (= string|null)
// ------------------------------------------------------------
// Zapis ?T jest skrótem od T|null (PHP 7.1+).
// Pusty napis "" to nadal string – nie jest to null.
// 0, false, [] też nie „stają się” null przez sam typ nullable.
// W praktyce często łączy się z operatorem ?? (null coalescing).

function powitaj(?string $imie): void
{
    echo $imie ?? 'Gościu';
}

powitaj('Jan');  // Zadziała
powitaj(null);   // Zadziała
// powitaj(123); // Nie zadziała (TypeError: int nie jest ?string)

// ------------------------------------------------------------
// Przykład ze slajdu – bezpieczny fallback
// ------------------------------------------------------------
// Typowanie + ?? daje czytelny kontrakt: „napis albo Anonim”.

function name(?string $value): string
{
    return $value ?? 'Anonim';
}

name('Anna');  // Zadziała → "Anna"
name(null);    // Zadziała → "Anonim"
