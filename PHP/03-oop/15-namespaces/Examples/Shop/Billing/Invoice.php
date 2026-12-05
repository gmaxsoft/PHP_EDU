<?php

declare(strict_types=1);

/**
 * @executable false
 *
 * Minimalna wersja: PHP 8.3
 */

namespace Examples\Shop\Billing;

use Examples\Shop\Catalog\Product;

/**
 * Faktura korzysta z produktu katalogowego przez import use.
 * Nie musi powtarzać pełnej nazwy przy każdym typie.
 */
final readonly class Invoice
{
    public function __construct(public Product $product, public int $amount)
    {
    }

    public function summary(): string
    {
        return $this->product->label() . ' = ' . $this->amount;
    }
}
