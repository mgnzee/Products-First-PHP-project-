<?php

namespace Vlad\First\Models;

//entity
class Product{

    private ?int $id;
    private string $title;
    private float $price;
    private ?string $createdAt;

    public function __construct(string $title, float $price, ?int $id = null, ?string $createdAt = null)
    {
        $this->id = $id;
        $this->title = $title;
        $this->price = $price;
        $this->createdAt = $createdAt;
    }

    public function getId() : ?int { return $this->id; }
    public function getTitle() : string { return $this->title; }
    public function getPrice() : float {return $this->price; }
    public function getCreatedAt() : ?string { return $this->createdAt; }

    public function setTitle(string $title) : void {
        if(empty(trim($title))) throw new \Exception("Title required", 400);
        $this->title = $title;
    }
    public function setPrice(float $price) : void {
        if ($price < 0) throw new \Exception("Price should be positive", 400);
        $this->price = $price; 
    }

    public function toArray() : array 
    {
        return [
            'id'            => $this->getId(),
            'title'         => $this->getTitle(),
            'price'         => $this->getPrice(),
            'created_at'    => $this->getCreatedAt()
        ];
    }
}