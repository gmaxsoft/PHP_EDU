<?php

declare(strict_types=1);

namespace App\ValueObjects;

use App\Exceptions\InvalidPriceException;

/**
 * Kwota pieniężna jako obiekt wartości.
 *
 * Kwota jest liczbą całkowitą w najmniejszej jednostce waluty
 * (dla złotego są to grosze). Typ float nie nadaje się do pieniędzy,
 * bo ułamki dziesiętne nie mają dokładnej reprezentacji binarnej:
 * 0.1 + 0.2 nie jest w float dokładnie równe 0.3.
 *
 * Obiekt jest niemutowalny. Operacje arytmetyczne zwracają nową kwotę.
 */
final readonly class Money
{
    public function __construct(
        public int $amount,
        public string $currency,
    ) {
        if ($amount < 0) {
            throw new InvalidPriceException('Kwota nie może być ujemna. Do zwrotów służy osobna operacja biznesowa.');
        }

        if (preg_match('/^[A-Z]{3}$/', $currency) !== 1) {
            throw new InvalidPriceException('Kod waluty musi składać się z trzech wielkich liter standardu ISO 4217.');
        }
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self($this->amount + $other->amount, $this->currency);
    }

    public function multiply(int $factor): self
    {
        if ($factor < 0) {
            throw new InvalidPriceException('Nie można pomnożyć kwoty przez ujemny współczynnik.');
        }

        return new self($this->amount * $factor, $this->currency);
    }

    public function equals(self $other): bool
    {
        return $this->amount === $other->amount
            && $this->currency === $other->currency;
    }

    /**
     * Format prezentacyjny. Przechowywana wartość pozostaje liczbą groszy.
     */
    public function format(): string
    {
        $major = intdiv($this->amount, 100);
        $minor = $this->amount % 100;

        return sprintf('%d,%02d %s', $major, $minor, $this->currency);
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidPriceException(sprintf(
                'Nie można łączyć walut %s i %s bez jawnego przewalutowania.',
                $this->currency,
                $other->currency,
            ));
        }
    }
}
