<?php

declare(strict_types=1);

/**
 * TEMAT: Traity – cechy
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Trait (cecha) jest mechanizmem wklejenia metod do klasy. Nie jest typem:
 * nie można po nim typować parametru tak jak po interfejsie i nie tworzy
 * się z niego obiektu. Służy do ponownego użycia kodu, gdy dziedziczenie
 * byłoby kłamstwem, a kompozycja wydaje się zbyt ciężka.
 *
 * JAK TO DZIAŁA:
 * class Order { use Timestamps; } wstawia metody cechy do klasy. Jeśli dwie
 * cechy mają metodę o tej samej nazwie, trzeba konflikt rozstrzygnąć:
 * insteadof wybiera jedną, as nadaje drugiej alias. Brak rozstrzygnięcia
 * jest błędem. Klasa używająca cechy może nadpisać wklejoną metodę.
 *
 * KIEDY UŻYWAMY:
 * Przy wąskim, technicznym fragmencie powtarzanym w kilku klasach, które
 * nie tworzą rodziny: znacznik czasu utworzenia, prosta normalizacja napisu.
 * Cecha powinna być mała i nie sięgać po stan, którego klasa może nie mieć.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy cecha staje się ukrytą klasą bazową z dużą liczbą właściwości i zależności.
 * Takiego kodu nie widać w sygnaturze konstruktora, więc trudno go testować
 * i podmieniać. Gdy potrzebny jest typ wymienny, właściwy jest interfejs
 * i kompozycja. Nadmiar cech robi z klasy miejsce, do którego „doklejono” zachowanie.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Modele frameworka używają cech do zdolności takich jak miękkie usuwanie.
 * We własnym kodzie domenowym cecha jest wyjątkiem, nie domyślnym sposobem
 * dzielenia reguł zamówienia. Regułę biznesową łatwiej podstawić, gdy jest obiektem.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.traits.php
 */

echo '=== TEMAT: traity ===' . PHP_EOL;

trait CreatedAt
{
    public function createdLabel(): string
    {
        return 'utworzono';
    }
}

trait UpdatedAt
{
    public function createdLabel(): string
    {
        return 'z cechy UpdatedAt';
    }

    public function updatedLabel(): string
    {
        return 'zaktualizowano';
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

echo 'ANTYPRZYKŁAD: dwie cechy z metodą createdLabel() bez insteadof nie utworzą klasy.' . PHP_EOL;
echo 'To błąd składniowy programu, dlatego konflikt pokazujemy dopiero po rozstrzygnięciu.' . PHP_EOL;
echo 'Drugim problemem jest cecha, która dokleja regułę biznesową niewidoczną w konstruktorze.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class TimestampedNote
{
    use CreatedAt, UpdatedAt {
        UpdatedAt::createdLabel insteadof CreatedAt;
        CreatedAt::createdLabel as createdFromCreatedAt;
    }
}

$note = new TimestampedNote();
echo 'Wybrana metoda: ' . $note->createdLabel() . PHP_EOL;
echo 'Alias drugiej metody: ' . $note->createdFromCreatedAt() . PHP_EOL;
echo 'Metoda bez konfliktu: ' . $note->updatedLabel() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: dwie cechy z metodą createdLabel() bez insteadof nie utworzą klasy.
To błąd składniowy programu, dlatego konflikt pokazujemy dopiero po rozstrzygnięciu.
Drugim problemem jest cecha, która dokleja regułę biznesową niewidoczną w konstruktorze.
Wybrana metoda: z cechy UpdatedAt
Alias drugiej metody: utworzono
Metoda bez konfliktu: zaktualizowano
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Trait wkleja kod i nie jest typem. Konflikt metod rozstrzyga insteadof oraz as.
 * Mała cecha techniczna bywa pomocna. Reguła, którą chcemy podmieniać i widzieć
 * w zależnościach, powinna być obiektem, nie doklejoną cechą.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.traits.php
 */
