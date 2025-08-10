<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Domain;

final class Cart
{
    /**
     * @param string $uuid
     * @param Customer $customer
     * @param string $paymentMethod
     * @param CartItem[] $items
     */
    public function __construct(
        public readonly string $uuid,
        public readonly Customer $customer,
        public readonly string $paymentMethod,
        private array $items,
    ) {
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function addItem(CartItem $item): void
    {
        $this->items[] = $item;
    }

    public function getItemsProductUuids(): array
    {
        $productIds = [];
        foreach ($this->items as $item) {
            $productIds[] = $item->productUuid;
        }
        return $productIds;
    }
}
