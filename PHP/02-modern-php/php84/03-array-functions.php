<?php

declare(strict_types=1);

/**
 * TEMAT: array_find(), array_find_key(), array_any() i array_all()
 *
 * Minimalna wersja: PHP 8.4
 *
 * DEFINICJA:
 * Te cztery funkcje przeszukują tablicę wywołaniem zwrotnym.
 * array_find() zwraca pierwszą wartość spełniającą warunek albo null.
 * array_find_key() zwraca pierwszy klucz albo null.
 * array_any() mówi, czy warunek jest prawdziwy dla co najmniej jednego elementu.
 * array_all() mówi, czy warunek jest prawdziwy dla każdego elementu.
 *
 * JAK TO DZIAŁA:
 * Wywołanie zwrotne dostaje wartość i klucz. Pusta tablica daje
 * u array_any() wynik false, a u array_all() wynik true: nie istnieje
 * element, który łamie warunek. array_find() zwraca null także wtedy,
 * gdy znalezioną wartością jest null, dlatego przy wartościach null
 * bezpieczniejszy bywa array_find_key() albo własna pętla z rozróżnieniem.
 *
 * KIEDY UŻYWAMY:
 * Gdy szukamy pierwszego pasującego elementu albo odpowiedzi tak/nie
 * i nie chcemy ręcznie przerywać pętli. Zamiar jest wtedy widoczny w nazwie.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy potrzebujemy wszystkich pasujących elementów – od tego jest array_filter().
 * Gdy warunek ma skutki uboczne. Gdy tablica jest ogromna, a i tak zaraz
 * będziemy ją całą przekształcać: jedno przejście własną pętlą bywa uczciwsze
 * niż kilka osobnych przeszukań.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kolekcje mają first(), contains() i every(). Funkcje PHP 8.4 są ich
 * odpowiednikiem dla zwykłej tablicy, bez tworzenia obiektu kolekcji.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/function.array-find.php
 */

echo '=== TEMAT: array_find i pokrewne ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$animals = ['dog', 'cat', 'cow', 'duck'];
$found = null;
foreach ($animals as $animal) {
    if (str_starts_with($animal, 'c')) {
        $found = $animal;
        break;
    }
}

echo 'ANTYPRZYKŁAD pętli działa i zwraca ' . (string) $found . ', ale zamiar ginie w sterowaniu break.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$startsWithC = static fn (string $value, int|string $key): bool => str_starts_with($value, 'c');

echo 'array_find: ' . array_find($animals, $startsWithC) . PHP_EOL;
echo 'array_find_key: ' . array_find_key($animals, $startsWithC) . PHP_EOL;
echo 'array_any dla prefiksu c: ' . (array_any($animals, $startsWithC) ? 'tak' : 'nie') . PHP_EOL;
echo 'array_all dla prefiksu c: ' . (array_all($animals, $startsWithC) ? 'tak' : 'nie') . PHP_EOL;
echo 'array_any na pustej tablicy: ' . (array_any([], $startsWithC) ? 'tak' : 'nie') . PHP_EOL;
echo 'array_all na pustej tablicy: ' . (array_all([], $startsWithC) ? 'tak' : 'nie') . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD pętli działa i zwraca cat, ale zamiar ginie w sterowaniu break.
array_find: cat
array_find_key: 1
array_any dla prefiksu c: tak
array_all dla prefiksu c: nie
array_any na pustej tablicy: nie
array_all na pustej tablicy: tak
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * array_find i array_find_key kończą się na pierwszym trafieniu.
 * array_any i array_all odpowiadają na pytanie o istnienie i o komplet.
 * Pusta tablica jest „nie” dla any i „tak” dla all. Do zebrania wszystkich
 * trafień służy array_filter().
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/function.array-find.php
 * https://www.php.net/manual/en/function.array-find-key.php
 * https://www.php.net/manual/en/function.array-any.php
 * https://www.php.net/manual/en/function.array-all.php
 */
