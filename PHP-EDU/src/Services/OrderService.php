<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\NotificationInterface;
use App\Contracts\OrderRepositoryInterface;
use App\Contracts\PaymentGatewayInterface;
use App\Contracts\ProductCatalogInterface;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\PaymentFailedException;
use App\Models\Order;
use App\Models\OrderItem;
use App\ValueObjects\EmailAddress;
use InvalidArgumentException;

/**
 * Przypadek użycia: złożenie zamówienia.
 *
 * Usługa koordynuje katalog, zamówienie, płatność, zapis i powiadomienie.
 * Nie tworzy tych zależności przez new. Dostaje je w konstruktorze,
 * więc kompozycja obiektów jest widoczna w jednym miejscu programu.
 */
final readonly class OrderService
{
    public function __construct(
        private ProductCatalogInterface $catalog,
        private OrderRepositoryInterface $orders,
        private PaymentGatewayInterface $payments,
        private NotificationInterface $notifications,
    ) {
    }

    public function checkout(
        string $orderId,
        EmailAddress $customerEmail,
        string $productId,
        int $quantity,
    ): Order {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Liczba sztuk musi być większa od zera.');
        }

        $product = $this->catalog->get($productId);
        if (!$product->hasStock($quantity)) {
            throw new InsufficientStockException($product->name, $product->stock(), $quantity);
        }

        $order = new Order($orderId, $customerEmail);
        $order->addItem(new OrderItem(
            productId: $product->id,
            productName: $product->name,
            quantity: $quantity,
            unitPrice: $product->price(),
        ));
        $order->markAwaitingPayment();

        try {
            $this->payments->charge($order->total(), $customerEmail);
        } catch (PaymentFailedException $exception) {
            $order->markPaymentFailed();
            $this->orders->save($order);
            $this->notifications->send(
                $customerEmail,
                'Płatność zamówienia ' . $order->id . ' nie powiodła się.',
            );

            throw $exception;
        }

        // Stan schodzi dopiero po przyjęciu płatności, żeby odrzucenie
        // karty nie zabierało towaru, którego klient nie kupił.
        $product->decreaseStock($quantity);
        $order->markPaid();
        $this->orders->save($order);
        $this->notifications->send(
            $customerEmail,
            'Zamówienie ' . $order->id . ' zostało opłacone. Kwota: ' . $order->total()->format() . '.',
        );

        return $order;
    }
}
