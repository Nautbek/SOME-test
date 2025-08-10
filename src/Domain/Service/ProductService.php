<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Domain\Service;

use Doctrine\DBAL\Exception;
use Raketa\BackendTestTask\Repository\ProductRepository;
use Raketa\BackendTestTask\Repository\Entity\Product;

readonly class ProductService
{
    public function __construct(
        private ProductRepository $productRepository,
    ) {
    }

    /**
     * @param string $category
     * @param int $page
     * @param int $perPage
     * @return Product[]
     * @throws Exception
     */
    public function getProductsByCategory(string $category, int $page, int $perPage): array
    {
        return $this->productRepository->getByCategory($category, $page, $perPage);
    }

    /**
     * @param string $uuid
     * @return Product|null
     * @throws Exception
     */
    public function getProductByUuid(string $uuid): ?Product
    {
        return $this->productRepository->getByUuid($uuid);
    }

    /**
     * @param array $uuids
     * @return array<string, Product>
     * @throws \Exception|Exception
     */
    public function getProductsByUuids(array $uuids): array
    {
        return $this->productRepository->getByUuids($uuids);
    }
}
