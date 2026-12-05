<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Status zamówienia w procesie sprzedaży.
 *
 * Backed enum typu string przechowuje stabilną wartość,
 * którą w prawdziwej aplikacji można zapisać w bazie danych.
 * Nazwa przypadku (case) jest nazwą w kodzie, a wartość
 * jest kontraktem danych.
 */
enum OrderStatus: string
{
    case Draft = 'draft';
    case AwaitingPayment = 'awaiting_payment';
    case Paid = 'paid';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'szkic',
            self::AwaitingPayment => 'oczekuje na płatność',
            self::Paid => 'opłacone',
            self::Cancelled => 'anulowane',
        };
    }
}
