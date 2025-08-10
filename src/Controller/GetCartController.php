<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Repository\CartManager;
use Raketa\BackendTestTask\View\CartView;
use Throwable;

readonly class GetCartController extends AbstractController
{
    public function __construct(
        private CartView        $cartView,
        private CartManager     $cartManager,
        private LoggerInterface $logger,
    )
    {
    }

    public function get(RequestInterface $request): ResponseInterface
    {
        try {
            //TODO скорее всего для очень большой корзины нужна пагинация.
            list($cart, $products) = $this->cartManager->get($this->getSessionId());

            if (!$cart) {
                return $this->notFoundResponse('Cart not found');
            }

            return $this->jsonResponse($this->cartView->toArray($cart, $products));
        } catch (Throwable $e) {
            $this->logger->critical($e);
            return $this->serverErrorResponse('Server error while getting cart data.');
        }
    }
}
