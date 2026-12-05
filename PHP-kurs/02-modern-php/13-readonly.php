<?php

declare(strict_types=1);

/**
 * TEMAT: readonly – właściwości i klasy tylko do odczytu
 *
 * Minimalna wersja: PHP 8.2
 *
 * DEFINICJA:
 * Właściwość readonly można przypisać tylko raz, w miejscu deklaracji
 * albo w konstruktorze. Klasa readonly sprawia, że każda jej właściwość
 * jest readonly. Po zbudowaniu obiektu jego stan się nie zmienia.
 *
 * JAK TO DZIAŁA:
 * Druga próba zapisu kończy się Error. Odczyt jest dozwolony zgodnie
 * z widocznością. Readonly nie robi głębokiej kopii: jeśli właściwość
 * trzyma zwykły, mutowalny obiekt, ten obiekt nadal można zmienić
 * jego własnymi metodami. Niemutowalność jest więc uczciwa dopiero
 * wtedy, gdy cały graf stanu jest tylko do odczytu albo gdy mutacje
 * wewnętrznych obiektów są niedostępne.
 *
 * KIEDY UŻYWAMY:
 * W obiektach wartości, DTO i wiadomościach, które po utworzeniu
 * nie powinny zmieniać znaczenia. W zależnościach usługi, które
 * nie są podmieniane w czasie życia obiektu.
 *
 * KIEDY NIE UŻYWAMY:
 * W encjach o zmieniającym się stanie, na przykład zamówieniu,
 * które przechodzi między statusami. Nie oznaczamy klasy readonly
 * tylko dlatego, że „tak teraz się pisze”, jeśli obiekt ma się zmieniać.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Obiekty wartości, dane polecenia (command) i część DTO w aplikacji
 * Laravel dobrze znoszą readonly. Modele Eloquent są celowo mutowalne:
 * zmieniają atrybuty i śledzą, co zapisać. Nie robimy z nich klas readonly.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.properties.php#language.oop5.properties.readonly-properties
 */

echo '=== TEMAT: readonly ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class MutableMoney
{
    public function __construct(
        public int $amount,
        public string $currency,
    ) {
    }
}

$shared = new MutableMoney(1000, 'PLN');
$shared->amount = -5;
echo 'ANTYPRZYKŁAD: publiczna kwota została zmieniona na ' . $shared->amount . '.' . PHP_EOL;
echo 'Każdy, kto ma referencję, może zepsuć znaczenie obiektu. To błąd ochrony stanu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final readonly class ImmutableMoney
{
    public function __construct(
        public int $amount,
        public string $currency,
    ) {
        if ($this->amount < 0) {
            throw new InvalidArgumentException('Kwota nie może być ujemna.');
        }
    }

    public function withAmount(int $amount): self
    {
        return new self($amount, $this->currency);
    }
}

$price = new ImmutableMoney(1000, 'PLN');
$updated = $price->withAmount(1200);
echo 'POPRAWNY PRZYKŁAD: pierwotna kwota ' . $price->amount . ', nowa kwota ' . $updated->amount . PHP_EOL;

try {
    $price->amount = 1;
} catch (Error $exception) {
    echo 'Drugi zapis właściwości readonly został odrzucony.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: publiczna kwota została zmieniona na -5.
Każdy, kto ma referencję, może zepsuć znaczenie obiektu. To błąd ochrony stanu.
POPRAWNY PRZYKŁAD: pierwotna kwota 1000, nowa kwota 1200
Drugi zapis właściwości readonly został odrzucony.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * readonly broni właściwości przed drugim zapisem. Nowej wersji danych
 * nie uzyskuje się przypisaniem, tylko nowym obiektem. Encje ze zmieniającym
 * się cyklem życia zostają mutowalne, a reguły zmian zamyka się w metodach.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.properties.php#language.oop5.properties.readonly-properties
 */
