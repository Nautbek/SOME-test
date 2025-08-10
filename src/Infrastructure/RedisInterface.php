<?php

namespace Raketa\BackendTestTask\Infrastructure;

use Raketa\BackendTestTask\Domain\Cart;

interface RedisInterface
{
    /**
     * @throws ConnectorException
     */
    public function setCart(string $key, Cart $value): void;

    public function has(string $key): bool;

    public function getCart(string $key): ?Cart;
}