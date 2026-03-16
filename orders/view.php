<?php
require '../include/load.php';
checkLogin();

// Order ID URL se lo
$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    redirect('index.php');
}

/*
1️⃣ Order + users info
*/
$sqlOrder = "SELECT orders.*, users.name, users.email
             FROM orders
             JOIN users ON orders.users_id = users.id
             WHERE orders.id = ?";
$stmt = $pdo->prepare($sqlOrder);
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    redirect('index.php');
}

/*
2️⃣ Order Items + Product Names
*/
$sqlItems = "SELECT order_items.*, products.name
             FROM order_items
             JOIN products ON order_items.product_id = products.id
             WHERE order_items.order_id = ?";
$stmtItems = $pdo->prepare($sqlItems);
$stmtItems->execute([$order_id]);
$items = $stmtItems->fetchAll();

include '../partials/head.php';
?>

<body>
<?php include '../partials/sidebar.php'; ?>

<div class="content">

    <a href="index.php">← Back to Orders</a>

    <h1>Order #<?= e($order['id']) ?></h1>

    <p>
        <strong>Customer:</strong>
        <?= e($order['name']) ?> (<?= e($order['email']) ?>)
    </p>

    <p>
        <strong>Date:</strong>
        <?= date('d M Y h:i A', strtotime($order['created_at'])) ?>
    </p>

    <p>
        <strong>Status:</strong>
        <?= e($order['status']) ?>
    </p>

    <h3>Items Ordered</h3>

    <table border="1" cellpadding="8" width="100%">
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price (at purchase)</th>
            <th>Subtotal</th>
        </tr>

        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= e($item['name']) ?></td>
            <td><?= e($item['quantity']) ?></td>
            <td><?= number_format($item['price'], 2) ?></td>
            <td><?= number_format($item['price'] * $item['quantity'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <h3>Update Order Status</h3>

    <form action="../api/orders/update.php" method="POST">
        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">

        <select name="status">
            <option value="Pending"   <?= $order['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Shipped"   <?= $order['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
            <option value="Delivered" <?= $order['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
            <option value="Canceled"  <?= $order['status'] == 'Canceled' ? 'selected' : '' ?>>Canceled</option>
        </select>

        <button type="submit">Update Status</button>
    </form>

</div>

</body>
