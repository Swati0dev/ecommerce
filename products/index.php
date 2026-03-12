<?php
require '../include/load.php';
checkLogin();
checkAdmin();

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();



include '../partials/head.php';
?>

<body>
<?php include '../partials/sidebar.php'; ?>

<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Manage Products</h1>
        <a href="add.php" style="background: green; color: white; padding: 10px; text-decoration: none;">
            + Add Product
        </a>
    </div>

    <table border="1" cellpadding="10" cellspacing="0" width="100%" style="margin-top: 20px;">
        <thead>
            <tr style="background: #eee;">
                <th>ID</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= e($product['id']) ?></td>
                    <td><?= e($product['name']) ?></td>
                    <td><?= number_format($product['price'], 2) ?></td>
                    <td>
                        <?php if (!empty($product['image'])): ?>
                            <img src="../assets/uploads/<?= e($product['image']) ?>" width="50">
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $product['id'] ?>">Edit</a>
                        |
                        <a href="/ecommerce/api/products/delete.php?id=<?= $product['id'] ?>"
                                onclick="return confirm('Delete this product?')">
                                Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
</div>

<script src="../assets/js/app.js"></script>
</body>
</html>
