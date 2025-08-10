<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\Repository\ProductRepository;
use Raketa\BackendTestTask\View\ProductsView;

readonly class GetProductsController
{
    public function __construct(
        private ProductsView $productsVew,
        private ProductRepository $productRepository,
    ) {
    }

    public function get(RequestInterface $request): ResponseInterface
    {
        $response = new JsonResponse();
        $response->withHeader('Content-Type', 'application/json; charset=utf-8');

        $rawRequest = json_decode($request->getBody()->getContents(), true);

        $page = $rawRequest['page'] ?? 1;
        $perPage = $rawRequest['perPage'] ?? 0;

        //TODO внутри пагинации принято отображать эти значения + отображать total.

        if ($page < 1 || $perPage < 1 || $perPage > 100) {
            $response->getBody()->write(
                json_encode(
                    [
                        'message' => 'Pagination error. Page must be greater than 0. PerPage must be between 1 and 100'
                    ],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                )
            );
            return $response->withStatus(400);
        }

        $products = $this->productRepository->getByCategory($rawRequest['category'], $page, $perPage);

        $response->getBody()->write(
            json_encode(
                $this->productsVew->toArray($products),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            )
        );

        return $response
            ->withStatus(200);
    }
}
