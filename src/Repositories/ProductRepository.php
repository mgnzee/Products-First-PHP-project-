<?php

namespace Vlad\First\Repositories;

use Vlad\First\Database;
use Vlad\First\Models\Product;
use PDO;

class ProductRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function save(Product $product) : ?Product
    {
        $query = "INSERT INTO products (title, price) VALUES (:title, :price)";
        $stmt = $this->db->prepare($query);

        $saved = $stmt->execute([
            'title' => $product->getTitle(),
            'price' => $product->getPrice()
        ]);

        if(!$saved) return null;

        $id = (int)$this->db->lastInsertId();
        return $this->findById($id);
    }

    public function findAll() : array
    {
        $stmt = $this->db->query("SELECT * FROM products");
        $data = $stmt->fetchAll();

        $products = [];
        foreach($data as $item){
            $products[] = new Product(
                $item['title'],
                (float)$item['price'],
                (int)$item['id'],
                $item['created_at']
            );
        }
        return $products;
    }

    public function findById(int $id) : ?Product
    {
        $query = "SELECT id, title, price, created_at FROM products WHERE id = :id";
        $stmt = $this->db->prepare($query);

        $stmt->execute(['id' => $id]);

        $item = $stmt->fetch();

        if(!$item) return null;
        return new Product($item['title'], (float)$item['price'], (int)$item['id'], $item['created_at']);
    }

    public function update(Product $product) : ?Product
    {
        $query = "UPDATE products SET title = :title, price = :price WHERE id = :id";
        $stmt = $this->db->prepare($query);

        $success = $stmt->execute([
            'id' => $product->getId(),
            'title' => $product->getTitle(),
            'price' => $product->getPrice()
        ]);

        if(!$success) return null;

        return $this->findById($product->getId());
    }

    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->prepare($query);

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}