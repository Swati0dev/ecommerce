<?php
// require 'include/load.php';
// include 'partials/header.php';
// echo "HEADER OK";
// exit;



require 'include/load.php';
include 'partials/header.php';


// ===============================
// SEARCH + PAGINATION (PHASE 7)
// ===============================

$limit = 12;

$page = isset($_GET['page']) && is_numeric($_GET['page'])
    ? (int)$_GET['page']
    : 1;

$offset = ($page - 1) * $limit;

$search = $_GET['q'] ?? '';

// 1. TOTAL COUNT
if ($search) {
    $countStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM products WHERE name LIKE ?"
    );
    $countStmt->execute(["%$search%"]);
} else {
    $countStmt = $pdo->query("SELECT COUNT(*) FROM products");
}

$total_items = $countStmt->fetchColumn();
$total_pages = ceil($total_items / $limit);

// 2. FETCH PRODUCTS WITH LIMIT/OFFSET
if ($search) {
    $stmt = $pdo->prepare(
        "SELECT * FROM products
         WHERE name LIKE ?
         ORDER BY created_at DESC
         LIMIT ? OFFSET ?"
    );
    $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->bindValue(3, $offset, PDO::PARAM_INT);
} else {
    $stmt = $pdo->prepare(
        "SELECT * FROM products
         ORDER BY created_at DESC
         LIMIT ? OFFSET ?"
    );
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
}

$stmt->execute();
$products = $stmt->fetchAll();


include 'partials/head.php';

?>

<nav style="background:#333;color:white;padding:10px;display:flex;justify-content:space-between;">
    <a href="index.php" style="color:white;font-weight:bold;">MY SHOP</a>
    <div>
        <a href="cart/index.php" style="color:white;">
            Cart (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)
        </a>

        <?php if(isset($_SESSION['users_id'])): ?>
            <?php 
                // Yahan hum decide kar rahe hain ki link kahan jayega
                // Agar role 'admin' hai toh dashboard.php, warna users-profile.php
                $dashboardPath = ($_SESSION['users_role'] === 'admin') ? 'dashboard.php' : 'users-profile.php';
            ?>
            <a href="<?= $dashboardPath ?>" style="color:yellow;margin-left:10px;">Dashboard</a>
            
            <a href="logout.php" style="color:red;margin-left:10px; font-size:12px;">Logout</a>
            
        <?php else: ?>
            <a href="sign-in.php" style="color:white;margin-left:10px;">Login</a>
        <?php endif; ?>
    </div>
</nav>
<form action="index.php" method="GET" class="search-bar">
    <input 
        type="text" 
        name="q" 
        placeholder="Search products..."
        value="<?= e($_GET['q'] ?? '') ?>"
    >

    <button type="submit">Search</button>

    <?php if (isset($_GET['q'])): ?>
        <a href="index.php" style="color:red; margin-left:10px;">Clear</a>
    <?php endif; ?>
</form>


<div style="display:flex;flex-wrap:wrap;gap:20px;padding:20px;">
<!-- <?php echo "INDEX PAGE WORKING"; ?> -->

<?php foreach ($products as $product): ?>

    <div class="product-card">

        <img src="assets/uploads/<?= e($product['image']) ?>" alt="">

        <h3><?= e($product['name']) ?></h3>

        <p><?= e($product['description']) ?></p>

        <strong>$<?= number_format($product['price'], 2) ?></strong>

        <form method="POST" action="cart/add.php">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button>Add to Cart</button>
        </form>

    </div>

<?php endforeach; ?>

</div>
<div class="pagination" style="text-align:center;margin:20px;">

    <?php if ($page > 1): ?>
        <a href="index.php?page=<?= $page - 1 ?><?= $search ? '&q=' . urlencode($search) : '' ?>">
            Previous
        </a>
    <?php endif; ?>

    <span style="margin:0 10px;">
        Page <?= $page ?> of <?= $total_pages ?>
    </span>

    <?php if ($page < $total_pages): ?>
        <a href="index.php?page=<?= $page + 1 ?><?= $search ? '&q=' . urlencode($search) : '' ?>">
            Next
        </a>
    <?php endif; ?>

</div>


<script>
function addToCart(id){
    fetch('api/cart/add.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({id:id})
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            alert('Added to cart');
            location.reload();
        }
    });
}
</script>
</body>
