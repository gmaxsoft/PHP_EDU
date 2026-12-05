<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Enums\PaymentStatus;
use App\Exceptions\PaymentFailedException;
use App\ValueObjects\EmailAddress;
use App\ValueObjects\Money;

/**
 * Kontrakt bramki płatniczej.
 *
 * Wysokopoziomowa usługa zamówień zależy od tej abstrakcji,
 * a nie od konkretnej klasy symulującej płatność. To jest
 * Dependency Inversion Principle – zasada odwrócenia zależności.
 */
interface PaymentGatewayInterface
{
    /**
     * @throws PaymentFailedException
     */
    public function charge(Money $amount, EmailAddress $customer): PaymentStatus;
}
