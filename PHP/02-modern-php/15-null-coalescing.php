<?php

declare(strict_types=1);

/**
 * TEMAT: Null coalescing – scalanie z null (?? oraz ??=)
 *
 * Minimalna wersja: PHP 7.4
 *
 * DEFINICJA:
 * Wyrażenie $value ?? $fallback zwraca $value, gdy ta zmienna istnieje
 * i nie jest null. W przeciwnym razie zwraca $fallback. Operator ??=
 * przypisuje prawą stronę tylko wtedy, gdy lewa jest nieustawiona albo null.
 *
 * JAK TO DZIAŁA:
 * ?? interesuje się wyłącznie null i brakiem zmiennej albo klucza.
 * Nie traktuje zera, pustego napisu ani false jako braku. Operator ?:
 * (elvis) działa inaczej: używa prawej strony dla każdej wartości,
 * którą PHP uznaje za fałszywą. Pomylenie tych operatorów zmienia
 * znaczenie kodu, zwłaszcza przy ilości 0 i pustym, ale świadomie
 * przekazanym napisie.
 *
 * KIEDY UŻYWAMY:
 * Przy wartości opcjonalnej, gdy null znaczy „weź domyślną”, a 0 albo
 * pusty napis są danymi. Przy litym uzupełnieniu klucza konfiguracji,
 * którego jeszcze nie ma.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy pusty napis też ma uruchomić wartość domyślną – wtedy warunek
 * powinien być jawny, bo ?? tego nie zrobi. Nie używamy ?? do tłumienia
 * niezdefiniowanej zmiennej w nowym kodzie: brak klucza w danych
 * zewnętrznych bywa wart osobnej walidacji.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Odczyt konfiguracji i parametrów z wartością domyślną korzysta z tego
 * rozróżnienia. Pomocnik config() ma własną wartość domyślną. We własnym
 * kodzie ?? jest czytelny właśnie dlatego, że nie myli null z zerem.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.operators.comparison.php#language.operators.comparison.coalesce
 */

echo '=== TEMAT: null coalescing ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$quantity = 0;
$wrongDefault = $quantity ?: 1;
echo 'ANTYPRZYKŁAD operatora ?: zamienia legalne zero na ' . $wrongDefault . '.' . PHP_EOL;
echo 'To błąd logiczny, jeśli zero sztuk jest poprawną odpowiedzią magazynu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

/** @var array<string, int|string|null> $input */
$input = [
    'quantity' => 0,
    'coupon' => '',
    'note' => null,
];

$quantity = $input['quantity'] ?? 1;
$coupon = $input['coupon'] ?? 'BRAK';
$note = $input['note'] ?? 'brak uwagi';
$city = $input['city'] ?? 'niepodane';

$cache = null;
$cache ??= 'wartość uzupełniona';
$cache ??= 'ta wartość nie nadpisze poprzedniej';

echo 'Ilość 0 zostaje: ' . $quantity . PHP_EOL;
echo 'Pusty kupon zostaje pusty: "' . $coupon . '"' . PHP_EOL;
echo 'note równe null dostaje tekst: ' . $note . PHP_EOL;
echo 'Brakujący klucz city: ' . $city . PHP_EOL;
echo 'Przypisanie ??=: ' . $cache . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD operatora ?: zamienia legalne zero na 1.
To błąd logiczny, jeśli zero sztuk jest poprawną odpowiedzią magazynu.
Ilość 0 zostaje: 0
Pusty kupon zostaje pusty: ""
note równe null dostaje tekst: brak uwagi
Brakujący klucz city: niepodane
Przypisanie ??=: wartość uzupełniona
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * ?? i ??= reagują na null oraz brak klucza. Nie ruszają zera,
 * false ani pustego napisu. Operator ?: obejmuje wszystkie wartości
 * fałszywe i dlatego nie jest zamiennikiem scalania z null.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.operators.comparison.php#language.operators.comparison.coalesce
 */
