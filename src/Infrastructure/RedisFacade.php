<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Infrastructure;

use Raketa\BackendTestTask\Domain\Cart;
use RedisException;

/**
 * Считаем, что фасад резолвится синглтоном силами фреймворка, поэтому не производим проверку, что соединение уже установлено.
 */
readonly class RedisFacade implements RedisInterface
{
    public function __construct(
        private RedisConnector $connector,
    )
    {

    }

    /**
     * @throws ConnectorException
     */
    public function getCart(string $key): ?Cart
    {
        $cart = $this->connector->get($key);

        if (false === $cart) {
            return null;
        }

        if (!$cart instanceof Cart) {
            throw new RedisException('Invalid cart');
        }
        return $cart;
    }

    public function setCart(string $key, Cart $value): void
    {
        $this->connector->setCart($key, $value);
    }

    public function has(string $key): bool
    {
        return $this->connector->has($key);
    }
}
