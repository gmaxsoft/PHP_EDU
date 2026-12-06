<?php

declare(strict_types=1);

/**
 * TEMAT: array_first() i array_last()
 *
 * Minimalna wersja: PHP 8.5
 *
 * DEFINICJA:
 * array_first() zwraca pierwszą wartość tablicy, a array_last() ostatnią,
 * niezależnie od tego, jakie klucze tablica ma w środku. Dla pustej tablicy
 * obie funkcje zwracają null.
 *
 * JAK TO DZIAŁA:
 * Liczy się kolejność elementów, nie sortowanie numeryczne kluczy.
 * Funkcja zwraca wartość, nie klucz. Jeśli samą wartością bywa null,
 * wyniku nie da się odróżnić od pustej tablicy bez osobnego sprawdzenia
 * tablicy. Zero i pusty napis są zwykłymi wartościami i nie są zamieniane na null.
 *
 * KIEDY UŻYWAMY:
 * Gdy potrzebujemy skrajnego elementu listy albo mapy w jej bieżącej
 * kolejności i nie chcemy ręcznie przesuwać wskaźnika funkcjami reset()
 * oraz end(), które przy okazji zmieniają wewnętrzny wskaźnik tablicy.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy potrzebny jest klucz albo element według warunku – wtedy bliższe
 * są array_key_first(), array_find() i array_find_key(). Nie traktujemy
 * null z pustej tablicy jak zera w magazynie bez sprawdzenia, czy tablica
 * w ogóle ma elementy.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kolekcje mają first() i last(). Funkcje PHP 8.5 są odpowiednikiem
 * dla tablicy. W kodzie frameworka nadal spotkamy metody kolekcji,
 * bo niosą łańcuchowanie; przy zwykłej tablicy nie trzeba jej owijać.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/function.array-first.php
 * https://www.php.net/manual/en/function.array-last.php
 */

echo '=== TEMAT: array_first i array_last ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$stock = ['kurier' => 12, 'list' => 0];
$legacyFirst = reset($stock);
$legacyLast = end($stock);
echo 'ANTYPRZYKŁAD reset/end zwraca ' . $legacyFirst . ' i ' . $legacyLast . ', ale przesuwa wskaźnik tablicy.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

echo 'Pierwsza wartość: ' . array_first($stock) . PHP_EOL;
echo 'Ostatnia wartość: ' . array_last($stock) . PHP_EOL;
echo 'Pusta tablica, array_first: ' . var_export(array_first([]), true) . PHP_EOL;
echo 'Zero jako ostatni element nie jest null: ' . var_export(array_last($stock), true) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD reset/end zwraca 12 i 0, ale przesuwa wskaźnik tablicy.
Pierwsza wartość: 12
Ostatnia wartość: 0
Pusta tablica, array_first: NULL
Zero jako ostatni element nie jest null: 0
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * array_first() i array_last() czytają skrajne wartości bez ruszania
 * wskaźnika tablicy. Pusta tablica daje null. Zero pozostaje zerem.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/function.array-first.php
 * https://www.php.net/manual/en/function.array-last.php
 */
