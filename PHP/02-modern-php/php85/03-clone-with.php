<?php

declare(strict_types=1);

/**
 * TEMAT: clone with – klonowanie ze zmianą właściwości
 *
 * Minimalna wersja: PHP 8.5
 *
 * DEFINICJA:
 * Od PHP 8.5 clone jest funkcją i przyjmuje drugi argument: tablicę
 * właściwości, które w kopii mają dostać nowe wartości. Reszta stanu
 * pozostaje jak w oryginale. To językowe wsparcie wzorca „with”,
 * szczególnie dla klas readonly, których właściwości nie wolno zmienić
 * po konstrukcji.
 *
 * JAK TO DZIAŁA:
 * clone($object, ['alpha' => 128]) tworzy nowy obiekt i przypisuje
 * wymienione właściwości już na kopii. Obiekt źródłowy się nie zmienia.
 * Klucze tablicy muszą odpowiadać właściwościom dostępnym do takiego zapisu.
 * Walidacja z konstruktorza nie uruchamia się drugi raz sama z siebie,
 * więc reguły, które żyją tylko w konstruktorze, trzeba świadomie
 * wywołać albo trzymać w miejscu wspólnym dla konstruktora i with.
 *
 * KIEDY UŻYWAMY:
 * Gdy obiekt wartości ma kilka pól i metoda with zmienia jedno z nich,
 * a ręczne new self(...) powtarza całą listę. Przy klasach readonly
 * jest to naturalny sposób uzyskania „zmienionej kopii”.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy zmiana dotyczy encji o tożsamości, na przykład zamówienia o stałym
 * identyfikatorze: tam zwykle zmieniamy stan metodą, a nie klonujemy
 * historii. Nie używamy clone with, by ominąć prywatną regułę obiektu
 * z zewnątrz. Tablica kluczy jako napisy gubi też kontrolę typów na etapie
 * nazwy właściwości, więc w publicznym API często lepsza jest nazwana metoda.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Obiekty wartości w domenie aplikacji, na przykład kolor, kwota z osobnym
 * składnikiem albo dane polecenia, mogą wystawiać metody withX oparte
 * na clone with. Modele Eloquent nie są takimi wartościami: mają tożsamość
 * rekordu i własny cykl zapisu.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.cloning.php
 * https://www.php.net/releases/8.5/en.php
 */

echo '=== TEMAT: clone with ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

readonly class VerboseColor
{
    public function __construct(
        public int $red,
        public int $green,
        public int $blue,
        public int $alpha = 255,
    ) {
    }

    public function withAlpha(int $alpha): self
    {
        $values = get_object_vars($this);
        $values['alpha'] = $alpha;

        return new self(...$values);
    }
}

$verbose = new VerboseColor(79, 91, 147);
$verboseCopy = $verbose->withAlpha(128);
echo 'ANTYPRZYKŁAD działa, ale sam przepisuje wszystkie właściwości: alpha=' . $verboseCopy->alpha . PHP_EOL;
echo 'Przy kolejnym polu łatwo pominąć składnik w ręcznym new self().' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

readonly class Color
{
    public function __construct(
        public int $red,
        public int $green,
        public int $blue,
        public int $alpha = 255,
    ) {
    }

    public function withAlpha(int $alpha): self
    {
        return clone($this, [
            'alpha' => $alpha,
        ]);
    }
}

$blue = new Color(79, 91, 147);
$transparent = $blue->withAlpha(128);

echo 'Oryginał alpha=' . $blue->alpha . PHP_EOL;
echo 'Kopia alpha=' . $transparent->alpha . ', red=' . $transparent->red . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD działa, ale sam przepisuje wszystkie właściwości: alpha=128
Przy kolejnym polu łatwo pominąć składnik w ręcznym new self().
Oryginał alpha=255
Kopia alpha=128, red=79
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * clone($object, ['właściwość' => $wartość]) zwraca kopię ze zmienionymi
 * polami i nie rusza oryginału. W publicznym API warto owinąć to nazwaną
 * metodą, która nadal pilnuje reguł dziedziny.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.cloning.php
 */
