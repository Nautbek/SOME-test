<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Repository\Entity;

class Product
{
    public function __construct(
        public int $id,
        public string $uuid,
        public bool $isActive,
        public string $category,
        public string $name,
        public ?string $description,
        public ?string $thumbnail,
        public float $price,
    ) {
    }
}
