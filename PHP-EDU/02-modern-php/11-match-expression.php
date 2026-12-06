<?php

declare(strict_types=1);

/**
 * TEMAT: match – wyrażenie dopasowania
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * match porównuje wartość ze gałęziami i zwraca wynik wybranej gałęzi.
 * Jest wyrażeniem, więc ma wartość. switch jest instrukcją: wykonuje
 * skutki i sam z siebie niczego nie zwraca.
 *
 * JAK TO DZIAŁA:
 * Porównanie w match jest ścisłe (identyczne z ===). Nie ma fall-through,
 * czyli przechodzenia do kolejnej gałęzi po dopasowaniu. Jedna gałąź
 * może wymienić kilka wartości po przecinku. Brak gałęzi i brak default
 * kończy się UnhandledMatchError. default obsługuje resztę wartości.
 *
 * switch nadal jest poprawnym narzędziem. Ma luźniejsze porównanie,
 * może grupować skutki przez świadome fall-through i nie musi zwracać
 * wartości. Nie przepisujemy każdego switch na match z przyzwyczajenia.
 *
 * KIEDY UŻYWAMY:
 * Gdy z wartości, zwłaszcza z enum, powstaje inna wartość: etykieta,
 * klasa strategii, kod stanu. Gdy chcemy, żeby pominięta gałąź była błędem,
 * a nie cichym brakiem działania.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy porównanie celowo ma być luźne, gdy gałąź ma wykonać kilka
 * instrukcji bez wspólnego wyniku albo gdy fall-through jest świadomym
 * grupowaniem poleceń. Długi match z rozbudowanymi skutkami ubocznymi
 * bywa mniej czytelny niż mapa strategii.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Etykiety statusów, mapowanie enum na klasy powiadomień i wybór
 * odpowiedzi na podstawie stanu modelu dobrze wyraża match.
 * W kodzie frameworka switch pozostaje tam, gdzie autorzy potrzebują
 * instrukcji, a nie wyrażenia.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/control-structures.match.php
 */

echo '=== TEMAT: match ===' . PHP_EOL;

enum ShippingMethod
{
    case Courier;
    case Pickup;
    case Letter;
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badLabel(int|string $code): string
{
    $label = 'nieznany';
    switch ($code) {
        case 1:
            $label = 'kurier';
            // Brak break. Fall-through jest tu przypadkowy, nie zamierzony.
        case '1':
            $label = 'odbiór';
            break;
        default:
            $label = 'nieznany';
    }

    return $label;
}

echo 'ANTYPRZYKŁAD switch z luźnym porównaniem i fall-through dla 1: ' . badLabel(1) . PHP_EOL;
echo 'Ten sam switch dla napisu "1": ' . badLabel('1') . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function shippingLabel(ShippingMethod $method): string
{
    return match ($method) {
        ShippingMethod::Courier, ShippingMethod::Letter => 'dostawa pod adres',
        ShippingMethod::Pickup => 'odbiór osobisty',
    };
}

function dayGroup(int $day): string
{
    return match ($day) {
        1, 2, 3, 4, 5 => 'dzień roboczy',
        6, 7 => 'weekend',
        default => 'poza zakresem',
    };
}

echo 'POPRAWNY PRZYKŁAD enum: ' . shippingLabel(ShippingMethod::Courier) . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD z default: ' . dayGroup(6) . PHP_EOL;

try {
    $loose = match (1) {
        '1' => 'napis',
    };
    echo $loose . PHP_EOL;
} catch (UnhandledMatchError) {
    echo 'match(1) nie dopasowuje napisu "1", bo porównanie jest ścisłe.' . PHP_EOL;
}

echo 'switch pozostaje dobry, gdy świadomie grupujemy polecenia bez wspólnego wyniku.' . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD switch z luźnym porównaniem i fall-through dla 1: odbiór
Ten sam switch dla napisu "1": odbiór
POPRAWNY PRZYKŁAD enum: dostawa pod adres
POPRAWNY PRZYKŁAD z default: weekend
match(1) nie dopasowuje napisu "1", bo porównanie jest ścisłe.
switch pozostaje dobry, gdy świadomie grupujemy polecenia bez wspólnego wyniku.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * match zwraca wartość, porównuje ściśle i nie przechodzi do kolejnej
 * gałęzi. Brak dopasowania jest błędem, chyba że jest default.
 * switch zostawiamy tam, gdzie jego luźniejsze porównanie albo
 * instrukcyjny charakter są właśnie tym, czego potrzebujemy.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/control-structures.match.php
 */
