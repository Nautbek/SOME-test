<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\View;

use Raketa\BackendTestTask\Repository\Entity\Product;

readonly class ProductsView
{
    /**
     * @param Product[] $products
     */
    public function toArray(array $products): array
    {
        return array_map(
            fn (Product $product) => [
                'id' => $product->id,
                'uuid' => $product->uuid,
                'category' => $product->isActive,
                'description' => $product->description,
                'thumbnail' => $product->thumbnail,
                'price' => $product->price,
            ],
            $products,
        );
    }
}
