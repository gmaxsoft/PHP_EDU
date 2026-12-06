<?php

declare(strict_types=1);

/**
 * TEMAT: Kompozycja
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Kompozycja składa obiekt z innych obiektów. Relacja nazywa się HAS-A:
 * zamówienie ma cennik, a nie jest cennikiem. Części dostaje się zwykle
 * przez konstruktor i woła ich metody, zamiast dziedziczyć ich kod.
 *
 * JAK TO DZIAŁA:
 * Obiekt zewnętrzny decyduje, kiedy użyć części. Część można podmienić
 * inną implementacją tego samego interfejsu bez zmiany klasy gospodarza.
 * Gospodarz nie wchodzi w hierarchię części, więc nie dziedziczy też
 * jej przypadkowych metod.
 *
 * KIEDY UŻYWAMY:
 * Gdy zachowanie ma być wymienne albo obiekt pełni rolę, a nie jest
 * rodzajem innej klasy. To domyślny wybór, gdy wahanie brzmi
 * „czy na pewno zawsze jest rodzajem?”.
 *
 * KIEDY NIE UŻYWAMY:
 * Kompozycja nie wyklucza dziedziczenia. Gdy specjalizacja IS-A jest
 * prawdziwa i stabilna, extends bywa prostsze. Nie budujemy też obiektu
 * z dziesięciu części, jeśli jedna funkcja załatwia sprawę.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontroler ma usługę, usługa ma bramkę płatności i repozytorium.
 * To kompozycja, nawet gdy kontener tworzy te obiekty za nas.
 * Framework sam używa dziedziczenia w swoich klasach bazowych, ale kod
 * aplikacji częściej składa obiekty, niż buduje głębokie extends.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php
 */

echo '=== TEMAT: kompozycja ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

class PricedOrder
{
    public function price(): int
    {
        return 1000;
    }
}

class ExpressOrder extends PricedOrder
{
    public function price(): int
    {
        return parent::price() + 500;
    }
}

class InternationalExpressOrder extends ExpressOrder
{
    public function price(): int
    {
        return parent::price() + 800;
    }
}

echo 'ANTYPRZYKŁAD hierarchii: ' . (new InternationalExpressOrder())->price() . PHP_EOL;
echo 'Każda nowa kombinacja dostawy dokłada klasę. To dziedziczenie użyte zamiast składania reguł.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

interface DeliveryPolicy
{
    public function fee(): int;
}

final class CourierDelivery implements DeliveryPolicy
{
    public function fee(): int
    {
        return 500;
    }
}

final class InternationalCourier implements DeliveryPolicy
{
    public function fee(): int
    {
        return 1300;
    }
}

final class PricedBasket
{
    public function __construct(
        private int $goods,
        private DeliveryPolicy $delivery,
    ) {
    }

    public function total(): int
    {
        return $this->goods + $this->delivery->fee();
    }
}

echo 'POPRAWNY PRZYKŁAD, kurier: ' . (new PricedBasket(1000, new CourierDelivery()))->total() . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD, zagraniczny: ' . (new PricedBasket(1000, new InternationalCourier()))->total() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD hierarchii: 2300
Każda nowa kombinacja dostawy dokłada klasę. To dziedziczenie użyte zamiast składania reguł.
POPRAWNY PRZYKŁAD, kurier: 1500
POPRAWNY PRZYKŁAD, zagraniczny: 2300
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Kompozycja wyraża „ma”. Zamówienie ma politykę dostawy i można ją
 * wymienić bez nowej podklasy. Dziedziczenie zostawiamy prawdziwej
 * relacji „jest rodzajem”.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php
 */
