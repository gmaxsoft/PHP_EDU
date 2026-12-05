<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface;
use App\Models\Order;

/**
 * Repozytorium zamówień trzymane w tablicy procesu.
 *
 * Dane znikają po zakończeniu skryptu. To świadomy wybór materiału
 * dydaktycznego: widać kontrakt repozytorium bez sterownika bazy danych.
 */
final class InMemoryOrderRepository implements OrderRepositoryInterface
{
    /** @var array<string, Order> */
    private array $orders = [];

    public function save(Order $order): void
    {
        $this->orders[$order->id] = $order;
    }

    public function find(string $id): ?Order
    {
        return $this->orders[$id] ?? null;
    }
}
