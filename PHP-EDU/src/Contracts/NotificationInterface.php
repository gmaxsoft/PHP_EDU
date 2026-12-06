<?php

declare(strict_types=1);

namespace App\Contracts;

use App\ValueObjects\EmailAddress;

/**
 * Kontrakt powiadomienia klienta.
 *
 * Implementacja w tym projekcie tylko wypisuje komunikat.
 * Ten sam kontrakt może później wysyłać pocztę, nie zmieniając OrderService.
 */
interface NotificationInterface
{
    public function send(EmailAddress $recipient, string $message): void;
}
