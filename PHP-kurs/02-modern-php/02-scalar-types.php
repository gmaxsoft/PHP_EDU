<?php

declare(strict_types=1);

/**
 * TEMAT: Typy skalarne oraz array, object, callable i iterable
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Typ skalarny to pojedyncza wartość: string (napis), int (liczba
 * całkowita), float (liczba zmiennoprzecinkowa) albo bool
 * (wartość logiczna prawda/fałsz). Obok nich deklaracje typu obejmują
 * też array (tablicę), object (dowolny obiekt), callable (wartość,
 * którą da się wywołać) oraz iterable (wartość, po której da się
 * przejść pętlą foreach: tablica albo obiekt Traversable).
 *
 * JAK TO DZIAŁA:
 * Deklaracja typu jest kontraktem granicy funkcji, metody lub właściwości.
 * W pliku ze strict_types wartości skalarne nie są po cichu przerabiane,
 * z jednym wyjątkiem poszerzenia: int wolno przekazać tam, gdzie oczekiwany
 * jest float, bo każda liczba całkowita ma dokładny odpowiednik zmiennoprzecinkowy.
 * Odwrotna konwersja, z float na int, gubi część ułamkową i w trybie ścisłym
 * jest odrzucana.
 *
 * array nie rozróżnia listy i mapy. iterable nie określa typu elementów.
 * object nie określa klasy. callable nie określa sygnatury.
 * To świadomie szerokie typy: używamy ich, gdy szerokość jest uczciwa.
 *
 * KIEDY UŻYWAMY:
 * Gdy kontrakt da się nazwać jednym z tych typów i wywołujący
 * naprawdę może dostarczyć każdą wartość tego typu.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie opisujemy pieniędzy typem float. Nie opisujemy identyfikatora
 * biznesowego gołym stringiem, jeśli format ma reguły – wtedy bliższy
 * prawdy jest obiekt wartości. Nie używamy object, gdy chodzi o konkretną
 * klasę, ani callable, gdy da się podać interfejs z jedną metodą.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Sygnatury usług, akcji i modeli korzystają z tych deklaracji.
 * Kolekcje frameworka bywają iterable. Zamykanie logiki w callable
 * widać w kolejkach i wywołaniach zwrotnych, ale publiczne API
 * frameworka coraz częściej woli klasy i interfejsy.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php
 */

echo '=== TEMAT: typy skalarne i typy złożone ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/**
 * Cena w float wygląda niewinnie, ale ułamki dziesiętne nie mają
 * dokładnej reprezentacji binarnej. To błąd modelu danych, nie składni.
 */
function badPriceLabel(float $amount): string
{
    return 'Do zapłaty: ' . $amount;
}

$sum = 0.1 + 0.2;
echo 'ANTYPRZYKŁAD z float: ' . badPriceLabel($sum) . PHP_EOL;
echo 'Zapis domyślny zaokrągla wynik, ale 0.1 + 0.2 === 0.3? '
    . ($sum === 0.3 ? 'tak' : 'nie') . PHP_EOL;
echo 'Dokładniej: ' . sprintf('%.17f', $sum) . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function priceLabel(int $minorUnits, string $currency): string
{
    $major = intdiv($minorUnits, 100);
    $minor = $minorUnits % 100;

    return sprintf('Do zapłaty: %d,%02d %s', $major, $minor, $currency);
}

function isAvailable(bool $active, int $stock): bool
{
    return $active && $stock > 0;
}

function averageScore(float $score): float
{
    return $score;
}

/** @param array<string, int> $stockBySku */
function totalStock(array $stockBySku): int
{
    return array_sum($stockBySku);
}

/** @param iterable<int> $quantities */
function sumQuantities(iterable $quantities): int
{
    $sum = 0;
    foreach ($quantities as $quantity) {
        if (!is_int($quantity)) {
            throw new InvalidArgumentException('iterable nie pilnuje typu elementów – trzeba to zrobić samodzielnie.');
        }
        $sum += $quantity;
    }

    return $sum;
}

function describe(object $entity): string
{
    return $entity::class;
}

function apply(callable $operation, int $value): int
{
    $result = $operation($value);
    if (!is_int($result)) {
        throw new InvalidArgumentException('callable nie deklaruje typu wyniku.');
    }

    return $result;
}

echo 'POPRAWNY PRZYKŁAD ceny: ' . priceLabel(1299, 'PLN') . PHP_EOL;
echo 'Dostępność: ' . (isAvailable(true, 3) ? 'tak' : 'nie') . PHP_EOL;
echo 'int 10 przekazany do float jest dozwolony nawet w strict_types: ' . averageScore(10) . PHP_EOL;
echo 'Suma stanów: ' . totalStock(['KEY' => 2, 'PAD' => 5]) . PHP_EOL;
echo 'Suma iterable: ' . sumQuantities([1, 2, 3]) . PHP_EOL;
echo 'object oznacza dowolny obiekt, tutaj: ' . describe(new stdClass()) . PHP_EOL;
echo 'callable podwaja wartość: ' . apply(static fn (int $value): int => $value * 2, 21) . PHP_EOL;

try {
    averageScore(10.5);
    echo 'Część ułamkowa float jest legalna dla parametru float.' . PHP_EOL;
    isAvailable(1, 3);
} catch (TypeError) {
    echo 'Wartość 1 nie jest bool. W strict_types nie zastępuje true.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * Program wypisuje etykietę ceny zbudowaną z groszy, sumy tablicy
 * i iterable, nazwę klasy stdClass oraz wynik callable.
 * Przekazanie 1 do parametru bool kończy się złapanym TypeError.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Typ skalarny opisuje kształt wartości, nie jej sens biznesowy.
 * array, object, callable i iterable są celowo szerokie: im węższy
 * prawdziwy kontrakt, tym bardziej opłaca się konkretna klasa albo interfejs.
 * Pieniądze trzymamy w int jako najmniejsze jednostki waluty.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.php
 */
