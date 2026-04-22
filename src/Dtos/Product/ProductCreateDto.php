<?php

namespace Vlad\First\Dtos\Product;

use Exception;

readonly class ProductCreateDto
{
    public function __construct(
        public string $title,
        public string $price
    ){}

    public static function fromArray(array $data)
    {
        if (empty($data)) throw new Exception("Invalid or empty JSON", 400);

        if (!isset($data['title']) || trim($data['title']) === '') throw new Exception("Title is required", 400);

        if (!isset($data['price'])) throw new Exception("Price is required", 400);

        if ((float)$data['price'] < 0) throw new Exception("Price should be positive", 400);

        return new self(
            (string)$data['title'],
            (float)$data['price']
        );
    }
}