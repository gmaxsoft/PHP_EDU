<?php

declare(strict_types=1);

/**
 * TEMAT: declare(strict_types=1) – tryb ścisłego typowania skalarnego
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Dyrektywa strict_types włącza w danym pliku ścisłe sprawdzanie
 * typów skalarnych (string, int, float, bool) w wywołaniach funkcji
 * i metod. Bez niej PHP działa w trybie koercyjnym, zwanym też słabym:
 * potrafi zamienić napis "10" na liczbę 10, zanim funkcja zobaczy argument.
 *
 * JAK TO DZIAŁA:
 * Liczy się plik, w którym jest wywołanie, a nie plik, w którym funkcję
 * napisano. Jeden plik ze strict_types może wołać funkcję z pliku bez
 * tej dyrektywy i wywołanie i tak będzie ścisłe. Odwrotnie też:
 * plik bez dyrektywy, wołając funkcję z biblioteki ze strict_types,
 * nadal korzysta z koercji.
 *
 * TypeError to wyjątek zgłaszany, gdy wartość nie pasuje do zadeklarowanego
 * typu i nie wolno jej po cichu przekonwertować. Da się go złapać,
 * ale łapanie go po to, by „naprawić” złe wywołanie we własnym kodzie,
 * zwykle maskuje błąd programisty.
 *
 * KIEDY UŻYWAMY:
 * W nowym kodzie aplikacji i bibliotek. Ścisły tryb przesuwa odkrycie
 * pomyłki na granicę funkcji, zanim zła wartość wejdzie głębiej
 * w reguły biznesowe.
 *
 * KIEDY NIE UŻYWAMY:
 * Dyrektywa nie zastępuje walidacji danych od użytkownika. Napis z formularza
 * pozostaje napisem, dopóki świadomie go nie zinterpretujemy (na przykład
 * filtrem liczbowym, który odrzuca "10abc" i pusty tekst). strict_types
 * nie sprawdza też zakresu, formatu kodu pocztowego ani sensu biznesowego.
 * Nie wyłącza się jej w pojedynczej funkcji: obowiązuje cały plik.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Szkielet aplikacji Laravel i nowoczesne pakiety zakładają strict_types
 * w kodzie aplikacji. Rzutowanie danych żądania HTTP na liczby i daty
 * odbywa się jawnie, na przykład w Form Request, a nie przez przypadek
 * przy wywołaniu metody typowanej.
 *
 * Osobne pliki tego porównania:
 * - strict-callers/call-with-strict-types.php
 * - strict-callers/call-without-strict-types.php
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php
 */

echo '=== TEMAT: strict_types ===' . PHP_EOL;

function scale(int $factor): int
{
    return $factor * 2;
}

echo 'Wywołanie scale(4) = ' . scale(4) . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/*
 * Przekazanie napisu do parametru int w pliku ze strict_types
 * kończy się TypeError. Gdyby ten plik nie miał dyrektywy,
 * wywołanie scale("4") zwróciłoby 8 i błąd formatu danych
 * przeszedłby niezauważony. To nie jest błąd składni.
 * To odrzucenie wartości w czasie działania.
 *
 * Osobny plik call-without-strict-types.php pokazuje tę koercję
 * na żywo, bo w tym pliku nie da się jej włączyć lokalnie.
 */

try {
    scale('4');
    echo 'Ten komunikat się nie pojawi.' . PHP_EOL;
} catch (TypeError $exception) {
    echo 'ANTYPRZYKŁAD odrzucony przez TypeError: argument "4" jest string, nie int.' . PHP_EOL;
}

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

/**
 * Walidacja danych zewnętrznych jest osobnym krokiem.
 * Dopiero sprawdzona liczba może wejść do funkcji typowanej.
 */
function parsePositiveInt(string $raw): int
{
    if (preg_match('/^[1-9][0-9]*$/', $raw) !== 1) {
        throw new InvalidArgumentException('Oczekiwano dodatniej liczby całkowitej w zapisie dziesiętnym.');
    }

    return (int) $raw;
}

$factor = parsePositiveInt('4');
echo 'POPRAWNY PRZYKŁAD: po jawnej walidacji scale(' . $factor . ') = ' . scale($factor) . PHP_EOL;

try {
    parsePositiveInt('4szt');
} catch (InvalidArgumentException $exception) {
    echo 'Walidacja odrzuca "4szt", czego samo typowanie by nie opisało tak jasno.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
Wywołanie scale(4) = 8
ANTYPRZYKŁAD odrzucony przez TypeError: argument "4" jest string, nie int.
POPRAWNY PRZYKŁAD: po jawnej walidacji scale(4) = 8
Walidacja odrzuca "4szt", czego samo typowanie by nie opisało tak jasno.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * strict_types dotyczy wywołań w pliku, który tę dyrektywę deklaruje.
 * Wykrywa niezgodność typów skalarnych, ale nie pilnuje reguł dziedziny.
 * Dane z zewnątrz najpierw walidujemy, potem przekazujemy już właściwym typem.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php
 */
