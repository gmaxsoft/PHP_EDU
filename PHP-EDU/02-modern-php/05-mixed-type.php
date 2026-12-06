<?php

declare(strict_types=1);

/**
 * TEMAT: mixed – typ oznaczający dowolną wartość
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * mixed oznacza, że wartość może być dowolnego typu, łącznie z null.
 * Jest to jawny zapis tego, co wcześniej wynikało z braku deklaracji.
 * Różnica jest istotna: brak deklaracji może być niedopatrzeniem,
 * a mixed jest decyzją „tu naprawdę przyjmujemy wszystko”.
 *
 * JAK TO DZIAŁA:
 * Dla parametru mixed praktycznie nie ma TypeError wynikającego z typu,
 * bo każdy typ jest zgodny. Kontrakt przesuwa się do środka funkcji
 * i do komentarzy. Narzędzia analizy statycznej też wiedzą wtedy mniej.
 * Zwrócenie mixed mówi wywołującemu: sam sprawdź, co dostałeś.
 *
 * Porównanie z sąsiednimi pojęciami:
 * - void: funkcja nic nie zwraca;
 * - never: funkcja nie wraca do wywołującego;
 * - null: brak wartości, ale otaczający typ może być znany (?string);
 * - mixed: wartość jest, lecz jej typ nie jest częścią kontraktu.
 *
 * KIEDY UŻYWAMY:
 * Na granicy z danymi, których kształt ustala się później: surowy
 * wynik json_decode() zanim sprawdzimy strukturę, wartość w loggerze,
 * który umie wypisać cokolwiek. mixed bywa uczciwy w kodzie infrastruktury.
 *
 * KIEDY NIE UŻYWAMY:
 * W regułach dziedziny. Jeśli funkcja i tak na początku robi is_string()
 * albo is_int() i resztę odrzuca, to jej kontraktem jest unia albo
 * konkretny typ, a mixed tylko opóźnia informację o błędzie.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontener usług potrafi oddać mixed, dopóki programista nie wskaże typu.
 * Kod aplikacji powinien jak najszybciej zawęzić takie wartości
 * do modeli, obiektów wartości i typów skalarnych. Im dłużej mixed
 * wędruje przez kontrolery i usługi, tym słabszy jest kontrakt.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.mixed.php
 */

echo '=== TEMAT: mixed ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/**
 * Autor dopisał mixed, ale funkcja obsługuje wyłącznie dodatni int.
 * Wywołujący dowiaduje się o tym dopiero wewnątrz, i to wyjątkiem.
 * Oznaczenie mixed osłabiło kontrakt, zamiast go opisać.
 */
function badNormalizeQuantity(mixed $quantity): int
{
    if (!is_int($quantity) || $quantity < 1) {
        throw new InvalidArgumentException('Ilość musi być dodatnim int.');
    }

    return $quantity;
}

try {
    badNormalizeQuantity('2');
} catch (InvalidArgumentException $exception) {
    echo 'ANTYPRZYKŁAD: mixed wpuścił string, a reguła i tak go odrzuciła.' . PHP_EOL;
}

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function normalizeQuantity(int $quantity): int
{
    if ($quantity < 1) {
        throw new InvalidArgumentException('Ilość musi być dodatnia.');
    }

    return $quantity;
}

/**
 * mixed jest tu uzasadniony: logger nie interpretuje wartości,
 * tylko pokazuje jej typ i skrócony opis diagnostyczny.
 */
function diagnostic(mixed $value): string
{
    return get_debug_type($value);
}

echo 'POPRAWNY PRZYKŁAD ilości: ' . normalizeQuantity(2) . PHP_EOL;
echo 'Diagnostyka int: ' . diagnostic(2) . PHP_EOL;
echo 'Diagnostyka null: ' . diagnostic(null) . PHP_EOL;
echo 'Diagnostyka obiektu: ' . diagnostic(new stdClass()) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: mixed wpuścił string, a reguła i tak go odrzuciła.
POPRAWNY PRZYKŁAD ilości: 2
Diagnostyka int: int
Diagnostyka null: null
Diagnostyka obiektu: stdClass
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * mixed jest uczciwy tylko wtedy, gdy funkcja naprawdę obsługuje
 * dowolną wartość. Jeśli zaraz potem zawęża typ ręcznie, deklaracja
 * powinna pokazać ten węższy kontrakt. mixed nie jest synonimem
 * void, never ani null.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.mixed.php
 */
