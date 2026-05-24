<?php
require_once __DIR__ . '/../includes/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
$quantity  = isset($_POST['quantity'])   ? (int) $_POST['quantity']   : 1;

$product = $productId > 0 ? Product::find($productId) : null;
if ($product === null) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    exit;
}
if ($product->stock <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Product is out of stock']);
    exit;
}

Cart::add($product->id, $quantity);
echo json_encode([
    'ok'         => true,
    'cart_count' => Cart::totalItems(),
]);
