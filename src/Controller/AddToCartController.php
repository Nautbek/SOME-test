<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Repository\CartManager;
use Raketa\BackendTestTask\Domain\Service\ProductService;
use Raketa\BackendTestTask\View\CartView;
use Throwable;

readonly class AddToCartController extends AbstractController
{
    public function __construct(
        private ProductService    $productService,
        private CartView          $cartView,
        private CartManager       $cartManager,
        private LoggerInterface   $logger,
    )
    {
    }

    public function patch(RequestInterface $request): ResponseInterface
    {
        $rawRequest = json_decode($request->getBody()->getContents(), true);
        if (null === $rawRequest) {
            $this->logger->critical('Request body is not valid. Request: ' . $request->getBody()->getContents());
            return $this->errorResponse('Request body is not valid');
        }

        try {
            $product = $this->productService->getProductByUuid($rawRequest['productUuid']);
            if (null === $product) {
                return $this->validationErrorResponse('Product not found');
            }

            list($cart, $products) = $this->cartManager->addProduct($product, $rawRequest['quantity'], $this->getSessionId());

            $result = $this->cartView->toArray($cart, $products);

            return $this->successResponse(['cart' => $result]);
        } catch (Throwable $e) {
            $this->logger->critical($e);
            return $this->serverErrorResponse('Server error while preparing cart. Please try again later.');
        }
    }
}
