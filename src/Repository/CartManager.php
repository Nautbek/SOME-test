<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Repository;

use Exception;
use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Domain\CartItem;
use Raketa\BackendTestTask\Domain\Customer;
use Raketa\BackendTestTask\Infrastructure\ConnectorFacadeInterface;
use Raketa\BackendTestTask\Repository\Entity\Product;
use Ramsey\Uuid\Uuid;

readonly class CartManager
{
    public function __construct(
        private LoggerInterface          $logger,
        private ConnectorFacadeInterface $connector,
        private ProductRepository        $productRepository,
    )
    {

    }

    public function saveCart(string $sessionId, Cart $cart): void
    {
        try {
            $this->connector->set($sessionId, $cart);
        } catch (Exception $e) {
            $this->logger->error('Error');
        }
    }

    public function addToCart(Product $product, int $quantity, string $sessionId): array
    {
        list($cart, $products) = $this->getCartData($sessionId);
        $cart->addItem(new CartItem(
            Uuid::uuid4()->toString(),
            $product->getUuid(),
            $product->getPrice(),
            $quantity,
        ));
        $this->saveCart($sessionId, $cart);

        return compact('cart', 'products');
    }

    /**
     * Get Cart model and Products array from carts items field.
     *
     * @param string $sessionId
     * @return array
     * @throws \Doctrine\DBAL\Exception
     */
    public function getCartData(string $sessionId): array
    {
        try {
            $cart = $this->connector->get($sessionId);
            $products = $this->productRepository->getByUuids($cart->getItemsProductUuids());
            return compact('cart', 'products');
        } catch (Exception $e) {
            $this->logger->error('Error');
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
