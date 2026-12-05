<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\ProductCatalogInterface;
use App\Exceptions\ProductNotFoundException;
use App\Models\Product;

/**
 * Katalog produktów w pamięci procesu.
 */
final class InMemoryProductCatalog implements ProductCatalogInterface
{
    /** @var array<string, Product> */
    private array $products = [];

    public function save(Product $product): void
    {
        $this->products[$product->id] = $product;
    }

    public function get(string $id): Product
    {
        return $this->find($id) ?? throw new ProductNotFoundException($id);
    }

    public function find(string $id): ?Product
    {
        return $this->products[$id] ?? null;
    }
}
