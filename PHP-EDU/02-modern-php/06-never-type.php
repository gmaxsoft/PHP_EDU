<?php

declare(strict_types=1);

/**
 * TEMAT: never – funkcja, która nie zwraca sterowania
 *
 * Minimalna wersja: PHP 8.1
 *
 * DEFINICJA:
 * never oznacza, że funkcja nigdy nie wraca do miejsca wywołania.
 * Kończy program albo zawsze zgłasza wyjątek. Nie jest to wartość,
 * którą można przekazać. Nie istnieje „wynik typu never”.
 *
 * JAK TO DZIAŁA:
 * Analiza kodu może po wywołaniu funkcji never uznać dalsze instrukcje
 * za nieosiągalne. Jeśli taka funkcja jednak zakończy się zwyczajnie,
 * PHP zgłasza TypeError. Dlatego never jest sprawdzanym zobowiązaniem,
 * a nie komentarzem.
 *
 * Różnica względem sąsiadów:
 * - void wraca do wywołującego i nie niesie wartości;
 * - null może być wartością zwróconą przez funkcję ?T albo T|null;
 * - mixed wraca z wartością nieokreślonego typu;
 * - never nie wraca wcale.
 *
 * KIEDY UŻYWAMY:
 * We wspólnych funkcjach przerywających przebieg: zgłoszenie błędu
 * dziedziny po wyczerpaniu możliwości obsługi, przekierowanie kończące
 * skrypt w starannym kodzie granicznym, funkcja pomocnicza testu,
 * która zawsze rzuca wyjątkiem asercji.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy funkcja czasem wraca, a czasem rzuca wyjątek. Wtedy zwraca zwykły
 * typ, a wyjątek jest ścieżką nietypową, nie opisywaną przez never.
 * Nie używamy never do zwykłego sterowania „jeśli błąd, to return”.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Metody pomocnicze w rodzaju abort() i niektóre asercje kończą przebieg
 * żądania i koncepcyjnie odpowiadają never. Własny kod aplikacji rzadko
 * potrzebuje tego typu; częściej zwraca wynik albo zgłasza wyjątek
 * z funkcji o zwykłym typie zwracanym.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.never.php
 */

echo '=== TEMAT: never ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/**
 * Zobowiązanie never jest kłamliwe: przy quantity >= 0 funkcja
 * dochodzi do końca i dopiero interpreter zgłasza TypeError.
 * To błąd kontraktu wykrywany w czasie działania.
 */
function badAssertPositive(int $quantity): never
{
    if ($quantity < 0) {
        throw new InvalidArgumentException('Ilość ujemna.');
    }
}

try {
    badAssertPositive(1);
} catch (TypeError $exception) {
    echo 'ANTYPRZYKŁAD: funkcja never wróciła zwyczajnie, więc PHP zgłosił TypeError.' . PHP_EOL;
}

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function failOrder(string $orderId): never
{
    throw new RuntimeException('Zamówienie "' . $orderId . '" nie może być kontynuowane.');
}

try {
    failOrder('ORD-1001');
    echo 'Ten wiersz jest nieosiągalny.' . PHP_EOL;
} catch (RuntimeException $exception) {
    echo 'POPRAWNY PRZYKŁAD: ' . $exception->getMessage() . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: funkcja never wróciła zwyczajnie, więc PHP zgłosił TypeError.
POPRAWNY PRZYKŁAD: Zamówienie "ORD-1001" nie może być kontynuowane.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * never opisuje funkcję, która zawsze przerywa przebieg. void opisuje
 * funkcję, która wraca bez wartości. null jest wartością. mixed jest
 * nieokreślonym typem zwracanej wartości. Te cztery zapisy nie są wymienne.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.never.php
 */
