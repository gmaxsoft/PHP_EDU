<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Status operacji płatniczej, niezależny od statusu całego zamówienia.
 *
 * Rozdzielenie tych dwóch enumów jest celowe: zamówienie opisuje
 * proces biznesowy, a płatność opisuje wynik bramki płatniczej.
 */
enum PaymentStatus: string
{
    case Pending = 'pending';
    case Authorized = 'authorized';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'oczekująca',
            self::Authorized => 'autoryzowana',
            self::Failed => 'odrzucona',
            self::Refunded => 'zwrócona',
        };
    }
}
