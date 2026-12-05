<?php

declare(strict_types=1);

/**
 * TEMAT: void – funkcja, która nie zwraca wartości
 *
 * Minimalna wersja: PHP 7.1
 *
 * DEFINICJA:
 * void oznacza, że funkcja wykonuje skutek uboczny albo zmienia obiekt
 * i nie oddaje wartości wywołującemu. Po jej wywołaniu sterowanie wraca
 * normalnie. To nie jest never i nie jest null.
 *
 * JAK TO DZIAŁA:
 * Dozwolone jest samo return; albo zejście na koniec funkcji.
 * Zwrócenie wartości łamie kontrakt. Wywołujący nie powinien używać
 * wyniku takiej funkcji w wyrażeniu. Próba zapisania go do zmiennej
 * technicznie da null, ale opiera się na szczególe implementacji,
 * a nie na kontrakcie – dlatego tak nie piszemy.
 *
 * KIEDY UŻYWAMY:
 * Przy poleceniach: zapisz, wyślij, zwiększ stan, wypisz diagnostykę.
 * Nazwa metody wtedy zwykle opisuje czynność, a nie rzecz zwracaną.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy wywołujący potrzebuje wyniku, identyfikatora albo informacji,
 * czy operacja coś zmieniła. Wtedy zwracamy konkretny typ. Nie używamy
 * void tam, gdzie funkcja zawsze rzuca wyjątek – tam bliższy prawdy
 * jest never. Nie zwracamy null „bo void”.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Metody zapisujące model, wysyłające powiadomienie albo logujące
 * zdarzenie często są void. Akcje zwracające model albo odpowiedź HTTP
 * mają konkretny typ zwracany, bo wywołujący z tego wyniku korzysta.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.void.php
 */

echo '=== TEMAT: void ===' . PHP_EOL;

final class Stock
{
    public function __construct(private int $quantity)
    {
    }

    public function quantity(): int
    {
        return $this->quantity;
    }

    public function decrease(int $by): void
    {
        if ($by < 1 || $by > $this->quantity) {
            throw new InvalidArgumentException('Nie można zdjąć takiej ilości.');
        }

        $this->quantity -= $by;
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/*
 * Taki zapis jest błędem kontraktu void i zostaje odrzucony przez PHP:
 *
 * function badDecrease(): void
 * {
 *     return 1;
 * }
 *
 * Zwrócenie null też nie jest sposobem na „pusty wynik”.
 * Jeśli brak wartości jest informacją, typem zwracanym jest ?T, nie void.
 * Pusty catch, który połyka wyjątek z metody void, jest osobnym problemem:
 * void nie znaczy „ignoruj niepowodzenie”.
 */

echo 'ANTYPRZYKŁAD zwracający wartość z funkcji void jest błędem wykrywanym przez interpreter.' . PHP_EOL;
echo 'Pokazujemy go w komentarzu, żeby ten plik mógł dojść do poprawnego przykładu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$stock = new Stock(5);
$stock->decrease(2);
echo 'POPRAWNY PRZYKŁAD: po decrease(), która nic nie zwraca, stan odczytujemy metodą: '
    . $stock->quantity() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD zwracający wartość z funkcji void jest błędem wykrywanym przez interpreter.
Pokazujemy go w komentarzu, żeby ten plik mógł dojść do poprawnego przykładu.
POPRAWNY PRZYKŁAD: po decrease(), która nic nie zwraca, stan odczytujemy metodą: 3
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * void wraca bez wartości. never nie wraca. null jest wartością oznaczającą
 * brak. mixed wraca z wartością dowolnego typu. Metoda void zmienia stan
 * albo wykonuje skutek, a odczyt tego stanu jest osobną metodą.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.void.php
 */
