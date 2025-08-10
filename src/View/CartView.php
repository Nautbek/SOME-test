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
            'uuid' => $cart->getUuid(),
            'customer' => [
                'id' => $cart->getCustomer()->getId(),
                'name' => implode(' ', [
                    $cart->getCustomer()->getLastName(),
                    $cart->getCustomer()->getFirstName(),
                    $cart->getCustomer()->getMiddleName(),
                ]),
                'email' => $cart->getCustomer()->getEmail(),
            ],
            'payment_method' => $cart->getPaymentMethod(),
        ];

        $total = 0;
        $data['items'] = [];
        foreach ($cart->getItems() as $item) {
            $total += $item->getPrice() * $item->getQuantity();
            $product = $products[$item->getProductUuid()] ?? null;

            if (null === $product) {
                throw new Exception("Product with uuid {$item->getProductUuid()} not found");
            }

            $data['items'][] = [
                'uuid' => $item->getUuid(),
                'price' => $item->getPrice(),
                'total' => $total,
                'quantity' => $item->getQuantity(),
                'product' => [
                    'id' => $product->getId(),
                    'uuid' => $product->getUuid(),
                    'name' => $product->getName(),
                    'thumbnail' => $product->getThumbnail(),
                    'price' => $product->getPrice(),
                ],
            ];
        }

        $data['total'] = $total;

        return $data;
    }
}
