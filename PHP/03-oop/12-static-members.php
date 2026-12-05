<?php

declare(strict_types=1);

/**
 * TEMAT: Składowe statyczne
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Metoda statyczna i właściwość statyczna należą do klasy, nie do konkretnego
 * obiektu. Woła się je przez NazwaKlasy::metoda(), bez $this. Stała klasowa
 * też żyje przy klasie i się nie zmienia. Stan statyczny jest jeden na całą
 * klasę w procesie, współdzielony przez wszystkie obiekty i cały kod, który
 * tę klasę widzi.
 *
 * JAK TO DZIAŁA:
 * Przypisanie do właściwości statycznej zostaje po wyjściu z funkcji i wpływa
 * na kolejne wywołania. W teście trzeba taki stan ręcznie czyścić, inaczej
 * jeden test zostawia ślad drugiemu. Metoda statyczna nie może użyć $this,
 * więc nie reprezentuje zachowania jednego zamówienia. Może być czystą
 * funkcją pogrupowaną nazwą klasy.
 *
 * KIEDY UŻYWAMY:
 * Przy stałych, przy czystych funkcjach wytwórczych bez pamięci oraz przy
 * naprawdę procesowym liczniku, którego żywot rozumiemy. Grupowanie funkcji
 * w klasie bywa sposobem na porządek nazwy, jeśli język nie podpowiada
 * lepszego miejsca.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie trzymamy w statycznym polu bieżącego użytkownika, koszyka ani połączenia
 * z bazą. Taki globalny stan utrudnia test, ukrywa zależność i psuje się,
 * gdy w jednym procesie obsługujemy więcej niż jeden przebieg. Laravel w trybie
 * długo żyjącego procesu (kolejka, Octane) szczególnie boleśnie pokazuje
 * statyczny stan zostawiony między żądaniami.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Fasady wyglądają jak wywołania statyczne, ale zwykle sięgają do kontenera
 * po zwykły obiekt. To nie jest to samo co własna właściwość static z koszykiem.
 * We własnym kodzie domenowym zależności przekazujemy do konstruktora.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.static.php
 */

echo '=== TEMAT: składowe statyczne ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class GlobalCart
{
    public static int $items = 0;

    public static function add(): void
    {
        self::$items++;
    }
}

GlobalCart::add();
GlobalCart::add();
echo 'ANTYPRZYKŁAD: statyczny koszyk ma ' . GlobalCart::$items . ' pozycji i każdy kod widzi ten sam stan.' . PHP_EOL;
echo 'Test musiałby pamiętać o wyzerowaniu. To globalny stan, nie zachowanie obiektu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class Cart
{
    private int $items = 0;

    public function add(): void
    {
        $this->items++;
    }

    public function items(): int
    {
        return $this->items;
    }
}

final class MoneyFactory
{
    public const string DEFAULT_CURRENCY = 'PLN';

    public static function zero(): int
    {
        return 0;
    }
}

$first = new Cart();
$second = new Cart();
$first->add();

echo 'Osobne obiekty: ' . $first->items() . ' i ' . $second->items() . PHP_EOL;
echo 'Czysta metoda statyczna bez pamięci: ' . MoneyFactory::zero() . ' ' . MoneyFactory::DEFAULT_CURRENCY . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: statyczny koszyk ma 2 pozycji i każdy kod widzi ten sam stan.
Test musiałby pamiętać o wyzerowaniu. To globalny stan, nie zachowanie obiektu.
Osobne obiekty: 1 i 0
Czysta metoda statyczna bez pamięci: 0 PLN
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Stan statyczny jest wspólny dla procesu i łatwo psuje testy oraz kolejne
 * przebiegi. Stała i czysta funkcja statyczna nie mają tego problemu.
 * Koszyk, użytkownik i połączenie należą do obiektu o jawnym czasie życia.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.static.php
 */
