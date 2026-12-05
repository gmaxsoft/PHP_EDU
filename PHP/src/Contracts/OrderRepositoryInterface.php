<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Order;

/**
 * Kontrakt magazynu zamówień.
 *
 * Warstwa aplikacji nie wie, czy pod spodem jest pamięć procesu,
 * plik czy baza danych. Dzięki temu test i demonstracja w terminalu
 * mogą użyć implementacji pamięciowej.
 */
interface OrderRepositoryInterface
{
    public function save(Order $order): void;

    public function find(string $id): ?Order;
}
