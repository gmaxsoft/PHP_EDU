<?php

declare(strict_types=1);

namespace App\ValueObjects;

use InvalidArgumentException;

/**
 * Stock Keeping Unit – identyfikator magazynowy produktu.
 *
 * Zwykły string przyjąłby spacje, polskie znaki albo pusty tekst.
 * Obiekt wartości zamyka regułę formatu w jednym miejscu.
 */
final readonly class ProductSku
{
    public function __construct(public string $value)
    {
        if (preg_match('/^[A-Z0-9]+(?:-[A-Z0-9]+)*$/', $value) !== 1) {
            throw new InvalidArgumentException(
                'SKU może zawierać wielkie litery, cyfry i łączniki, bez spacji i znaków narodowych.'
            );
        }

        $length = strlen($value);
        if ($length < 3 || $length > 20) {
            throw new InvalidArgumentException('SKU musi mieć od 3 do 20 znaków.');
        }
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
