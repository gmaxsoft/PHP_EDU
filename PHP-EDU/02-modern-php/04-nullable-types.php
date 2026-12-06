<?php

declare(strict_types=1);

/**
 * TEMAT: Nullable types – typy dopuszczające null
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * Typ dopuszczający null mówi, że brak wartości jest legalnym wynikiem
 * albo legalnym argumentem. Zapis ?string jest tym samym kontraktem
 * co string|null. null oznacza „nie ma wartości”, a nie pusty napis,
 * zero ani false.
 *
 * JAK TO DZIAŁA:
 * PHP odrzuci wartość innego typu, ale przepuści null tam, gdzie typ
 * go dopuszcza. Wywołujący musi obsłużyć obie gałęzie. Jeśli zapomni,
 * błąd wróci później, zwykle przy wywołaniu metody na null
 * (komunikat o wywołaniu na null). Dlatego typ dopuszczający null
 * jest uczciwy tylko wtedy, gdy brak wartości naprawdę coś znaczy.
 *
 * KIEDY UŻYWAMY:
 * Gdy brak jest osobną, oczekiwaną odpowiedzią: opcjonalny drugi adres,
 * produkt, którego nie znaleziono przy wyszukiwaniu, pole formularza,
 * którego użytkownik nie wypełnił.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie zwracamy null z operacji, która musi się udać albo zgłosić błąd.
 * Nie używamy null jako skrótu dla kilku różnych przyczyn braku
 * („nie znaleziono”, „brak uprawnień”, „usługa niedostępna”) – te przyczyny
 * wymagają różnych reakcji, a jeden null je zlewa.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Relacje modeli i metody find() zwracają null, gdy rekordu nie ma.
 * findOrFail() zgłasza wyjątek, gdy brak rekordu jest błędem przebiegu.
 * Oba wzorce są poprawne, ale znaczą co innego. Operator ?-> bywa
 * używany przy odczycie relacji, która może nie istnieć.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.nullable
 */

echo '=== TEMAT: nullable types ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/**
 * Zwrócenie null po nieudanej płatności wygląda wygodnie, ale gubi powód.
 * Wywołujący nie wie, czy brakło środków, czy padło połączenie.
 * To błąd projektowy, a nie błąd składniowy.
 */
function badCharge(int $amount): ?string
{
    if ($amount <= 0) {
        return null;
    }

    return 'AUTH-1';
}

echo 'ANTYPRZYKŁAD dla kwoty 0 zwraca: ' . var_export(badCharge(0), true) . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

/**
 * null jest tu uzasadniony: pole mieszkania bywa puste i to nie jest błąd.
 */
function formatAddress(string $street, ?string $apartment): string
{
    if ($apartment === null || $apartment === '') {
        return $street;
    }

    return $street . '/' . $apartment;
}

function findSku(string $query): ?string
{
    $catalog = ['KEY-MECH01' => 'Klawiatura'];

    return $catalog[$query] ?? null;
}

echo 'Adres bez mieszkania: ' . formatAddress('Długa 1', null) . PHP_EOL;
echo 'Adres z mieszkaniem: ' . formatAddress('Długa 1', '4') . PHP_EOL;
echo 'Znaleziony opis: ' . (findSku('KEY-MECH01') ?? 'brak') . PHP_EOL;
echo 'Brak w katalogu, wyrażony null i zamieniony przy prezentacji: ' . (findSku('BRAK') ?? 'brak') . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD dla kwoty 0 zwraca: NULL
Adres bez mieszkania: Długa 1
Adres z mieszkaniem: Długa 1/4
Znaleziony opis: Klawiatura
Brak w katalogu, wyrażony null i zamieniony przy prezentacji: brak
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * ?Typ i Typ|null są tym samym kontraktem. null oznacza brak wartości,
 * więc stosujemy go tylko wtedy, gdy wywołujący ma jedną, jasną reakcję
 * na ten brak. Kilka przyczyn niepowodzenia lepiej rozdzielić wyjątkami
 * albo wynikiem opisującym powód.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.nullable.php
 */
