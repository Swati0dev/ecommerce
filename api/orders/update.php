<?php
require '../../include/load.php';
checkLogin(); // Only admin allowed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    // Update order status
    $stmt = $pdo->prepare(
        "UPDATE orders SET status = ? WHERE id = ?"
    );
    $stmt->execute([$status, $order_id]);

    // Back to order details page
    redirect("../../orders/view.php?id=" . $order_id);
}
