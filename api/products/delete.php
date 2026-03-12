<?php
require '../../include/load.php';

checkLogin();
checkAdmin();

// Accept id from GET
$id = $_GET['id'] ?? null;

if (!$id) {
    die("No product ID");
}

$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

// redirect back to products page
header("Location: /ecommerce/products/index.php");
exit;