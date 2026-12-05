<?php

declare(strict_types=1);

/**
 * TEMAT: Interface Segregation Principle – zasada segregacji interfejsów
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Kod nie powinien zależeć od metod, których nie używa. Interfejs
 * jest mały i dotyczy jednej roli. Gruby interfejs zmusza klasę do metod
 * pustych albo zgłaszających „nie obsługuję”, co jest sygnałem, że kontrakt
 * skleja kilka ról.
 *
 * JAK TO DZIAŁA:
 * Zamiast jednego Workera z pracą, jedzeniem i zarządzaniem powstają
 * osobne interfejsy. Człowiek może spełniać wszystkie. Robot spełnia tylko
 * pracę. Wywołujący, który każe jeść, zależy od interfejsu jedzenia,
 * więc w ogóle nie przyjmuje robota.
 *
 * KIEDY UŻYWAMY:
 * Gdy część implementacji nie potrafi uczciwie wykonać części metod
 * albo gdy wywołujący używa tylko wycinka dużego kontraktu.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie tniemy interfejsu na metody po jednej, jeśli te metody zawsze
 * występują razem i zawsze mają tę samą realizację. Zbyt drobne interfejsy
 * utrudniają czytanie tak samo jak jeden nadmiernie gruby.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontrakty frameworka są rozdzielone według ról: kolejka, poczta, pliki.
 * Własny interfejs „usługi sklepu”, który jednocześnie płatności, fakturuje
 * i drukuje, zmusza atrapę w teście do metod spoza badanego przypadku.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */

echo '=== TEMAT: interface segregation ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

interface Worker
{
    public function work(): string;

    public function eat(): string;
}

final class Robot implements Worker
{
    public function work(): string
    {
        return 'robot pracuje';
    }

    public function eat(): string
    {
        throw new RuntimeException('Robot nie je.');
    }
}

echo 'ANTYPRZYKŁAD: robot musi mieć metodę eat(), choć rola pracy jej nie potrzebuje.' . PHP_EOL;

try {
    (new Robot())->eat();
} catch (RuntimeException $exception) {
    echo $exception->getMessage() . PHP_EOL;
}

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

interface Workable
{
    public function work(): string;
}

interface Feedable
{
    public function eat(): string;
}

final class Machine implements Workable
{
    public function work(): string
    {
        return 'maszyna pracuje';
    }
}

final class Person implements Workable, Feedable
{
    public function work(): string
    {
        return 'osoba pracuje';
    }

    public function eat(): string
    {
        return 'osoba je';
    }
}

function runShift(Workable $worker): string
{
    return $worker->work();
}

echo 'POPRAWNY PRZYKŁAD maszyna: ' . runShift(new Machine()) . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD osoba: ' . runShift(new Person()) . ' / ' . (new Person())->eat() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: robot musi mieć metodę eat(), choć rola pracy jej nie potrzebuje.
Robot nie je.
POPRAWNY PRZYKŁAD maszyna: maszyna pracuje
POPRAWNY PRZYKŁAD osoba: osoba pracuje / osoba je
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Interfejs powinien opisywać rolę, której wywołujący naprawdę potrzebuje.
 * Klasa może spełniać kilka ról. Metoda istniejąca tylko po to, by rzucić
 * „nie obsługuję”, zwykle oznacza zbyt gruby kontrakt.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */
