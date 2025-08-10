<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Repository;

use Exception;
use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Domain\CartItem;
use Raketa\BackendTestTask\Domain\Customer;
use Raketa\BackendTestTask\Infrastructure\ConnectorFacade;
use Raketa\BackendTestTask\Repository\Entity\Product;
use Ramsey\Uuid\Uuid;

class CartManager extends ConnectorFacade
{
    public LoggerInterface $logger;

    public function __construct($host, $port, $password)
    {
        parent::__construct($host, $port, $password, 1);
        parent::build();
    }

    public function setLogger(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function saveCart(string $sessionId, Cart $cart)
    {
        try {
            $this->connector->set($sessionId, $cart);
        } catch (Exception $e) {
            $this->logger->error('Error');
        }
    }

    public function addToCart(Product $product, int $quantity, string $sessionId): Cart
    {
        $cart = $this->getCart($sessionId);
        $cart->addItem(new CartItem(
            Uuid::uuid4()->toString(),
            $product->getUuid(),
            $product->getPrice(),
            $quantity,
        ));
        $this->saveCart($sessionId, $cart);

        return $cart;
    }

    public function getCart(string $sessionId): ?Cart
    {
        try {
            return $this->connector->get($sessionId);
        } catch (Exception $e) {
            $this->logger->error('Error');
        }

        return new Cart(
            $sessionId,
            new Customer(0, '', '', '', ''),
            '',
            [],
        );
    }
}
