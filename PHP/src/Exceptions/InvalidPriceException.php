<?php

declare(strict_types=1);

namespace App\Exceptions;

use InvalidArgumentException;

/**
 * Kwota lub waluta nie spełnia reguł obiektu wartości Money.
 *
 * Klasa dziedziczy po InvalidArgumentException, ponieważ jest to błąd
 * danych wejściowych, a nie awaria zewnętrznej usługi. Kod wywołujący
 * może złapać konkretny wyjątek albo szerszy InvalidArgumentException.
 */
final class InvalidPriceException extends InvalidArgumentException
{
}
