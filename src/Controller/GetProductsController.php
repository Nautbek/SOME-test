<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Domain\Service\ProductService;
use Raketa\BackendTestTask\View\ProductsView;
use Throwable;

readonly class GetProductsController extends AbstractController
{
    public function __construct(
        private ProductsView      $productsView,
        private ProductService    $productService,
        private LoggerInterface   $logger,
    )
    {
    }

    public function get(RequestInterface $request): ResponseInterface
    {
        $rawRequest = json_decode($request->getBody()->getContents(), true);

        $page = $rawRequest['page'] ?? 1;
        $perPage = $rawRequest['perPage'] ?? 0;

        //TODO внутри пагинации принято отображать эти значения + отображать total.

        if ($page < 1 || $perPage < 1 || $perPage > 100) {
            return $this->validationErrorResponse(
                'Pagination error. Page must be greater than 0. PerPage must be between 1 and 100'
            );
        }

        try {
            $products = $this->productService->getProductsByCategory($rawRequest['category'], $page, $perPage);

            $result = $this->productsView->toArray($products);

            return $this->jsonResponse($result);
        } catch (Throwable $e) {
            $this->logger->critical($e);
            return $this->serverErrorResponse('Server error. Please try again later.');
        }
    }
}
