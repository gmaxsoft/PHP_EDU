<?php

declare(strict_types=1);

namespace App\Models;

use App\ValueObjects\Money;
use InvalidArgumentException;

/**
 * Pozycja zamówienia.
 *
 * Przechowuje cenę jednostkową z chwili dodania. Późniejsza zmiana
 * cennika produktu nie przepisuje historii zamówienia.
 */
final readonly class OrderItem
{
    public function __construct(
        public string $productId,
        public string $productName,
        public int $quantity,
        public Money $unitPrice,
    ) {
        if ($this->productId === '' || $this->productName === '') {
            throw new InvalidArgumentException('Pozycja zamówienia wymaga identyfikatora i nazwy produktu.');
        }

        if ($this->quantity < 1) {
            throw new InvalidArgumentException('Ilość na pozycji zamówienia musi być większa od zera.');
        }
    }

    public function lineTotal(): Money
    {
        return $this->unitPrice->multiply($this->quantity);
    }
}
