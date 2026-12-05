<?php

declare(strict_types=1);

/**
 * TEMAT: Intersection types – typy iloczynowe
 *
 * Minimalna wersja: PHP 8.1
 *
 * DEFINICJA:
 * Typ iloczynowy wymaga, żeby wartość spełniała wszystkie wymienione
 * typy naraz. Zapis Printable&Exportable oznacza obiekt, który implementuje
 * oba interfejsy. To przeciwieństwo unii: unia mówi „którykolwiek”,
 * iloczyn mówi „wszystkie”.
 *
 * JAK TO DZIAŁA:
 * PHP sprawdza zgodność przy wywołaniu. Klasa musi implementować każdy
 * interfejs z iloczynu. Dzięki temu w ciele funkcji wolno wołać metody
 * z obu kontraktów bez dodatkowego sprawdzania. Typ iloczynowy nie tworzy
 * nowego interfejsu w systemie typów na stałe; opisuje wymaganie w jednym miejscu.
 *
 * KIEDY UŻYWAMY:
 * Gdy operacja uczciwie potrzebuje dwóch niezależnych zdolności naraz,
 * a tworzenie trzeciego interfejsu tylko dla tej jednej funkcji
 * nie wnosi nazwy zrozumiałej dla reszty modelu.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy para interfejsów powtarza się w całym projekcie – wtedy nazwany
 * interfejs łączący jest czytelniejszy. Nie używamy iloczynu, by obejść
 * zbyt szeroki interfejs; najpierw warto go zwęzić
 * (Interface Segregation Principle – zasada segregacji interfejsów).
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Typ iloczynowy bywa używany w kodzie, który potrzebuje jednocześnie
 * na przykład obiektu odpowiedzi i kontraktu nagłówków. W aplikacji
 * częściej projektuje się jeden celowy interfejs. Warto znać iloczyn,
 * bo pojawia się w sygnaturach bibliotek i komunikatach analizy statycznej.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.composite.intersection
 */

echo '=== TEMAT: intersection types ===' . PHP_EOL;

interface Printable
{
    public function print(): string;
}

interface Exportable
{
    public function export(): string;
}

final class PdfReport implements Printable, Exportable
{
    public function print(): string
    {
        return 'podgląd PDF';
    }

    public function export(): string
    {
        return 'plik.pdf';
    }
}

final class PlainNote implements Printable
{
    public function print(): string
    {
        return 'notatka';
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badPublish(object $document): string
{
    if (!$document instanceof Printable || !$document instanceof Exportable) {
        throw new InvalidArgumentException('Obiekt nie spełnia obu ról.');
    }

    return $document->print() . ' / ' . $document->export();
}

try {
    badPublish(new PlainNote());
} catch (InvalidArgumentException) {
    echo 'ANTYPRZYKŁAD: object odkłada sprawdzenie do wnętrza funkcji.' . PHP_EOL;
}

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function publish(Printable&Exportable $document): string
{
    return $document->print() . ' / ' . $document->export();
}

echo 'POPRAWNY PRZYKŁAD: ' . publish(new PdfReport()) . PHP_EOL;

// PlainNote nie przejdzie przez typ iloczynowy. Taki błąd pokazujemy
// jako złapany TypeError, bez dopuszczania do nieobsłużonego przerwania.
try {
    publish(new PlainNote());
} catch (TypeError) {
    echo 'Klasa tylko do druku nie spełnia iloczynu Printable&Exportable.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: object odkłada sprawdzenie do wnętrza funkcji.
POPRAWNY PRZYKŁAD: podgląd PDF / plik.pdf
Klasa tylko do druku nie spełnia iloczynu Printable&Exportable.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Typ iloczynowy wymaga wszystkich wymienionych kontraktów naraz.
 * Unia wymaga jednego z nich. Gdy takie połączenie jest stałą częścią
 * modelu, nazwany interfejs bywa czytelniejszy od powtarzanego iloczynu.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.composite.intersection
 */
