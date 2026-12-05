<?php

declare(strict_types=1);

/**
 * @executable false
 *
 * Minimalna wersja: PHP 8.3
 */

namespace Examples\Shop\Legacy;

/**
 * Starszy model produktu. Krótka nazwa koliduje z katalogiem tylko wtedy,
 * gdy obie klasy próbuje się zaimportować bez aliasu.
 */
final readonly class Product
{
    public function __construct(public string $code)
    {
    }
}
