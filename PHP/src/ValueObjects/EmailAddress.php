<?php

declare(strict_types=1);

namespace App\ValueObjects;

use InvalidArgumentException;

/**
 * Adres e-mail jako obiekt wartości.
 *
 * Walidacja odbywa się w konstruktorze, więc dalszy kod może ufać,
 * że właściwość value przeszła filtr. filter_var() nie zastępuje
 * pełnej weryfikacji skrzynki (tej dokonuje dopiero wysyłka),
 * ale odcina oczywiście niepoprawne dane na granicy systemu.
 *
 * Właściwość nie jest promowana w konstruktorze, bo przed zapisem
 * usuwamy białe znaki z brzegów. Promocja zapisałaby surową wartość
 * i drugi zapis do właściwości readonly zakończyłby się błędem.
 */
final readonly class EmailAddress
{
    public string $value;

    public function __construct(string $value)
    {
        $normalized = trim($value);
        if (filter_var($normalized, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Podany adres e-mail jest niepoprawny.');
        }

        $this->value = $normalized;
    }

    public function equals(self $other): bool
    {
        return strcasecmp($this->value, $other->value) === 0;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
