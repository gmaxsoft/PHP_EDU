<?php

declare(strict_types=1);

/**
 * Slajd – PHP 8.3–8.5: orientacja
 *
 * Opcjonalnie: php "PHP-prezentacja/08-PHP-8.3-8.5-orientacja/przyklady.php"
 */

// ------------------------------------------------------------
// Typed class constants (PHP 8.3)
// ------------------------------------------------------------
// Stałe klasowe mogą mieć deklarację typu – jak właściwości.
// Chroni przed przypadkowym przypisaniem złego rodzaju wartości
// w hierarchii (nadpisanie w podklasie musi pasować do typu).

class Currency
{
    public const string CODE = 'PLN'; // Zadziała od PHP 8.3
}

Currency::CODE; // Zadziała

// ------------------------------------------------------------
// json_validate (PHP 8.3)
// ------------------------------------------------------------
// Sprawdza, czy napis jest poprawnym JSON – bez dekodowania
// do tablicy/obiektu. Tańsze, gdy potrzebujesz tylko walidacji.

json_validate('{"ok":true}'); // Zadziała → true
json_validate('{zle');        // Zadziała → false

// ------------------------------------------------------------
// #[Override] (PHP 8.3)
// ------------------------------------------------------------
// Atrybut mówi: „ta metoda ma nadpisywać metodę z rodzica/interfejsu”.
// Literówka w nazwie (lable zamiast label) → błąd kompilacji/runtime,
// zamiast cichego dodania nowej metody.

class Base
{
    public function label(): string
    {
        return 'baza';
    }
}

class Child extends Base
{
    #[Override]
    public function label(): string // Zadziała – naprawdę nadpisuje
    {
        return 'potomek';
    }

    // #[Override]
    // public function lable(): string { return ''; } // Nie zadziała – brak metody w rodzicu
}

(new Child())->label(); // Zadziała

// ------------------------------------------------------------
// PHP 8.4: asymetryczna widoczność (orientacja)
// ------------------------------------------------------------
// public private(set) string $name;
// – odczyt publiczny, zapis tylko wewnątrz klasy.
// Na PHP < 8.4 → ParseError (nie odkomentowuj poniżej wersji).

//PHP 8.4: 
public private(set) string $name; // Zadziała na PHP 8.4+

// ------------------------------------------------------------
// Pipe operator |> (PHP 8.5) – o co chodzi?
// ------------------------------------------------------------
// Problem: zagnieżdżone wywołania czyta się „od środka”:
//   strtolower(trim(str_replace('-', ' ', $title)))
// najpierw replace, potem trim, potem strtolower – ale wzrokiem od prawej.
//
// Pipe |> przekazuje wynik w lewo → prawo, jak taśma produkcyjna:
//   $title |> str_replace(...) |> trim(...) |> strtolower(...)
// Czytać od góry/lewej: weź wartość, zrób A, potem B, potem C.
//
// (...) to miejsce na wartość płynącą z lewej (partial / first-class callable).
//
// UWAGA: poniżej wersja pipe jest w komentarzu – ten projekt ma PHP 8.4.
// Na 8.5 odkomentuj blok „PHP 8.5” zamiast łańcucha zmiennych.

$title = "  Hello-World  ";

// Klasyczny zapis (działa już dziś) – to samo co zrobi |> :
$x = strtolower(trim(str_replace('-', ' ', $title))); // Zadziała → "hello world"

// Albo czytelniej krok po kroku (też bez |>) :
$step = str_replace('-', ' ', $title); // "  Hello World  "
$step = trim($step);                   // "Hello World"
$step = strtolower($step);             // "hello world"

 
// PHP 8.5 – to samo z pipe (odkomentuj na PHP >= 8.5):
 $x = $title
     |> str_replace('-', ' ', ...)
     |> trim(...)
     |> strtolower(...); // Zadziała → "hello world"


// Zasada produkcyjna: składnia musi być wspierana przez wersję PHP
// na serwerze / w CI. Nowa składnia na starszym runtime = ParseError.
