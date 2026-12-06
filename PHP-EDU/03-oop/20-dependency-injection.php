<?php

declare(strict_types=1);

/**
 * TEMAT: Dependency Injection – wstrzykiwanie zależności
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * DI (Dependency Injection – wstrzykiwanie zależności) oznacza, że obiekt
 * dostaje współpracowników z zewnątrz, zamiast tworzyć ich sobie przez new.
 * Najczęściej dzieje się to w konstruktorze (Constructor Injection).
 * Method Injection podaje zależność do jednej metody. Setter Injection
 * ustawia ją później, już po utworzeniu obiektu, i bywa najsłabszy,
 * bo obiekt przez chwilę może być niekompletny.
 *
 * JAK TO DZIAŁA:
 * Klasa zapisuje zależność w prywatnej właściwości i używa jej w metodach.
 * Na granicy programu, w korzeniu kompozycji, ktoś raz wykonuje new
 * i przekazuje gotowe obiekty. Dzięki temu tę samą klasę procesu można
 * uruchomić z inną bramką albo z atrapą w teście. Loose coupling
 * (luźne powiązanie) polega na tym, że zmiana szczegółu nie wymaga edycji
 * procesu. Tight coupling (silne powiązanie) powstaje, gdy proces sam
 * wybiera konkretną klasę przez new.
 *
 * KIEDY UŻYWAMY:
 * Gdy współpracownik ma więcej niż jedną sensowną realizację, sięga do
 * świata zewnętrznego albo utrudnia test. Konstruktor jest domyślnym miejscem,
 * bo obiekt od pierwszej chwili ma komplet zależności.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie wstrzykujemy wszystkiego. Obiekt wartości, wyjątek i DTO zwykle
 * tworzy się przez new w miejscu użycia, bo nie mają wymiennej realizacji.
 * Setter injection nie powinien być sposobem na ciche domknięcie obiektu,
 * który dało się złożyć w konstruktorze.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Service Container czyta konstruktory i sam wstrzykuje zależności.
 * To automatyzacja tego samego gestu, który w tym pliku widać ręcznie.
 * Zrozumienie ręcznego new w korzeniu kompozycji jest warunkiem zrozumienia,
 * co kontener robi w tle. Kontener nie jest samą zasadą wstrzykiwania.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.decon.php
 */

echo '=== TEMAT: dependency injection ===' . PHP_EOL;

interface Gateway
{
    public function charge(int $amount): string;
}

final class CardGateway implements Gateway
{
    public function charge(int $amount): string
    {
        return 'karta:' . $amount;
    }
}

final class TestGateway implements Gateway
{
    public function charge(int $amount): string
    {
        return 'test:' . $amount;
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class TightCheckout
{
    public function pay(int $amount): string
    {
        $gateway = new CardGateway();

        return $gateway->charge($amount);
    }
}

echo 'ANTYPRZYKŁAD sam tworzy bramkę: ' . (new TightCheckout())->pay(1000) . PHP_EOL;
echo 'Test nie podstawi innej realizacji bez zmiany tej klasy. To silne powiązanie.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final readonly class Checkout
{
    public function __construct(private Gateway $gateway)
    {
    }

    public function pay(int $amount): string
    {
        return $this->gateway->charge($amount);
    }
}

function payWith(Gateway $gateway, int $amount): string
{
    return $gateway->charge($amount);
}

echo 'Constructor Injection: ' . (new Checkout(new CardGateway()))->pay(1000) . PHP_EOL;
echo 'Ta sama klasa z atrapą: ' . (new Checkout(new TestGateway()))->pay(1000) . PHP_EOL;
echo 'Method Injection: ' . payWith(new TestGateway(), 500) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD sam tworzy bramkę: karta:1000
Test nie podstawi innej realizacji bez zmiany tej klasy. To silne powiązanie.
Constructor Injection: karta:1000
Ta sama klasa z atrapą: test:1000
Method Injection: test:500
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Wstrzykiwanie zależności oddaje wybór realizacji na zewnątrz klasy.
 * Konstruktor jest miejscem domyślnym. new zostaje w korzeniu kompozycji
 * i przy obiektach, które nie są wymiennymi współpracownikami.
 * Kontener Laravel automatyzuje ten gest, ale go nie zastępuje pojęciowo.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.decon.php
 */
