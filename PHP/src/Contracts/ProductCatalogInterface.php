<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Exceptions\ProductNotFoundException;
use App\Models\Product;

/**
 * Kontrakt katalogu produktów.
 *
 * Metoda get() zgłasza wyjątek, bo wywołanie w procesie zamówienia
 * oznacza „ten produkt musi istnieć”. Metoda find() zwraca null,
 * gdy brak produktu jest oczekiwanym wynikiem wyszukiwania.
 */
interface ProductCatalogInterface
{
    public function save(Product $product): void;

    /**
     * @throws ProductNotFoundException
     */
    public function get(string $id): Product;

    public function find(string $id): ?Product;
}
