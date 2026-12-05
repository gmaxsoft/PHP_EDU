<?php

declare(strict_types=1);

/**
 * TEMAT: Własne klasy wyjątków
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Własny wyjątek nazywa sytuację z dziedziny i może nieść dane, których
 * nie ma w samym tekście: identyfikator produktu, żądaną ilość, dostępny stan.
 * Dziedziczy po najbliższym wyjątku biblioteki standardowej, żeby dało się
 * go złapać i wąsko, i szeroko.
 *
 * JAK TO DZIAŁA:
 * ProductNotFoundException i InsufficientStockException oraz
 * PaymentFailedException w tym przykładzie są wyjątkami przebiegu
 * (RuntimeException): świat w trakcie działania nie pozwolił dokończyć
 * operacji. InvalidPriceException jest błędem argumentu. Osobne klasy
 * pozwalają złapać brak stanu, nie połykając przy okazji błędu programisty.
 * Te same nazwy wracają w katalogu src projektu praktycznego, w przestrzeni App\Exceptions.
 *
 * KIEDY UŻYWAMY:
 * Gdy wywołujący ma reagować inaczej na różne porażki albo gdy do reakcji
 * potrzebuje danych, nie tylko zdania. Gdy jedna wiadomość tekstowa
 * byłaby analizowana przez strpos(), czyli przez szukanie słów w komunikacie.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie tworzymy nowej klasy dla każdego zdania, jeśli reakcja i tak jest jedna
 * i wystarczy InvalidArgumentException. Nie używamy własnego wyjątku do
 * wychodzenia z pętli. Nie łapiemy go pustym catch.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Własne wyjątki aplikacji mapuje się na kody HTTP i komunikaty w handlerze.
 * Kontroler może złapać InsufficientStockException i wrócić do formularza,
 * a PaymentFailedException pokazać inną ścieżkę. Jeden worek Exception
 * zabrałby tę możliwość.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.exceptions.php
 */

echo '=== TEMAT: własne wyjątki ===' . PHP_EOL;

final class InvalidPriceException extends InvalidArgumentException
{
}

final class ProductNotFoundException extends RuntimeException
{
    public function __construct(public readonly string $productId)
    {
        parent::__construct('Nie znaleziono produktu ' . $productId . '.');
    }
}

final class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly int $available,
        public readonly int $requested,
    ) {
        parent::__construct('Brak stanu magazynowego.');
    }
}

final class PaymentFailedException extends RuntimeException
{
}

function assertPrice(int $amount): void
{
    if ($amount < 0) {
        throw new InvalidPriceException('Cena nie może być ujemna.');
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

try {
    throw new InsufficientStockException(1, 5);
} catch (InsufficientStockException) {
}

echo 'ANTYPRZYKŁAD: pusty catch połknął brak stanu. Wywołujący myśli, że się udało.' . PHP_EOL;

function badEndOfLoop(): void
{
    foreach ([1, 2, 3] as $number) {
        if ($number === 2) {
            throw new RuntimeException('koniec');
        }
    }
}

try {
    badEndOfLoop();
} catch (RuntimeException) {
    echo 'ANTYPRZYKŁAD: wyjątek zakończył zwykłe szukanie. Do przerwania pętli wystarcza break.' . PHP_EOL;
}

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

try {
    assertPrice(1200);
    echo 'Cena 1200 przyjęta.' . PHP_EOL;
    throw new ProductNotFoundException('prod-9');
} catch (ProductNotFoundException $exception) {
    echo 'Reakcja na brak produktu ' . $exception->productId . '.' . PHP_EOL;
} catch (InvalidPriceException $exception) {
    echo $exception->getMessage() . PHP_EOL;
}

try {
    throw new PaymentFailedException('Operator odrzucił kartę.');
} catch (PaymentFailedException) {
    echo 'Reakcja na płatność jest inna niż reakcja na brak produktu.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: pusty catch połknął brak stanu. Wywołujący myśli, że się udało.
ANTYPRZYKŁAD: wyjątek zakończył zwykłe szukanie. Do przerwania pętli wystarcza break.
Cena 1200 przyjęta.
Reakcja na brak produktu prod-9.
Reakcja na płatność jest inna niż reakcja na brak produktu.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Własny wyjątek nazywa sytuację i może nieść dane. Dziedziczy po najbliższym
 * typie standardowym. Pusty catch, sterowanie pętlą przez throw i jedna wartość
 * false dla wielu powodów porażki ukrywają to, co wywołujący powinien rozróżnić.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.exceptions.php
 */
