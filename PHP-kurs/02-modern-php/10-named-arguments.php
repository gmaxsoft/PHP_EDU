<?php

declare(strict_types=1);

/**
 * TEMAT: Named arguments – argumenty nazwane
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * Argument nazwany wiąże wartość z nazwą parametru, a nie z jego pozycją.
 * Argument pozycyjny wiąże wartość z miejscem na liście. Oba sposoby
 * można łączyć, ale argumenty pozycyjne muszą wystąpić przed nazwanymi.
 *
 * JAK TO DZIAŁA:
 * Nazwa argumentu musi zgadzać się z nazwą parametru. Dzięki temu wolno
 * pominąć parametr opcjonalny ze środka sygnatury i podać tylko ten,
 * który chcemy zmienić. Nazwa parametru staje się częścią publicznego
 * kontraktu: zmiana nazwy psuje wywołania używające argumentów nazwanych,
 * nawet jeśli kolejność i typy zostały takie same.
 *
 * KIEDY UŻYWAMY:
 * Przy wywołaniach z wieloma parametrami opcjonalnymi, przy wartościach
 * logicznych, których znaczenie nie wynika z samej true/false, oraz
 * gdy pomijamy wcześniejsze wartości domyślne.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie używamy ich po to, by obejść nieczytelną funkcję o dziesięciu
 * parametrach – taką funkcję lepiej rozdzielić albo zastąpić obiektem.
 * Nie zmieniamy nazw parametrów publicznych lekko, „dla estetyki”.
 * Wewnątrz jednego projektu argumenty nazwane są wygodne; na granicy
 * biblioteki ich nazwy trzeba traktować jak API.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Tworzenie modeli, reguły walidacji i wywołania helperów z długą listą
 * opcji stają się czytelniejsze. Przy aktualizacji pakietu zmiana nazwy
 * parametru jest zmianą niekompatybilną dla kodu używającego named arguments,
 * nawet jeśli SemVer (Semantic Versioning – wersjonowanie semantyczne)
 * sugerowałoby tylko „porządek w kodzie”.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/functions.arguments.php#functions.named-arguments
 */

echo '=== TEMAT: named arguments ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badShip(string $city, bool $express, bool $gift, bool $insured): string
{
    return $city . ' express=' . (int) $express . ' gift=' . (int) $gift . ' insured=' . (int) $insured;
}

echo 'ANTYPRZYKŁAD pozycyjny: ' . badShip('Kraków', true, false, true) . PHP_EOL;
echo 'Przy trzech wartościach logicznych pozycja łatwo się myli, choć kod jest poprawny.' . PHP_EOL;

/*
 * Zmiana nazwy parametru $insured na $covered złamałaby wywołanie
 * insured: true, nie zmieniając ani jednego typu. To problem
 * kompatybilności API, a nie błąd składniowy tego pliku.
 */

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function ship(
    string $city,
    bool $express = false,
    bool $gift = false,
    bool $insured = false,
): string {
    return $city
        . ' express=' . (int) $express
        . ' gift=' . (int) $gift
        . ' insured=' . (int) $insured;
}

echo 'POPRAWNY PRZYKŁAD z pominięciem środkowych opcji: '
    . ship(city: 'Kraków', insured: true) . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD mieszany, pozycyjne przed nazwanymi: '
    . ship('Gdańsk', gift: true) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD pozycyjny: Kraków express=1 gift=0 insured=1
Przy trzech wartościach logicznych pozycja łatwo się myli, choć kod jest poprawny.
POPRAWNY PRZYKŁAD z pominięciem środkowych opcji: Kraków express=0 gift=0 insured=1
POPRAWNY PRZYKŁAD mieszany, pozycyjne przed nazwanymi: Gdańsk express=0 gift=1 insured=0
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Argumenty nazwane poprawiają czytelność i pozwalają pominąć opcje
 * ze wartością domyślną. Nazwa parametru jest częścią kontraktu.
 * Długa lista parametrów logicznych nadal jest zapachem projektu:
 * czasem lepszy jest jeden obiekt opcji.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/functions.arguments.php#functions.named-arguments
 */
