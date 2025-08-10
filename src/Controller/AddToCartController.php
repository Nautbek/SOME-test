<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\Repository\CartManager;
use Raketa\BackendTestTask\Repository\ProductRepository;
use Raketa\BackendTestTask\View\CartView;
use Throwable;

readonly class AddToCartController
{
    public function __construct(
        private ProductRepository $productRepository,
        private CartView $cartView,
        private CartManager $cartManager,
    ) {
    }

    public function patch(RequestInterface $request): ResponseInterface
    {
        $response = new JsonResponse();
        $response->withHeader('Content-Type', 'application/json; charset=utf-8');

        $rawRequest = json_decode($request->getBody()->getContents(), true);
        if (null === $rawRequest) {
            $response->getBody()->write(
                json_encode(
                    ['message' => 'Cart not found'],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                )
            );

            return $response
                ->withStatus(400);
        }

        try {
            $product = $this->productRepository->getByUuid($rawRequest['productUuid']);
        } catch (Throwable $e) {
            $response->getBody()->write(
                json_encode(
                    ['message' => "Error while search product with uuid `{$rawRequest['productUuid']}`: " . $e->getMessage()],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                )
            );

            return $response
                ->withStatus(404);
        }

        list($cart, $products) = $this->cartManager->addToCart($product, $rawRequest['quantity'], session_id());

        try {
            $result = $this->cartView->toArray($cart, $products);

            $response->getBody()->write(
                json_encode(
                    [
                        'status' => 'success',
                        'cart' => $result
                    ],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                )
            );

            return $response
                ->withStatus(200);
        } catch (Throwable $e) {
            $response->getBody()->write(
                json_encode(
                    ['message' => 'Server error while adding product to your cart: ' . $e->getMessage()],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                )
            );

            return $response
                ->withStatus(500);
        }
    }
}
