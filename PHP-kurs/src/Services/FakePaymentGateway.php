<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\PaymentStatus;
use App\Exceptions\PaymentFailedException;
use App\ValueObjects\EmailAddress;
use App\ValueObjects\Money;

/**
 * Bramka płatnicza, która nie łączy się z żadnym operatorem.
 *
 * Flaga shouldFail pozwala pokazać obsługę PaymentFailedException
 * bez karty płatniczej, sieci i kluczy dostępowych.
 */
final readonly class FakePaymentGateway implements PaymentGatewayInterface
{
    public function __construct(
        private bool $shouldFail = false,
    ) {
    }

    public function charge(Money $amount, EmailAddress $customer): PaymentStatus
    {
        if ($this->shouldFail) {
            throw new PaymentFailedException(sprintf(
                'Symulacja odrzucenia płatności %s dla %s.',
                $amount->format(),
                $customer->value,
            ));
        }

        return PaymentStatus::Authorized;
    }
}
