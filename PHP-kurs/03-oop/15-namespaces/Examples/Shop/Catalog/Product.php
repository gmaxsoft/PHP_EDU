<?php

declare(strict_types=1);

/**
 * @executable false
 *
 * Minimalna wersja: PHP 8.3
 */

namespace Examples\Shop\Catalog;

/**
 * Produkt z katalogu. Ta sama krótka nazwa Product występuje też
 * w przestrzeni Examples\Shop\Legacy. Przestrzeń nazw rozdziela te klasy.
 */
final readonly class Product
{
    public function __construct(
        public string $sku,
        public string $name,
    ) {
    }

    public function label(): string
    {
        return $this->sku . ' ' . $this->name;
    }
}
