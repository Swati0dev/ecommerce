<?php
require '../../include/load.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'])) {
    echo json_encode(['status' => 'error']);
    exit;
}

$productId = (int) $data['id'];

if (isset($_SESSION['cart'][$productId])) {
    unset($_SESSION['cart'][$productId]);
}

echo json_encode(['status' => 'success']);
