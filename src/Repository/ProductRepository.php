<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Repository;

use Doctrine\DBAL\Connection;
use Exception;
use Raketa\BackendTestTask\Repository\Entity\Product;

class ProductRepository
{
    private Connection $connection;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    /**
     * @param string $uuid
     * @return Product
     * @throws \Doctrine\DBAL\Exception
     */
    public function getByUuid(string $uuid): Product
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM products WHERE uuid = :uuid',
            ['uuid' => $uuid],
        );

        if (empty($row)) {
            throw new Exception('Product not found');
        }

        return $this->make($row);
    }

    public function getByCategory(string $category, int $page, int $perPage): array
    {
        $products = $this->connection->fetchAllAssociative(
            'SELECT * FROM products WHERE is_active = 1 AND category = :category 
                LIMIT :limit OFFSET :offset',
            [
                'category' => $category,
                'limit' => $perPage,
                'offset' => ($page - 1) * $perPage,
            ],
        );

        return array_map(
            fn (array $row): Product => $this->make($row),
            $products,
        );
    }

    public function make(array $row): Product
    {
        return new Product(
            $row['id'],
            $row['uuid'],
            $row['is_active'],
            $row['category'],
            $row['name'],
            $row['description'],
            $row['thumbnail'],
            $row['price'],
        );
    }
}
