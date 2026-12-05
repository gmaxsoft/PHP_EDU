<?php

declare(strict_types=1);

/**
 * TEMAT: Pipe operator – operator potoku |>
 *
 * Minimalna wersja: PHP 8.5
 *
 * DEFINICJA:
 * Operator |> przekazuje wartość po lewej stronie jako jedyny argument
 * wywoływalnej wartości po prawej. Łańcuch czyta się od lewej do prawej,
 * zamiast od środka zagnieżdżonych wywołań na zewnątrz.
 *
 * JAK TO DZIAŁA:
 * Prawa strona musi być wywoływalna i przyjmować dokładnie jeden parametr.
 * Funkcja strzałkowa w łańcuchu musi być w nawiasach, inaczej składnia
 * jest niejednoznaczna i kończy się błędem. Operator jest łączny lewostronnie.
 * Nie służy do funkcji o kilku obowiązkowych parametrach, dopóki nie owiniemy
 * ich w funkcję jednoargumentową. Częściowe stosowanie argumentów ze znakiem
 * zapytania pojawiło się później i nie jest częścią PHP 8.5.
 *
 * KIEDY UŻYWAMY:
 * Gdy kilka czystych przekształceń układa się w jeden ciąg: przycięcie,
 * zamiana, normalizacja. Kolejność czytania pokrywa się wtedy z kolejnością
 * obliczeń.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy krok ma dwa istotne argumenty i owinięcie fn tylko zaciemnia wywołanie.
 * Gdy któryś krok ma skutek uboczny albo wczesne wyjście – zwykły kod
 * z nazwanymi zmiennymi pośrednimi jest wtedy uczciwszy. Nie zastępujemy
 * potokiem czytelnej pętli tylko dlatego, że operator jest nowy.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kolekcje frameworka od dawna składają przekształcenia metodami
 * map() i filter(). Operator |> robi pokrewną rzecz dla zwykłych funkcji
 * PHP. W aplikacji Laravel wybór zależy od tego, czy dane są kolekcją,
 * czy pojedynczą wartością przekształcaną funkcjami języka.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.operators.functional.php
 * https://www.php.net/releases/8.5/en.php
 */

echo '=== TEMAT: pipe operator ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$title = ' PHP 8.5 Released ';

$nested = strtolower(
    str_replace(
        '.',
        '',
        str_replace(' ', '-', trim($title)),
    ),
);

echo 'ANTYPRZYKŁAD zagnieżdżenia jest poprawny, ale czytany od środka: ' . $nested . PHP_EOL;

/*
 * Funkcja strzałkowa bez nawiasów w potoku jest błędem składniowym PHP 8.5.
 * Zostaje w komentarzu, żeby plik dało się uruchomić:
 *
 * $title |> fn (string $str): string => str_replace(' ', '-', $str)
 */

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$slug = $title
    |> trim(...)
    |> (fn (string $value): string => str_replace(' ', '-', $value))
    |> (fn (string $value): string => str_replace('.', '', $value))
    |> strtolower(...);

$length = 'Hello World' |> strlen(...);

echo 'POPRAWNY PRZYKŁAD potoku: ' . $slug . PHP_EOL;
echo 'Długość po potoku: ' . $length . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD zagnieżdżenia jest poprawny, ale czytany od środka: php-85-released
POPRAWNY PRZYKŁAD potoku: php-85-released
Długość po potoku: 11
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * |> przekazuje lewą wartość do jednoargumentowej funkcji po prawej.
 * Funkcję strzałkową w łańcuchu bierzemy w nawias. Potok porządkuje
 * czyste przekształcenia. Kroki z wieloma argumentami albo ze skutkami
 * ubocznymi zostawiamy w zwykłym kodzie.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.operators.functional.php
 */
