<?php

declare(strict_types=1);

/**
 * TEMAT: Backed enums – enumy z wartością skalarną
 *
 * Minimalna wersja: PHP 8.1
 *
 * DEFINICJA:
 * Backed enum przypina do każdego przypadku wartość string albo int.
 * Wartość służy do zapisu i wymiany danych. Przypadek nadal jest obiektem,
 * nie gołym napisem. Jeden enum nie miesza typów wartości.
 *
 * JAK TO DZIAŁA:
 * from() zamienia wartość skalarną na przypadek albo zgłasza ValueError,
 * gdy wartości nie ma na liście. tryFrom() w tej samej sytuacji zwraca null.
 * Właściwość value oddaje wartość przypadku. Stałe klasowe i magic strings
 * potrafią przechować napis, ale nie dają from(), zamkniętej listy ani metody
 * na przypadku. Enum z wartością jest pomostem między kodem a bazą albo API.
 *
 * KIEDY UŻYWAMY:
 * Gdy stan procesu zapisujemy jako napis lub liczbę, a w kodzie chcemy
 * zamknięty zbiór. Status zamówienia i status płatności są typowe.
 * tryFrom() pasuje do danych z zewnątrz, które mogą być błędne.
 * from() pasuje do danych, które nasz własny zapis już wcześniej sprawdził.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie używamy backed enum, jeśli wartość skalarna nie jest potrzebna.
 * Nie serializujemy nazwy przypadku „Admin”, licząc na nią jak na kontrakt
 * danych, jeśli kontraktem jest value. Zmiana value jest zmianą danych
 * zapisanych u odbiorców.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Rzutowanie enum w modelu zapisuje value i przy odczycie woła from().
 * Dane z formularza bezpieczniej przepuścić przez tryFrom(), żeby nieznany
 * napis stał się błędem walidacji, a nie nieobsłużonym ValueError w środku akcji.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.enumerations.php
 */

echo '=== TEMAT: backed enums ===' . PHP_EOL;

enum OrderStatus: string
{
    case Draft = 'draft';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'szkic',
            self::Paid => 'opłacone',
            self::Cancelled => 'anulowane',
        };
    }
}

enum PaymentStatus: int
{
    case Pending = 0;
    case Authorized = 1;
    case Failed = 2;
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class StatusConstants
{
    public const string PAID = 'paid';
    public const string DONE = 'paid';
}

function badLabel(string $status): string
{
    if ($status === StatusConstants::PAID || $status === 'oplacone') {
        return 'opłacone';
    }

    return 'inne';
}

echo 'ANTYPRZYKŁAD stałych: ' . badLabel('paid') . PHP_EOL;
echo 'Dwie stałe mogą trzymać ten sam napis, a literówka „oplacone” żyje obok „paid”.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$paid = OrderStatus::from('paid');
echo 'from(\'paid\'): ' . $paid->label() . ' / value=' . $paid->value . PHP_EOL;
echo 'Płatność o wartości int: ' . PaymentStatus::Authorized->value . PHP_EOL;

$unknown = OrderStatus::tryFrom('archived');
echo 'tryFrom nieznanej wartości: ' . var_export($unknown, true) . PHP_EOL;

try {
    OrderStatus::from('archived');
} catch (ValueError) {
    echo 'from() dla nieznanej wartości zgłasza ValueError.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD stałych: opłacone
Dwie stałe mogą trzymać ten sam napis, a literówka „oplacone” żyje obok „paid”.
from('paid'): opłacone / value=paid
Płatność o wartości int: 1
tryFrom nieznanej wartości: NULL
from() dla nieznanej wartości zgłasza ValueError.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Backed enum wiąże przypadek z wartością string albo int. from() wymaga
 * wartości z listy, tryFrom() zwraca null. Stałe i magic strings nie zamykają
 * zbioru tak, jak zamyka go enum. W zapisie danych kontraktem jest value.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.enumerations.php
 */
