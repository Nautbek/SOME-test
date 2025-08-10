<?php

namespace Raketa\BackendTestTask\Infrastructure;

use Raketa\BackendTestTask\Domain\Cart;

interface ConnectorFacadeInterface
{
    public function get(string $key);

    /**
     * @throws ConnectorException
     */
    public function set(string $key, Cart $value): void;

    public function has($key): bool;
}