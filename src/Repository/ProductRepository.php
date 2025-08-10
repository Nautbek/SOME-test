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
     * @return Product|null
     * @throws \Doctrine\DBAL\Exception
     */
    public function getByUuid(string $uuid): ?Product
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM products WHERE uuid = :uuid',
            ['uuid' => $uuid],
        );

        if (empty($row)) {
            return null;
        }

        return $this->make($row);
    }

    /**
     * @param array $uuids
     * @return array<string, Product>
     * @throws Exception|\Doctrine\DBAL\Exception
     */
    public function getByUuids(array $uuids): array
    {
        if (empty($uuids)) {
            return [];
        }

        $placeholders = str_repeat('?,', count($uuids) - 1) . '?';
        $sql = "SELECT * FROM products WHERE uuid IN ($placeholders)";
        
        $rows = $this->connection->fetchAllAssociative($sql, $uuids);

        $result = [];
        foreach ($rows as $row) {
            $product = $this->make($row);
            $result[$product->uuid] = $product;
        }

        return $result;
    }

    /**
     * @throws \Doctrine\DBAL\Exception
     */
    public function getByCategory(string $category, int $page, int $perPage): array
    {
        $products = $this->connection->fetchAllAssociative(
            'SELECT id, uuid, is_active, category, name, description, thumbnail, price 
                FROM products WHERE is_active = 1 AND category = ? LIMIT ? OFFSET ?',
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
