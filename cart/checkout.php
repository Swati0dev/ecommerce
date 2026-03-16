<?php
require '../include/load.php';
checkLogin(); // Must be logged in

if (empty($_SESSION['cart'])) redirect('../index.php');

try {
    // 1. START TRANSACTION
    $pdo->beginTransaction();

    // 2. Calculate Total (secure re-check)
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    $grandTotal = 0;
    foreach ($products as $p) {
        $grandTotal += $p['price'] * $_SESSION['cart'][$p['id']];
    }

    // 3. Create Order
    $stmt = $pdo->prepare("INSERT INTO orders (users_id, total_amount) VALUES (?, ?)");
    $stmt->execute([$_SESSION['users_id'], $grandTotal]);
    $orderId = $pdo->lastInsertId();

    // 4. Create Order Items
    $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmtItems = $pdo->prepare($sql);

    foreach ($products as $p) {
        $qty = $_SESSION['cart'][$p['id']];
        $stmtItems->execute([$orderId, $p['id'], $qty, $p['price']]);
    }

    // 5. COMMIT
    $pdo->commit();

    // 6. Clear Cart
    $_SESSION['cart'] = [];

    echo "<h1>Order Success! Order ID: #$orderId</h1>";
    echo "<a href='../index.php'>Continue Shopping</a>";

} catch (Exception $e) {
    // 7. ROLLBACK
    $pdo->rollBack();
    die("Order failed: " . $e->getMessage());
}
