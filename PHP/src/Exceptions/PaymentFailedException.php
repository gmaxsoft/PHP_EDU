<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Bramka płatnicza odrzuciła albo nie zrealizowała obciążenia.
 *
 * To sytuacja rozpoznana w czasie działania programu, dlatego bazą
 * jest RuntimeException, a nie Exception używane jako „worek” na wszystko.
 */
final class PaymentFailedException extends RuntimeException
{
}
