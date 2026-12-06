<?php

declare(strict_types=1);

/**
 * TEMAT: Hermetyzacja – encapsulation
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Hermetyzacja polega na tym, że obiekt sam pilnuje swojego stanu.
 * Zewnętrzny kod prosi o zmianę przez metodę, a metoda zna reguły.
 * Ukrycie właściwości jest środkiem. Celem jest brak obiektu, który
 * wygląda poprawnie, a niesie niemożliwą kombinację danych.
 *
 * JAK TO DZIAŁA:
 * Właściwość private nie jest dostępna poza klasą. Metoda publiczna
 * sprawdza warunki i dopiero wtedy zmienia stan. Getter, jeśli jest
 * potrzebny, oddaje informacje potrzebne na zewnątrz, niekoniecznie
 * surowe pole jeden do jednego. Setter nie jest obowiązkiem: wiele
 * pól ustawia się raz, a później zmienia je tylko czynność biznesowa.
 *
 * KIEDY UŻYWAMY:
 * Gdy obiekt ma regułę, którą da się złamać złym przypisaniem: cena
 * poniżej zera, stan magazynowy ujemny, status przeskakujący o dwa kroki.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie dodajemy pary get/set do każdego pola „dla zasady”, jeśli para
 * i tak przyjmuje dowolną wartość. Taki setter jest publicznym polem
 * z dłuższą nazwą. Przy DTO bez reguł jawne pola readonly bywają uczciwsze.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Mutatory modeli i obiekty wartości bronią danych, zanim trafią do bazy.
 * Kontroler, który ustawia $product->price = $request->input('price')
 * bez reguły w obiekcie, przenosi hermetyzację do miejsca, które łatwo ominąć.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.visibility.php
 */

echo '=== TEMAT: hermetyzacja ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class OpenPriceTag
{
    public function __construct(public int $amount)
    {
    }
}

$tag = new OpenPriceTag(1999);
$tag->amount = -50;
echo 'ANTYPRZYKŁAD: cena wynosi ' . $tag->amount . '. Obiekt ma stan, którego cennik nie powinien znać.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class PriceTag
{
    private int $amount;

    public function __construct(int $amount)
    {
        $this->changeAmount($amount);
    }

    public function amount(): int
    {
        return $this->amount;
    }

    public function changeAmount(int $amount): void
    {
        if ($amount < 0) {
            throw new InvalidArgumentException('Cena nie może być ujemna.');
        }

        $this->amount = $amount;
    }
}

$protected = new PriceTag(1999);
$protected->changeAmount(2099);
echo 'POPRAWNY PRZYKŁAD: ' . $protected->amount() . PHP_EOL;

try {
    $protected->changeAmount(-1);
} catch (InvalidArgumentException $exception) {
    echo 'Reguła została przy obiekcie: ' . $exception->getMessage() . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: cena wynosi -50. Obiekt ma stan, którego cennik nie powinien znać.
POPRAWNY PRZYKŁAD: 2099
Reguła została przy obiekcie: Cena nie może być ujemna.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Hermetyzacja chroni regułę, nie sam fakt ukrycia pola. Metoda zmiany
 * stanu waliduje, getter oddaje potrzebny odczyt, a ślepy setter bez reguły
 * nie wnosi więcej niż właściwość publiczna.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.visibility.php
 */
