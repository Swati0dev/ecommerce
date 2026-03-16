<?php
require '../include/load.php';
checkLogin();

// Orders + users JOIN
$sql = "SELECT orders.*, users.name AS customer_name
        FROM orders
        JOIN users ON orders.users_id = users.id
        ORDER BY orders.created_at DESC";

$stmt = $pdo->query($sql);
$orders = $stmt->fetchAll();

include '../partials/head.php';
?>

<body>
<?php include '../partials/sidebar.php'; ?>

<div class="content">
    <h1>Order Management</h1>

    <table border="1" cellpadding="10" width="100%">
        <tr style="background:#eee;">
            <th>Order ID</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Total</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php foreach ($orders as $order): ?>
        <tr>
            <td>#<?= e($order['id']) ?></td>
            <td><?= e($order['customer_name']) ?></td>
            <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
            <td><?= number_format($order['total_amount'], 2) ?></td>
            <td><?= e($order['status']) ?></td>
            <td>
                <a href="view.php?id=<?= $order['id'] ?>">View</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
