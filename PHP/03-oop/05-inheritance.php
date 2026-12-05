<?php

declare(strict_types=1);

/**
 * TEMAT: Dziedziczenie
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Dziedziczenie łączy klasy relacją „jest rodzajem” (IS-A).
 * class HtmlReport extends Report oznacza, że raport HTML jest raportem.
 * Potomek dziedziczy zachowanie i może nadpisać metodę. parent:: woła
 * wersję z klasy bazowej.
 *
 * JAK TO DZIAŁA:
 * Obiekt potomka jest też obiektem typu bazowego, więc wolno go przekazać
 * tam, gdzie oczekiwany jest typ bazowy. Nadpisana metoda zastępuje
 * wersję rodzica dla wywołań na potomku. To zobowiązanie: potomek nadal
 * powinien dać się użyć w miejscu rodzica
 * (Liskov Substitution Principle – zasada podstawienia Liskov).
 *
 * KIEDY UŻYWAMY:
 * Gdy specjalizacja jest trwała i prawdziwa w języku dziedziny, a nie
 * tylko wygodnym sposobem na pożyczanie kodu. Raport PDF jest raportem.
 * Pracownik jest osobą, jeśli ten związek naprawdę działa w modelu.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy związek brzmi „ma” albo „korzysta z”. Drukarka zamówienia nie jest
 * zamówieniem. Pożyczanie metod przez extends szybko tworzy hierarchię,
 * której nie da się zmienić w jednym miejscu. Wtedy lepsza jest kompozycja.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontroler może rozszerzać klasę bazową kontrolera, a model – klasę modelu.
 * To zaplanowane dziedziczenie frameworka. Własna hierarchia „ExpressOrder
 * extends Order” bywa pierwszym krokiem do klas, których nie da się
 * ułożyć inaczej niż kolejnym extends.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.inheritance.php
 */

echo '=== TEMAT: dziedziczenie ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

class OrderBag
{
    public function __construct(public string $id)
    {
    }

    public function describe(): string
    {
        return 'zamówienie ' . $this->id;
    }
}

class OrderPrinter extends OrderBag
{
    public function describe(): string
    {
        return 'drukarka dla ' . parent::describe();
    }
}

echo 'ANTYPRZYKŁAD: ' . (new OrderPrinter('ORD-1'))->describe() . PHP_EOL;
echo 'Drukarka nie jest zamówieniem. Dziedziczenie pożyczyło metodę, fałszując relację IS-A.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

class Person
{
    public function __construct(public readonly string $name)
    {
    }

    public function role(): string
    {
        return 'osoba';
    }
}

class Employee extends Person
{
    public function role(): string
    {
        return parent::role() . ' zatrudniona';
    }
}

function announce(Person $person): string
{
    return $person->name . ': ' . $person->role();
}

echo 'POPRAWNY PRZYKŁAD: ' . announce(new Employee('Anna')) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: drukarka dla zamówienie ORD-1
Drukarka nie jest zamówieniem. Dziedziczenie pożyczyło metodę, fałszując relację IS-A.
POPRAWNY PRZYKŁAD: Anna: osoba zatrudniona
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * extends wyraża „jest rodzajem”. Nadpisanie metody specjalizuje zachowanie,
 * parent:: sięga po wersję bazową. Pożyczanie kodu bez prawdziwej relacji
 * IS-A prowadzi do hierarchii, której kompozycja zwykle unika.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.inheritance.php
 */
