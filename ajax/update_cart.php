<?php
require_once __DIR__ . '/../includes/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
$quantity  = isset($_POST['quantity'])   ? (int) $_POST['quantity']   : 0;

Cart::setQuantity($productId, $quantity);

echo json_encode([
    'ok'         => true,
    'cart_count' => Cart::totalItems(),
]);
