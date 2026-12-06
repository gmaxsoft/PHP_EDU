<?php

declare(strict_types=1);

/**
 * TEMAT: Projekt praktyczny – złożenie zamówienia
 *
 * Minimalna wersja: PHP 8.3
 *
 * Ten plik jest korzeniem kompozycji (composition root): tutaj
 * powstają konkretne obiekty i są wstrzykiwane do OrderService.
 * Sama usługa zna tylko interfejsy.
 *
 * Demonstracja używa klas z katalogu src i automatycznego ładowania
 * wygenerowanego przez Composer. Przed uruchomieniem wykonaj
 * `composer install` w katalogu PHP.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Tę rolę korzenia kompozycji w Laravel pełni kontener usług
 * (Service Container) oraz dostawcy usług (service providers).
 * Kontroler dostaje gotowe zależności, zamiast tworzyć je przez new.
 */

use App\Exceptions\InsufficientStockException;
use App\Exceptions\PaymentFailedException;
use App\Exceptions\ProductNotFoundException;
use App\Models\Product;
use App\Repositories\InMemoryOrderRepository;
use App\Repositories\InMemoryProductCatalog;
use App\Services\EmailNotification;
use App\Services\FakePaymentGateway;
use App\Services\OrderService;
use App\ValueObjects\EmailAddress;
use App\ValueObjects\Money;
use App\ValueObjects\ProductSku;

require_once dirname(__DIR__) . '/vendor/autoload.php';

echo '=== POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE ===' . PHP_EOL;
echo 'Proces zamówienia w czystym PHP, bez frameworka i bez bazy danych.' . PHP_EOL . PHP_EOL;

$catalog = new InMemoryProductCatalog();
$orders = new InMemoryOrderRepository();
$notifications = new EmailNotification();

$product = new Product(
    id: 'prod-keyboard',
    name: 'Klawiatura mechaniczna',
    sku: new ProductSku('KEY-MECH01'),
    stock: 5,
    price: new Money(amount: 29900, currency: 'PLN'),
);
$catalog->save($product);

echo '1. Produkt: ' . $product->name
    . ' (' . $product->sku . '), cena ' . $product->price()->format()
    . ', stan ' . $product->stock() . PHP_EOL;

$service = new OrderService(
    catalog: $catalog,
    orders: $orders,
    payments: new FakePaymentGateway(),
    notifications: $notifications,
);

$order = $service->checkout(
    orderId: 'ORD-1001',
    customerEmail: new EmailAddress('anna@example.com'),
    productId: 'prod-keyboard',
    quantity: 2,
);

echo '2. Identyfikator zamówienia: ' . $order->id . PHP_EOL;
echo '3. Pozycji: ' . count($order->items()) . PHP_EOL;
echo '4. Wartość: ' . $order->total()->format() . PHP_EOL;
echo '5. Status zamówienia: ' . $order->status()->label() . PHP_EOL;
echo '6. Status płatności: ' . $order->paymentStatus()->label() . PHP_EOL;
echo '7. Stan magazynowy po sprzedaży: ' . $product->stock() . PHP_EOL;

$stored = $orders->find('ORD-1001');
echo '8. Odczyt z repozytorium pamięciowego: '
    . ($stored === null ? 'brak' : $stored->id . ' / ' . $stored->status()->label())
    . PHP_EOL;

echo PHP_EOL . '--- Obsługa wyjątków ---' . PHP_EOL;

try {
    $service->checkout(
        orderId: 'ORD-404',
        customerEmail: new EmailAddress('anna@example.com'),
        productId: 'prod-missing',
        quantity: 1,
    );
} catch (ProductNotFoundException $exception) {
    echo 'Brak produktu: ' . $exception->getMessage() . PHP_EOL;
}

try {
    $service->checkout(
        orderId: 'ORD-1002',
        customerEmail: new EmailAddress('anna@example.com'),
        productId: 'prod-keyboard',
        quantity: 10,
    );
} catch (InsufficientStockException $exception) {
    echo 'Brak stanu: żądano ' . $exception->requested
        . ', dostępne ' . $exception->available . PHP_EOL;
}

$failingService = new OrderService(
    catalog: $catalog,
    orders: $orders,
    payments: new FakePaymentGateway(shouldFail: true),
    notifications: $notifications,
);

try {
    $failingService->checkout(
        orderId: 'ORD-1003',
        customerEmail: new EmailAddress('anna@example.com'),
        productId: 'prod-keyboard',
        quantity: 1,
    );
} catch (PaymentFailedException $exception) {
    $failedOrder = $orders->find('ORD-1003');
    echo 'Płatność odrzucona. Zapisany status płatności: '
        . ($failedOrder === null ? 'brak zapisu' : $failedOrder->paymentStatus()->label())
        . PHP_EOL;
    echo 'Stan magazynowy pozostał bez zmian: ' . $product->stock() . PHP_EOL;
    echo 'Szczegół techniczny zostaje w przebiegu programu, a klient dostał komunikat ogólny.' . PHP_EOL;
}

echo PHP_EOL . 'Koniec demonstracji.' . PHP_EOL;
