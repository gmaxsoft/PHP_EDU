<?php

declare(strict_types=1);

/**
 * TEMAT: Union Types – typy unijne
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * Typ unijny wymienia kilka dopuszczalnych typów argumentu, właściwości
 * albo wartości zwracanej. Zapis string|int oznacza: albo napis, albo
 * liczba całkowita, i nic poza tym.
 *
 * JAK TO DZIAŁA:
 * PHP sprawdza, czy wartość pasuje do któregoś ze składników unii.
 * Kolejność składników nie zmienia działania, ale wpływa na czytelność:
 * warto zaczynać od typu najczęstszego. Unia z false albo null opisuje
 * starsze API (Application Programming Interface – interfejs programistyczny),
 * które sygnalizowało brak wyniku wartością specjalną. W nowym kodzie
 * często czytelniejszy jest wyjątek albo osobny typ wyniku.
 *
 * KIEDY UŻYWAMY:
 * Gdy funkcja świadomie obsługuje więcej niż jeden typ i dla każdego
 * ma określoną regułę. Typowy przypadek to identyfikator, który przychodzi
 * raz jako int z bazy, a raz jako string z adresu URL
 * (Uniform Resource Locator – ujednolicony format adresu zasobu).
 *
 * KIEDY NIE UŻYWAMY:
 * Unia nie jest listą „na wszelki wypadek”. string|int|float|bool|array
 * prawie nic nie mówi wywołującemu i zwykle maskuje brak modelu.
 * Nie łączymy typów, których funkcja nie potrafi razem obsłużyć.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Identyfikatory tras, klucze modeli i niektóre pomocnicze metody
 * frameworka przyjmują string|int. Własne usługi powinny zawężać unię
 * do typów, które naprawdę obsługują.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.union
 */

echo '=== TEMAT: union types ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/**
 * Brak deklaracji wygląda elastycznie, ale funkcja przyjmuje też tablicę,
 * obiekt i zasób. Rzutowanie (string) wtedy daje mało przydatny napis
 * albo w ogóle nie jest bezpieczne. To błąd kontraktu, nie błąd składni.
 *
 * @param mixed $id
 */
function badNormalizeId($id): string
{
    return (string) $id;
}

echo 'ANTYPRZYKŁAD przyjmuje też bool: "' . badNormalizeId(true) . '"' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function normalizeId(string|int $id): string
{
    if (is_int($id)) {
        if ($id < 1) {
            throw new InvalidArgumentException('Numeryczny identyfikator musi być dodatni.');
        }

        return (string) $id;
    }

    $trimmed = trim($id);
    if ($trimmed === '') {
        throw new InvalidArgumentException('Tekstowy identyfikator nie może być pusty.');
    }

    return $trimmed;
}

echo 'POPRAWNY PRZYKŁAD int: ' . normalizeId(123) . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD string: ' . normalizeId(' ABC-123 ') . PHP_EOL;

try {
    normalizeId(0);
} catch (InvalidArgumentException $exception) {
    echo 'Unia nie zastępuje reguły dziedziny: ' . $exception->getMessage() . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD przyjmuje też bool: "1"
POPRAWNY PRZYKŁAD int: 123
POPRAWNY PRZYKŁAD string: ABC-123
Unia nie zastępuje reguły dziedziny: Numeryczny identyfikator musi być dodatni.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Typ unijny zacieśnia kontrakt do wymienionych typów i zmusza autora
 * funkcji, żeby dla każdego składnika napisał jawną ścieżkę.
 * Im krótsza unia, tym czytelniejszy kontrakt.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.union
 */
