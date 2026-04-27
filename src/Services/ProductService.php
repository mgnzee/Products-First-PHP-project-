<?php

namespace Vlad\First\Services;

use Vlad\First\Repositories\ProductRepository;
use Vlad\First\Models\Product;
use Vlad\First\Dtos\Product\ProductCreateDto;
use Exception;

class ProductService
{
    public function __construct(
        private ProductRepository $repository
    ){}

    public function save(ProductCreateDto $request) : Product
    {
        if ($request->price < 0) throw new Exception('Price should be greater than zero', 400);

        $product = new Product($request->title, $request->price);
        $saved = $this->repository->save($product);

        if (!$saved) throw new Exception('Could not create Product', 500);

        return $saved;
    }

    public function findAll(int $page, int $size) : array
    {
        $products = $this->repository->findAll($page-1, $size);
        return $products;
    }

    public function findById(int $id) : Product
    {
        $product = $this->repository->findById($id);
        if ($product === null) throw new Exception("Product with id $id not found", 404);
        return $product;
    }

    public function update(int $id, array $data) : Product
    {
        if (empty($data)) throw new Exception("Bad Request", 400);
        $product = $this->repository->findById($id);
        if (!$product) throw new Exception("Product with id $id not found", 404);

        if(isset($data['title'])) $product->setTitle($data['title']);
        if(isset($data['price'])) $product->setPrice((float)$data['price']);

        $updated = $this->repository->update($product);
        if (!$updated) throw new Exception("Could not update product with id: $id", 500);
        return $updated;
    }

    public function deleteById(int $id) : void
    {
        $product = $this->repository->findById($id);
        if (!$product) throw new Exception("Product with id $id not found", 404);
        $deleted = $this->repository->deleteById($id);
        if (!$deleted) throw new Exception("Could not delete product with id: $id", 500);
    }
}