<?php

declare(strict_types=1);

namespace App\Models;

use App\Exceptions\InsufficientStockException;
use App\ValueObjects\Money;
use App\ValueObjects\ProductSku;
use InvalidArgumentException;

/**
 * Produkt w katalogu.
 *
 * Stan magazynowy i cena nie są publiczne. Zmiana stanu przechodzi
 * przez metody, które pilnują reguł: ilość dodatnia i brak zejścia
 * poniżej zera. To jest hermetyzacja, a nie samo ukrycie pól.
 */
final class Product
{
    private int $stock;

    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ProductSku $sku,
        int $stock,
        private readonly Money $price,
    ) {
        if ($this->id === '' || $this->name === '') {
            throw new InvalidArgumentException('Identyfikator i nazwa produktu nie mogą być puste.');
        }

        if ($stock < 0) {
            throw new InvalidArgumentException('Stan początkowy nie może być ujemny.');
        }

        $this->stock = $stock;
    }

    public function price(): Money
    {
        return $this->price;
    }

    public function stock(): int
    {
        return $this->stock;
    }

    public function hasStock(int $quantity): bool
    {
        return $quantity > 0 && $quantity <= $this->stock;
    }

    public function decreaseStock(int $quantity): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Zdejmowana ilość musi być większa od zera.');
        }

        if ($quantity > $this->stock) {
            throw new InsufficientStockException($this->name, $this->stock, $quantity);
        }

        $this->stock -= $quantity;
    }
}
