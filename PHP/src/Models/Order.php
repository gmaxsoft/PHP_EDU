<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\ValueObjects\EmailAddress;
use App\ValueObjects\Money;
use LogicException;

/**
 * Zamówienie klienta.
 *
 * Klasa sama pilnuje dozwolonych przejść statusu. Kod z zewnątrz
 * nie może ustawić „opłacone”, pomijając płatność, bo nie ma
 * publicznego pola status.
 */
final class Order
{
    /** @var list<OrderItem> */
    private array $items = [];

    private OrderStatus $status = OrderStatus::Draft;

    private PaymentStatus $paymentStatus = PaymentStatus::Pending;

    public function __construct(
        public readonly string $id,
        public readonly EmailAddress $customerEmail,
    ) {
        if ($this->id === '') {
            throw new LogicException('Zamówienie wymaga identyfikatora.');
        }
    }

    public function addItem(OrderItem $item): void
    {
        if ($this->status !== OrderStatus::Draft) {
            throw new LogicException('Pozycje można dodawać tylko do szkicu zamówienia.');
        }

        $this->items[] = $item;
    }

    /**
     * @return list<OrderItem>
     */
    public function items(): array
    {
        return $this->items;
    }

    public function total(): Money
    {
        if ($this->items === []) {
            throw new LogicException('Nie można policzyć sumy zamówienia bez pozycji.');
        }

        $total = new Money(0, $this->items[0]->unitPrice->currency);
        foreach ($this->items as $item) {
            $total = $total->add($item->lineTotal());
        }

        return $total;
    }

    public function status(): OrderStatus
    {
        return $this->status;
    }

    public function paymentStatus(): PaymentStatus
    {
        return $this->paymentStatus;
    }

    public function markAwaitingPayment(): void
    {
        if ($this->status !== OrderStatus::Draft || $this->items === []) {
            throw new LogicException('Do płatności można przekazać wyłącznie niepusty szkic.');
        }

        $this->status = OrderStatus::AwaitingPayment;
    }

    public function markPaid(): void
    {
        if ($this->status !== OrderStatus::AwaitingPayment) {
            throw new LogicException('Opłacić można tylko zamówienie oczekujące na płatność.');
        }

        $this->status = OrderStatus::Paid;
        $this->paymentStatus = PaymentStatus::Authorized;
    }

    public function markPaymentFailed(): void
    {
        if ($this->status !== OrderStatus::AwaitingPayment) {
            throw new LogicException('Odrzucenie płatności dotyczy zamówienia oczekującego na płatność.');
        }

        $this->paymentStatus = PaymentStatus::Failed;
    }

    public function cancel(): void
    {
        if ($this->status === OrderStatus::Paid) {
            throw new LogicException('Opłacone zamówienie wymaga procesu zwrotu, a nie zwykłego anulowania.');
        }

        $this->status = OrderStatus::Cancelled;
    }
}
