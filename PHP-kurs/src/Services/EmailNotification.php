<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\NotificationInterface;
use App\ValueObjects\EmailAddress;

/**
 * Powiadomienie e-mail zastąpione wypisaniem komunikatu.
 *
 * Klasa spełnia ten sam kontrakt, którego później można użyć
 * z prawdziwym transportem poczty. Wywołujący nie sprawdza,
 * jaka klasa stoi za interfejsem.
 */
final class EmailNotification implements NotificationInterface
{
    public function send(EmailAddress $recipient, string $message): void
    {
        echo '[powiadomienie e-mail] do ' . $recipient->value . ': ' . $message . PHP_EOL;
    }
}
