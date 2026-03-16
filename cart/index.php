<?php
require '../include/load.php';
include '../partials/head.php';

if (empty($_SESSION['cart'])) {
    echo "<h1>Your cart is empty</h1><a href='../index.php'>Go Back</a>";
    exit;
}

$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll();

$total = 0;
?>

<body>
<h1>Your Cart</h1>

<table border="1" width="100%">
<tr>
    <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th>
</tr>

<?php foreach ($products as $p): 
    $qty = $_SESSION['cart'][$p['id']];
    $sub = $p['price'] * $qty;
    $total += $sub;
?>
<tr>
    <td><?= e($p['name']) ?></td>
    <td>$<?= e($p['price']) ?></td>
    <td><?= $qty ?></td>
    <td>$<?= number_format($sub,2) ?></td>
</tr>
<?php endforeach; ?>
</table>

<h3>Total: $<?= number_format($total,2) ?></h3>

<?php if(isset($_SESSION['users_id'])): ?>
<form action="checkout.php" method="POST">
    <button>Place Order</button>
</form>
<?php else: ?>
<p>Please <a href="../sign-in.php">login</a> to checkout</p>
<?php endif; ?>
</body>
