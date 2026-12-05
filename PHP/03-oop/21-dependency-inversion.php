<?php

declare(strict_types=1);

/**
 * TEMAT: Dependency Inversion, a nie sam skrót „DI”
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Te pojęcia nie są synonimami.
 *
 * Dependency Injection (wstrzykiwanie zależności) jest techniką: obiekt
 * dostaje współpracownika z zewnątrz. Można wstrzyknąć konkretną klasę.
 * Wtedy jest DI, ale nie ma jeszcze odwrócenia zależności.
 *
 * Dependency Inversion Principle (zasada odwrócenia zależności) mówi,
 * że moduł wysokiego poziomu nie zależy od modułu niskiego poziomu.
 * Oba zależą od abstrakcji. Abstrakcja nie zależy od szczegółu.
 * Szczegół zależy od abstrakcji.
 *
 * Inversion of Control (odwrócenie sterowania) oznacza, że to framework
 * woła nasz kod, a nie nasz kod woła framework w każdym kroku. Pętla
 * żądania HTTP jest tego przykładem: aplikacja nie steruje serwerem,
 * tylko wystawia metody, które serwer uruchamia.
 *
 * Dependency Injection Container (kontener wstrzykiwania zależności)
 * jest narzędziem, które tworzy obiekty i łączy je według typów.
 * Można mieć zasadę odwrócenia bez kontenera i kontener bez dobrej abstrakcji.
 *
 * JAK TO DZIAŁA:
 * Wysokopoziomowe złożenie zamówienia zależy od interfejsu bramki.
 * Niskopoziomowa klasa karty implementuje ten interfejs. Zmiana operatora
 * nie zmienia klasy zamówienia. Samo wstrzyknięcie new CardGateway
 * wprost do pola o typie CardGateway ułatwia test tylko częściowo:
 * proces nadal jest przywiązany do jednego typu konkretnego.
 *
 * KIEDY UŻYWAMY ZASADY:
 * Gdy szczegół może się zmienić, jest kosztowny w teście albo należy
 * do innej warstwy: płatność, poczta, magazyn danych.
 *
 * KIEDY NIE UŻYWAMY JEJ NA SIŁĘ:
 * Gdy współpracownik jest stabilnym obiektem wartości. Interfejs
 * powtarzający jedną klasę bez drugiej realizacji i bez atrapy nic nie odwraca.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontener jest narzędziem IoC: framework woła kontroler i uzupełnia
 * konstruktor. Wiązanie interfejsu z klasą w kontenerze jest miejscem,
 * w którym zasada odwrócenia staje się konfiguracją. Wstrzyknięcie
 * konkretnego modelu do akcji bywa zwykłym DI i często wystarcza.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */

echo '=== TEMAT: dependency inversion ===' . PHP_EOL;

interface PaymentGatewayInterface
{
    public function charge(int $amount): string;
}

final class CardGateway implements PaymentGatewayInterface
{
    public function charge(int $amount): string
    {
        return 'karta:' . $amount;
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final readonly class CheckoutWithConcrete
{
    public function __construct(private CardGateway $gateway)
    {
    }

    public function pay(int $amount): string
    {
        return $this->gateway->charge($amount);
    }
}

echo 'To jest DI, bo bramka przychodzi z zewnątrz: '
    . (new CheckoutWithConcrete(new CardGateway()))->pay(700) . PHP_EOL;
echo 'To nie jest jeszcze DIP: typ właściwości wskazuje konkretną klasę, nie abstrakcję.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final readonly class Checkout
{
    public function __construct(private PaymentGatewayInterface $gateway)
    {
    }

    public function pay(int $amount): string
    {
        return $this->gateway->charge($amount);
    }
}

echo 'DIP: proces zależy od interfejsu, szczegół od interfejsu: '
    . (new Checkout(new CardGateway()))->pay(700) . PHP_EOL;
echo 'Kontener nie jest tu użyty. Zasadę widać w ręcznym złożeniu obiektów.' . PHP_EOL;
echo 'IoC pojawiłby się, gdyby to framework wywołał Checkout, a nie ten plik.' . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
To jest DI, bo bramka przychodzi z zewnątrz: karta:700
To nie jest jeszcze DIP: typ właściwości wskazuje konkretną klasę, nie abstrakcję.
DIP: proces zależy od interfejsu, szczegół od interfejsu: karta:700
Kontener nie jest tu użyty. Zasadę widać w ręcznym złożeniu obiektów.
IoC pojawiłby się, gdyby to framework wywołał Checkout, a nie ten plik.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Wstrzykiwanie jest techniką dostarczenia obiektu. Odwrócenie zależności
 * jest zasadą: wysoki poziom i szczegół spotykają się na abstrakcji.
 * Odwrócenie sterowania oddaje wywołanie frameworkowi. Kontener jest
 * narzędziem, które potrafi te rzeczy zautomatyzować, ale nie jest ich definicją.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */
