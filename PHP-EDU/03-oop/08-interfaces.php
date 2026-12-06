<?php

declare(strict_types=1);

/**
 * TEMAT: Interfejsy
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Interfejs jest kontraktem programistycznym: listą metod, które klasa
 * zobowiązuje się mieć. Nie trzyma stanu i nie zawiera gotowej realizacji
 * (pomijając drobne wyjątki języka, których tu nie używamy jako modelu).
 * Klasa deklaruje implements i musi dostarczyć wszystkie metody.
 * Jedna klasa może implementować wiele interfejsów.
 *
 * JAK TO DZIAŁA:
 * Typem parametru staje się interfejs, nie konkretna klasa. Dzięki temu
 * Stripe i PayPal są wymienne tam, gdzie liczy się tylko „pobierz płatność”.
 * Interfejs nie tworzy obiektu. Nie zastępuje też sprawdzenia, czy płatność
 * naprawdę przeszła u operatora – w tym pliku obie bramki są symulacją,
 * bez połączenia sieciowego.
 *
 * KIEDY UŻYWAMY:
 * Gdy istnieje więcej niż jedna realizacja albo gdy chcemy móc ją podstawić
 * w teście. Gdy kontrakt jest mały i mówi o zdolności, a nie o wspólnym kodzie.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie tworzymy interfejsu, który powtarza jedną klasę jeden do jednego
 * i nigdy nie będzie miał drugiej realizacji ani atrapy w teście.
 * Nie wkładamy do jednego interfejsu metod, których część klas nie potrafi
 * uczciwie wykonać.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontrakty frameworka, na przykład dla kolejki, poczty czy systemu plików,
 * są interfejsami. Kontener wiąże interfejs z klasą wybraną w konfiguracji.
 * Własna bramka płatności w aplikacji powinna zależeć od takiego kontraktu,
 * a nie od konkretnego dostawcy.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */

echo '=== TEMAT: interfejsy ===' . PHP_EOL;

interface PaymentGatewayInterface
{
    public function charge(int $amount): string;
}

interface Refundable
{
    public function refund(string $reference): string;
}

final class StripePaymentGateway implements PaymentGatewayInterface, Refundable
{
    public function charge(int $amount): string
    {
        return 'stripe:' . $amount;
    }

    public function refund(string $reference): string
    {
        return 'stripe-refund:' . $reference;
    }
}

final class PayPalPaymentGateway implements PaymentGatewayInterface
{
    public function charge(int $amount): string
    {
        return 'paypal:' . $amount;
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badCharge(StripePaymentGateway $gateway, int $amount): string
{
    return $gateway->charge($amount);
}

echo 'ANTYPRZYKŁAD przyjmuje wyłącznie jedną klasę: ' . badCharge(new StripePaymentGateway(), 2500) . PHP_EOL;
echo 'Podmiana na PayPal wymaga zmiany sygnatury, mimo że obie klasy potrafią pobrać płatność.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function charge(PaymentGatewayInterface $gateway, int $amount): string
{
    return $gateway->charge($amount);
}

echo 'POPRAWNY PRZYKŁAD Stripe: ' . charge(new StripePaymentGateway(), 2500) . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD PayPal: ' . charge(new PayPalPaymentGateway(), 2500) . PHP_EOL;
echo 'Zwrot jest osobnym kontraktem: ' . (new StripePaymentGateway())->refund('stripe:2500') . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD przyjmuje wyłącznie jedną klasę: stripe:2500
Podmiana na PayPal wymaga zmiany sygnatury, mimo że obie klasy potrafią pobrać płatność.
POPRAWNY PRZYKŁAD Stripe: stripe:2500
POPRAWNY PRZYKŁAD PayPal: paypal:2500
Zwrot jest osobnym kontraktem: stripe-refund:stripe:2500
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Interfejs nazywa kontrakt bez podawania realizacji. Klasa może spełniać
 * kilka interfejsów. Kod procesu zależy od kontraktu, więc nowa bramka
 * nie wymaga przepisywania wywołania. Te klasy niczego nie pobierają
 * z prawdziwego operatora płatności.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */
