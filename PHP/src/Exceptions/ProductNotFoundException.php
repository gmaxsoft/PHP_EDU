<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Katalog nie zawiera produktu o podanym identyfikatorze.
 *
 * Brak rekordu podczas składania zamówienia jest błędem przebiegu,
 * bo proces nie może uczciwie policzyć ceny ani zdjąć stanu.
 * Przy wyszukiwaniu opcjonalnym lepszy bywa zwrot null niż wyjątek.
 */
final class ProductNotFoundException extends RuntimeException
{
    public function __construct(public readonly string $productId)
    {
        parent::__construct('Nie znaleziono produktu o identyfikatorze "' . $productId . '".');
    }
}
