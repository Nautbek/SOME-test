<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\View;

use Exception;
use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Repository\Entity\Product;

readonly class CartView
{
    public function __construct(
    ) {
    }

    /**
     * @param Cart $cart
     * @param array<string, Product> $products Products from $cart->items
     * @return array
     * @throws Exception
     */
    public function toArray(Cart $cart, array $products): array
    {
        $data = [
            'uuid' => $cart->uuid,
            'customer' => [
                'id' => $cart->customer->id,
                'name' => implode(' ', [
                    $cart->customer->lastName,
                    $cart->customer->firstName,
                    $cart->customer->middleName,
                ]),
                'email' => $cart->customer->email,
            ],
            'payment_method' => $cart->paymentMethod,
        ];

        $total = 0;
        $data['items'] = [];
        foreach ($cart->getItems() as $item) {
            $total += $item->price * $item->quantity;

            /** @var Product|null $product */
            $product = $products[$item->productUuid] ?? null;

            if (null === $product) {
                throw new Exception("Product with uuid {$item->productUuid} not found");
            }

            $data['items'][] = [
                'uuid' => $item->uuid,
                'price' => $item->price,
                'total' => $total,
                'quantity' => $item->quantity,
                'product' => [
                    'id' => $product->id,
                    'uuid' => $product->uuid,
                    'name' => $product->name,
                    'thumbnail' => $product->thumbnail,
                    'price' => $product->price,
                ],
            ];
        }

        $data['total'] = $total;

        return $data;
    }
}
