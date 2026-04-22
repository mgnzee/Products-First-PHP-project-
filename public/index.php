<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use Vlad\First\Database;
use Vlad\First\Controllers\ProductController;
use Vlad\First\Services\ProductService;
use Vlad\First\Repositories\ProductRepository;

try{
    $db = Database::getConnection();
} catch(\Exception $ex){
    die('Connection error: '.$ex->getMessage());
}

$controller = new ProductController(new ProductService(new ProductRepository()));

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if (preg_match('#^/products/(\d+)$#', $uri, $matches)) {
    $id = (int)$matches[1];

    match($method){
        'GET' => $controller->findById($id),
        'PATCH' => $controller->update($id),
        'DELETE' => $controller->deleteById($id),
        default => error(405),
    };
}
else if ($uri === '/products'){
    match($method){
        'GET' => $controller->index(),
        'POST' => $controller->store(),
        default => error(405)
    };
}
else error(404);

function error(int $code) : void
{
    header('Content-Type: application/json');
    http_response_code($code);
    $body = match($code){
        404 => ['error' => 'Resource not found'],
        405 => ['error' => 'Method not allowed'],
        default => ['error' => 'Internal Server Error']
    };
    echo json_encode($body);
}