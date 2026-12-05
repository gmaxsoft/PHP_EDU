<?php

declare(strict_types=1);

/**
 * TEMAT: Arrow functions – funkcje strzałkowe
 *
 * Minimalna wersja: PHP 7.4
 *
 * DEFINICJA:
 * Funkcja strzałkowa to krótka funkcja anonimowa o składni
 * fn (argumenty): typ => wyrażenie. Ma dokładnie jedno wyrażenie
 * i jego wartość jest wynikiem. Nie ma ciała z instrukcjami.
 *
 * JAK TO DZIAŁA:
 * Zmienne z otaczającego zakresu są widoczne automatycznie, przez wartość,
 * bez słowa use. Nie da się przez to zmienić zmiennej zewnętrznej.
 * Nie da się też dopisać kilku instrukcji, warunku z blokiem ani pętli.
 * Jeśli to jest potrzebne, właściwym narzędziem jest zwykła funkcja
 * anonimowa (closure) albo zwykła funkcja nazwana.
 *
 * KIEDY UŻYWAMY:
 * W krótkich przekształceniach przekazywanych do array_map(),
 * usort() albo podobnych operacji: jedno czytelne wyrażenie.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy warunek, przypisanie albo kilka kroków nie mieści się w wyrażeniu
 * bez utraty czytelności. Długa funkcja strzałkowa, którą trzeba czytać
 * jak zdanie wielokrotnie złożone, jest gorsza od nazwanego closure.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kolekcje i zapytania często przyjmują krótkie fn. Reguła walidacji
 * albo filtr, który potrzebuje kilku kroków i nazwy, powinien być
 * metodą albo klasą, a nie rozdętą funkcją strzałkową.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/functions.arrow.php
 */

echo '=== TEMAT: arrow functions ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$rate = 2;
$bad = array_map(
    static fn (int $net): string => number_format($net * $rate / 100, 2, ',', ' ') . ' PLN (' . (string) $net . ' gr)',
    [1000, 2500],
);
echo 'ANTYPRZYKŁAD mieści się w składni, ale wyrażenie jest już osobną regułą biznesową.' . PHP_EOL;
echo 'Wynik: ' . implode('; ', $bad) . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$nets = [1000, 2500, 800];
$doubled = array_map(static fn (int $net): int => $net * $rate, $nets);
echo 'POPRAWNY PRZYKŁAD, krótkie przekształcenie: ' . implode(', ', $doubled) . PHP_EOL;

$aboveThousand = array_values(array_filter(
    $nets,
    static fn (int $net): bool => $net >= 1000,
));
echo 'Filtr: ' . implode(', ', $aboveThousand) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * Funkcja strzałkowa podwaja grosze, widząc $rate z zewnątrz bez use.
 * Dłuższe formatowanie w antyprzykładzie działa, ale jest trudniejsze
 * w utrzymaniu niż nazwana funkcja.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Funkcja strzałkowa nadaje się do jednego wyrażenia i sama widzi
 * zmienne zewnętrzne przez wartość. Kilka instrukcji albo zmiana
 * zmiennej zewnętrznej wymagają zwykłego closure.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/functions.arrow.php
 */
