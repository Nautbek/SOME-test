<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Repository;

use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Domain\CartItem;
use Raketa\BackendTestTask\Domain\Customer;
use Raketa\BackendTestTask\Domain\Service\ProductService;
use Raketa\BackendTestTask\Infrastructure\ConnectorException;
use Raketa\BackendTestTask\Infrastructure\RedisInterface;
use Raketa\BackendTestTask\Repository\Entity\Product;
use Ramsey\Uuid\Uuid;
use Throwable;

readonly class CartManager
{
    public function __construct(
        private LoggerInterface   $logger,
        private RedisInterface    $connector,
        private ProductService    $productService,
    )
    {

    }

    /**
     * @param string $sessionId
     * @param Cart $cart
     * @throws ConnectorException
     */
    public function save(string $sessionId, Cart $cart): void
    {
        $this->connector->setCart($sessionId, $cart);
    }

    /**
     * @param Product $product
     * @param int $quantity
     * @param string $sessionId
     * @return array{0: Cart, 1: array<string, Product>}
     * @throws ConnectorException
     */
    public function addProduct(Product $product, int $quantity, string $sessionId): array
    {
        /** @var Cart $cart */
        list($cart, $products) = $this->get($sessionId);
        $cart->addItem(new CartItem(
            Uuid::uuid4()->toString(),
            $product->uuid,
            $product->price,
            $quantity,
        ));
        $this->save($sessionId, $cart);

        return compact('cart', 'products');
    }

    /**
     * Get Cart model and Products array from carts items field.
     *
     * @param string $sessionId
     * @return array{0: Cart, 1: array<string, Product>}
     */
    public function get(string $sessionId): array
    {
        try {
            $cart = $this->connector->getCart($sessionId);

            $products = $this->productService->getProductsByUuids($cart->getItemsProductUuids());
            return compact('cart', 'products');
        } catch (Throwable $e) {
            $this->logger->error($e);
        }

        return [
            new Cart(
                $sessionId,
                //TODO Нужно собрать требования и реализовать согласно бизнес-логике
                new Customer(0, '', '', '', ''),
                '',
                [],
            ),
            [],
        ];
    }
}
