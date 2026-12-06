<?php

declare(strict_types=1);

/**
 * TEMAT: Constructor Property Promotion – promocja właściwości w konstruktorze
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * Promocja właściwości pozwala zadeklarować właściwość w sygnaturze
 * konstruktora. Zapis private int $stock w konstruktorze jest jednocześnie
 * parametrem i deklaracją właściwości, którą PHP przypisze na początku
 * konstruktora. DTO (Data Transfer Object – obiekt transferu danych)
 * i usługi z zależnościami w konstruktorze stają się przez to krótsze,
 * bez zmiany znaczenia kodu.
 *
 * JAK TO DZIAŁA:
 * Promowana właściwość może mieć widoczność, typ i wartość domyślną.
 * Może być readonly. Ciało konstruktora nadal służy walidacji i obliczeniom,
 * ale wykona się po przypisaniu promowanych właściwości. Nie promujemy
 * parametru, który nie jest stanem obiektu, oraz parametru, który przed
 * zapisem trzeba przekształcić – wtedy zwykła właściwość i ręczne
 * przypisanie są czytelniejsze.
 *
 * KIEDY UŻYWAMY:
 * Gdy parametr konstruktora jest w całości stanem obiektu: zależność
 * usługi, pole DTO, identyfikator. To domyślny zapis w nowym kodzie PHP 8.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy wartość wymaga normalizacji przed zapisem, gdy jedna właściwość
 * powstaje z kilku parametrów albo gdy konstruktor tylko przekazuje
 * argument głębiej i sam go nie trzyma.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontrolery, akcje i usługi frameworka dostają zależności przez
 * konstruktor. Promocja właściwości jest typowym zapisem Constructor
 * Injection, czyli wstrzykiwania zależności przez konstruktor.
 * Obiekty formularzy i DTO odpowiedzi też z niego korzystają.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.decon.php#language.oop5.decon.constructor.promotion
 */

echo '=== TEMAT: constructor property promotion ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/**
 * Kod jest poprawny i wciąż spotykany. Powtarza nazwę $stock trzy razy
 * oraz osobno deklaruje właściwość. Przy pięciu zależnościach usługi
 * ten szum utrudnia odczytanie, co obiekt naprawdę robi.
 * To problem czytelności, nie błąd techniczny.
 */
final class TraditionalStock
{
    private int $stock;

    public function __construct(int $stock)
    {
        if ($stock < 0) {
            throw new InvalidArgumentException('Stan nie może być ujemny.');
        }

        $this->stock = $stock;
    }

    public function stock(): int
    {
        return $this->stock;
    }
}

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final readonly class PriceDto
{
    public function __construct(
        public int $amount,
        public string $currency,
    ) {
        if ($this->amount < 0) {
            throw new InvalidArgumentException('Kwota DTO nie może być ujemna.');
        }
    }
}

interface ClockInterface
{
    public function today(): string;
}

final class SystemClock implements ClockInterface
{
    public function today(): string
    {
        return '2026-12-05';
    }
}

final readonly class ReportService
{
    public function __construct(
        private ClockInterface $clock,
    ) {
    }

    public function heading(): string
    {
        return 'Raport z dnia ' . $this->clock->today();
    }
}

$dto = new PriceDto(amount: 2599, currency: 'PLN');
$service = new ReportService(new SystemClock());

echo 'Tradycyjna klasa nadal działa, stan: ' . (new TraditionalStock(4))->stock() . PHP_EOL;
echo 'DTO: ' . $dto->amount . ' ' . $dto->currency . PHP_EOL;
echo 'Usługa: ' . $service->heading() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
Tradycyjna klasa nadal działa, stan: 4
DTO: 2599 PLN
Usługa: Raport z dnia 2026-12-05
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Promocja właściwości usuwa powtórzenie deklaracji i przypisania.
 * Walidacja zostaje w ciele konstruktora. Parametr, który nie jest
 * stanem obiektu, pozostaje zwykłym parametrem.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.decon.php#language.oop5.decon.constructor.promotion
 */
