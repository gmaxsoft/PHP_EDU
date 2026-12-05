<?php

declare(strict_types=1);

/**
 * TEMAT: Open/Closed Principle – zasada otwarte-zamknięte
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Element powinien być otwarty na rozszerzenie i zamknięty na zmianę
 * w tym sensie, że nowy wariant zachowania dokładamy nową klasą, a nie
 * edycją gotowego rozgałęzienia. „Zamknięty” nie znaczy „nigdy nie ruszać
 * pliku z powodu błędu”. Znaczy: nowy rodzaj wysyłki nie wymaga dopisania
 * kolejnego if w klasie, która już działa.
 *
 * JAK TO DZIAŁA:
 * Proces zależy od interfejsu. Nowa realizacja implementuje interfejs
 * i jest składana w korzeniu kompozycji. Stary kod procesu pozostaje.
 * To działa tylko wtedy, gdy wariant naprawdę jest osobnym zachowaniem,
 * a nie kolejną daną w tabeli.
 *
 * KIEDY UŻYWAMY:
 * Gdy nowe warianty przybywają regularnie i każdy ma własny kod: format
 * eksportu, kanał powiadomienia, sposób liczenia rabatu.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy różnica jest wartością, na przykład stawką 5 albo 8. Wtedy if
 * albo mapa danych jest prostsza niż hierarchia klas. Nie budujemy
 * rozszerzenia „na przyszły wariant”, którego nikt nie zapowiedział.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Nowy kanał powiadomienia albo nowy sterownik jest nową klasą rejestrowaną
 * w konfiguracji. Nie trzeba w tym celu przerabiać klasy, która wysyła
 * powiadomienie. Dopisywanie kolejnego typu w jednym kontrolerze przez if
 * zamyka tę drogę.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */

echo '=== TEMAT: open/closed ===' . PHP_EOL;

interface Discount
{
    public function apply(int $amount): int;
}

final class NoDiscount implements Discount
{
    public function apply(int $amount): int
    {
        return $amount;
    }
}

final class PercentDiscount implements Discount
{
    public function __construct(private int $percent)
    {
    }

    public function apply(int $amount): int
    {
        return intdiv($amount * (100 - $this->percent), 100);
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badPrice(string $type, int $amount): int
{
    if ($type === 'none') {
        return $amount;
    }

    if ($type === 'percent10') {
        return intdiv($amount * 90, 100);
    }

    return $amount;
}

echo 'ANTYPRZYKŁAD: ' . badPrice('percent10', 1000) . PHP_EOL;
echo 'Każdy nowy rabat wymaga edycji tej funkcji. Jest zamknięta na rozszerzenie.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function price(Discount $discount, int $amount): int
{
    return $discount->apply($amount);
}

echo 'Bez rabatu: ' . price(new NoDiscount(), 1000) . PHP_EOL;
echo 'Nowy wariant bez edycji price(): ' . price(new PercentDiscount(10), 1000) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: 900
Każdy nowy rabat wymaga edycji tej funkcji. Jest zamknięta na rozszerzenie.
Bez rabatu: 1000
Nowy wariant bez edycji price(): 900
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Nowy wariant zachowania dokładamy przez nową klasę kontraktu, a nie przez
 * kolejny if w gotowym procesie. Wartości liczbowych nie zamieniamy w klasy
 * tylko po to, by spełnić hasło zasady.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */
