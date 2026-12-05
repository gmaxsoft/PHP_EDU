<?php

declare(strict_types=1);

/**
 * TEMAT: Single Responsibility Principle – zasada pojedynczej odpowiedzialności
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Klasa powinna mieć jeden powód do zmiany. Odpowiedzialność oznacza tu
 * powód wynikający z roli w systemie, a nie „jedną metodę”. Zasada nie każe
 * rozdrabniać programu na klasy od każdej linijki.
 *
 * JAK TO DZIAŁA:
 * Gdy jedna klasa liczy wartość, pobiera płatność i składa tekst wiadomości,
 * zmiana szablonu wiadomości, zmiana operatora i zmiana cennika dotykają
 * tego samego pliku. Rozdzielenie sprawia, że powód zmiany zostaje w klasie,
 * która tę sprawę naprawdę zna.
 *
 * KIEDY UŻYWAMY:
 * Gdy w opisie klasy pojawia się „oraz” między różnymi rolami: liczy oraz
 * wysyła oraz zapisuje. Gdy test jednego zachowania wymaga atrapy dwóch
 * światów naraz tylko dlatego, że żyją w jednej klasie.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie wyciągamy każdej prywatnej metody do osobnej klasy. Spójny obiekt
 * zamówienia, który pilnuje własnych pozycji i statusu, ma jedną odpowiedzialność:
 * być zamówieniem. Rozdrobnienie utrudnia czytanie tak samo jak zlepienie ról.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontroler, który waliduje, liczy, woła operatora i składa odpowiedź,
 * zbiera kilka powodów zmiany. W aplikacji bywa czytelniej, gdy walidacja
 * zostaje przy żądaniu, a proces przy usłudze albo akcji. Laravel nie wymaga
 * osobnej warstwy usług w każdym projekcie: mała akcja w jednej klasie
 * nadal może mieć jeden powód do zmiany.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php
 */

echo '=== TEMAT: single responsibility ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class OrderKitchenSink
{
    public function place(int $amount, string $email): string
    {
        $total = $amount + 500;
        $payment = 'karta:' . $total;
        $message = 'Do ' . $email . ' wysłano ' . $payment;

        return $message;
    }
}

echo 'ANTYPRZYKŁAD jednej klasy: ' . (new OrderKitchenSink())->place(1000, 'anna@example.com') . PHP_EOL;
echo 'Cennik dostawy, płatność i tekst wiadomości zmienią się z różnych powodów.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class DeliveryFee
{
    public function amount(): int
    {
        return 500;
    }
}

final class CardCharge
{
    public function reference(int $total): string
    {
        return 'karta:' . $total;
    }
}

final class OrderMail
{
    public function body(string $email, string $reference): string
    {
        return 'Do ' . $email . ' wysłano ' . $reference;
    }
}

$fee = new DeliveryFee();
$total = 1000 + $fee->amount();
$reference = (new CardCharge())->reference($total);
echo 'POPRAWNY PRZYKŁAD: ' . (new OrderMail())->body('anna@example.com', $reference) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD jednej klasy: Do anna@example.com wysłano karta:1500
Cennik dostawy, płatność i tekst wiadomości zmienią się z różnych powodów.
POPRAWNY PRZYKŁAD: Do anna@example.com wysłano karta:1500
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Pojedyncza odpowiedzialność dotyczy powodu zmiany, nie liczby metod.
 * Role, które zmieniają się osobno, rozdzielamy. Spójną regułę jednego
 * pojęcia zostawiamy razem.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php
 */
