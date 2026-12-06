<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Żądana ilość przekracza dostępny stan magazynowy.
 *
 * Wyjątek niesie dane potrzebne do komunikatu i dziennika zdarzeń.
 * Komunikat może trafić do logu; warstwa prezentacji powinna
 * zdecydować, ile z niego pokazać użytkownikowi.
 */
final class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly string $productName,
        public readonly int $available,
        public readonly int $requested,
    ) {
        parent::__construct(sprintf(
            'Brak stanu magazynowego dla produktu "%s": żądano %d, dostępne %d.',
            $productName,
            $requested,
            $available,
        ));
    }
}
