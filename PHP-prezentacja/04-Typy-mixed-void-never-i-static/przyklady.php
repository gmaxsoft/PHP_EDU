<?php

declare(strict_types=1);

/**
 * Slajd 04 – Typy mixed, void, never i static
 *
 * Opcjonalnie: php "PHP-prezentacja/04-Typy-mixed-void-never-i-static/przyklady.php"
 */

// ------------------------------------------------------------
// mixed
// ------------------------------------------------------------
// Typ mixed (PHP 8.0) oznacza: „przyjmuję dowolną wartość”,
// w tym null, tablicę, obiekt, skalar itd.
// To jawny zapis tego, co wcześniej wynikało z braku deklaracji typu.
//
// Kiedy ma sens: logger, debug, granica z surowym JSON zanim sprawdzisz strukturę.
// Kiedy unikać: w logice biznesowej – jeśli i tak robisz is_int()/is_string(),
// lepiej od razu zadeklarować int|string albo konkretny typ.
// Nadużywanie mixed osłabia kontrakt i utrudnia analizę statyczną (PHPStan).

// ------------------------------------------------------------
// void
// ------------------------------------------------------------
// Typ zwracany void (PHP 7.1) oznacza: funkcja wraca do wywołującego,
// ale nie oddaje żadnej wartości użytkowej.
// Dozwolone jest samo return; albo zejście na koniec bloku.
// Nie wolno zwrócić liczby, napisu ani nawet null jako „wyniku”.
//
// Różnica skrótowo:
// - void  → wraca, ale bez wartości
// - never → nie wraca wcale
// - null  → wartość oznaczająca brak
// - mixed → wraca z wartością nieokreślonego typu

function logValue(mixed $v): void
{
}

logValue(1);       // Zadziała
logValue('tekst'); // Zadziała
logValue(null);    // Zadziała
logValue([]);      // Zadziała

// ------------------------------------------------------------
// never
// ------------------------------------------------------------
// Typ zwracany never (PHP 8.1) stosuje się w funkcjach i metodach,
// które nigdy nie kończą działania w normalny sposób – nie zwracają
// żadnej wartości i nie dochodzą do końca swojego bloku kodu.
//
// Taka funkcja musi zawsze przerwać przebieg przez:
// • rzucenie wyjątku (throw new Exception()),
// • zakończenie skryptu (exit() lub die()),
// • nieskończoną pętlę (np. w workerze / procesie w tle).
//
// Dzięki never PHP i narzędzia wiedzą, że kod po wywołaniu jest nieosiągalny.
// Jeśli funkcja oznaczona never jednak „wypadnie” na koniec → TypeError.

function fail(): never
{
    throw new RuntimeException('Koniec ścieżki');
}

try {
    fail(); // Zadziała jako przerwanie – zawsze rzuca wyjątek
} catch (RuntimeException) {
    // oczekiwane
}

// ------------------------------------------------------------
// static vs self (jako typ zwracany)
// ------------------------------------------------------------
// static (PHP 8.0) – typ zwracany to klasa, na której wywołano metodę
// (tu: Faktura, gdy wołasz na fakturze).
// self – zawsze klasa, w której metodę napisano (tu: zawsze Dokument).
//
// Late Static Binding:
// - self   → klasa z definicji metody
// - static → klasa faktycznego wywołania
// - parent → klasa bazowa
//
// W fluent API (: static) łańcuch metod podklasy działa czytelnie dla PHP i IDE.
// Przy : self IDE „widzi” Dokument – metod Faktury już nie podpowie.

class Dokument
{
    public function zapisz(): static
    {
        // logika zapisu do bazy danych (insert/update)
        return $this; // Zadziała → ten sam obiekt, typ = klasa wywołania
    }

    public function zapiszJakoSelf(): self
    {
        // logika zapisu
        return $this; // Zadziała runtime, ale typ deklarowany = Dokument
    }
}

class Faktura extends Dokument
{
    public function wyslijMailem(): void
    {
        // wysyłka faktury mailem
    }
}

$faktura = new Faktura();

// Dzięki ": static" PHP i IDE wiedzą, że zapisz() zwróci Faktura, nie Dokument
$faktura->zapisz()->wyslijMailem(); // Zadziała - zapisze np. do bazy danych a potem wyśle email z fakturą

$faktura->zapiszJakoSelf()->wyslijMailem(); // błąd! bo zapiszJakoSelf() zwraca Dokument a wyslijMailem() jest tylko w Faktura
// Nie zadziała w IDE / analizatorze: zapiszJakoSelf(): self → Dokument,
// a wyslijMailem() jest tylko w Faktura
