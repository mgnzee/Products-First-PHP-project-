<?php

namespace Vlad\First\Controllers;

use Vlad\First\Services\ProductService;
use Vlad\First\Dtos\Product\ProductCreateDto;
use Throwable;

class ProductController
{
    public function __construct(
        private ProductService $service
    ){}

    //POST /products
    public function store(): void
    {
        try{
            $json = file_get_contents('php://input');
            $data = json_decode($json, true) ?? [];

            $dto = ProductCreateDto::fromArray($data);
            $res = $this->service->save($dto);

            $this->jsonResponse($res->toArray(), 201);
        } catch (Throwable $ex){
            $code = $ex->getCode() ?: 400;
            $this->jsonResponse(['error' => $ex->getMessage()], $code);
        }
    }

    //GET /products
    public function index() : void
    {
        $page = $_GET['page'] ?? 1;
        if($page < 0) $page = 1;
        $size = $_GET['size'] ?? 10;
        if($size < 0) $size = 10;
        $result = $this->service->findAll($page, $size);
        $products = $result['products'];
        $response['products'] = array_map(fn($p) => $p->toArray(), $products);
        $response['count'] = $result['count'];

        header('Content-Type: application/json');
        echo json_encode($response);
    }

    //GET /products/{id}
    public function findById(int $id) : void
    {
        try{
            $product = $this->service->findById($id);
            $this->jsonResponse($product->toArray(), 200);

        } catch(Throwable $ex){
            $code = $ex->getCode() ?: 404;
            $this->jsonResponse(['error' => $ex->getMessage()], $code);
        }
    }

    //PATCH /products/{id}
    public function update(int $id) : void
    {
        try{
            $json = file_get_contents('php://input');
            $data = json_decode($json, true) ?? [];
            $product = $this->service->update($id, $data);

            $this->jsonResponse($product->toArray(), 200);
        } catch(Throwable $ex){
            $code = $ex->getCode() ?: 500;
            $this->jsonResponse(['error' => $ex->getMessage()], $code);
        }
    }

    //DELETE /products/{id}
    public function deleteById(int $id) : void
    {
        try{
            $this->service->deleteById($id);
            http_response_code(204);
        } catch(Throwable $ex){
            $code = $ex->getCode() ?: 500;
            $this->jsonResponse(['error' => $ex->getMessage()], $code);
        }
    }

    private function jsonResponse(array $data, int $code = 200) : void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}