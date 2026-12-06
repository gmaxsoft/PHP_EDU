<?php

declare(strict_types=1);

/**
 * TEMAT: Atrybut #[Override] – jawne nadpisanie metody
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Atrybut #[\Override] oznacza, że metoda celowo nadpisuje metodę
 * klasy albo interfejsu nadrzędnego. Jeśli nic nie nadpisuje – bo rodzic
 * zmienił nazwę, a potomek został przy starej – PHP zgłasza błąd.
 *
 * JAK TO DZIAŁA:
 * Przy ładowaniu klasy interpreter sprawdza, czy w rodzicu istnieje
 * metoda o tej samej nazwie. Atrybut nie zmienia działania nadpisania.
 * On tylko wykrywa nadpisanie, które już niczego nie nadpisuje.
 * Dzięki temu literówka albo zmiana nazwy w klasie bazowej nie zostawia
 * „nowej” metody, która wygląda jak specjalizacja, a nigdy nie jest wołana
 * polimorficznie.
 *
 * KIEDY UŻYWAMY:
 * Przy metodach, które naprawdę specjalizują kontrakt rodzica albo
 * interfejsu, zwłaszcza w bibliotekach i klasach bazowych zmienianych
 * przez kilka osób.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie stawiamy #[\Override] na zwykłej metodzie „dla porządku”.
 * Nie zastępuje on słowa final ani typu zwracanego. Jeśli klasy
 * w ogóle nie chcemy rozszerzać, czytelniejsze jest final.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Nadpisywanie metod kontrolera bazowego, zasobu API albo klasy
 * powiadomienia warto oznaczać tym atrybutem. Po aktualizacji frameworka
 * zmiana nazwy metody w klasie bazowej zostanie wychwycona przy ładowaniu
 * klasy, a nie jako cichy brak specjalizacji.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/class.override.php
 */

echo '=== TEMAT: #[Override] ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

class OrderPrinter
{
    public function printSummary(): string
    {
        return 'podsumowanie bazowe';
    }
}

class BrokenInvoicePrinter extends OrderPrinter
{
    /**
     * Literówka w nazwie. Metoda jest poprawnym PHP i da się ją wywołać,
     * ale nie nadpisuje printSummary(). Kod trzymający OrderPrinter
     * nigdy tu nie wejdzie. To błąd utrzymania, nie błąd składni.
     */
    public function printSumary(): string
    {
        return 'podsumowanie z literówką';
    }
}

$printer = new BrokenInvoicePrinter();
echo 'ANTYPRZYKŁAD woła metodę rodzica: ' . $printer->printSummary() . PHP_EOL;

/*
 * Dopisanie #[\Override] nad printSumary() jest błędem fatalnym,
 * bo rodzic nie ma takiej metody. Zostawiamy to w komentarzu:
 *
 * #[\Override]
 * public function printSumary(): string
 */

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

class InvoicePrinter extends OrderPrinter
{
    #[\Override]
    public function printSummary(): string
    {
        return 'podsumowanie faktury';
    }
}

echo 'POPRAWNY PRZYKŁAD: ' . (new InvoicePrinter())->printSummary() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD woła metodę rodzica: podsumowanie bazowe
POPRAWNY PRZYKŁAD: podsumowanie faktury
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * #[\Override] nie zmienia polimorfizmu. Sprawdza, że metoda nadal
 * nadpisuje rodzica. Literówka bez atrybutu jest cichym błędem utrzymania.
 * Literówka z atrybutem przerywa ładowanie klasy.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/class.override.php
 */
