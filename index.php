<?php
require 'include/load.php';
include 'partials/header.php';

// --- Logic wahi purana hai ---
$limit = 12;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search = $_GET['q'] ?? '';

if ($search) {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name LIKE ?");
    $countStmt->execute(["%$search%"]);
} else {
    $countStmt = $pdo->query("SELECT COUNT(*) FROM products");
}
$total_items = $countStmt->fetchColumn();
$total_pages = ceil($total_items / $limit);

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->bindValue(3, $offset, PDO::PARAM_INT);
} else {
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
}
$stmt->execute();
$products = $stmt->fetchAll();
?>

<style>
    /* Grid & Card Styling */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 30px;
        padding: 40px;
        max-width: 1440px;
        margin: 0 auto;
    }
    @media (min-width: 640px) { .product-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .product-grid { grid-template-columns: repeat(3, 1fr); } }

    .product-card {
        background: white;
        border: 1px solid #f0f0f0;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
    }
    .product-card:hover { box-shadow: 0 15px 30px rgba(0,0,0,0.1); }

    .image-box {
        width: 100%;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        background: #f7f7f7;
    }
    .image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    .product-card:hover img { transform: scale(1.05); }

    .product-info {
        padding: 15px;
        text-align: center;
    }
    .product-info h3 {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        margin: 5px 0;
        color: #282c3f;
    }
    .product-info p {
        font-size: 12px;
        color: #535766;
        margin-bottom: 8px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .price {
        font-size: 16px;
        font-weight: 700;
        color: #282c3f;
        margin-bottom: 15px;
        display: block;
    }
    .add-btn {
        background: #ff3f6c;
        color: white;
        border: none;
        padding: 12px;
        width: 100%;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        letter-spacing: 1px;
    }
    .add-btn:hover { background: #e83661; }
</style>

<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <div class="image-box">
                <img src="assets/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="product-info">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <span class="price">Rs. <?= number_format($product['price']) ?></span>
                
                <button onclick="addToBag(<?= $product['id'] ?>)" class="add-btn">
                    ADD TO BAG
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="pagination" style="text-align:center; margin-bottom: 50px;">
    <?php if ($page > 1): ?>
        <a href="index.php?page=<?= $page - 1 ?><?= $search ? '&q=' . urlencode($search) : '' ?>" style="padding: 8px 15px; border: 1px solid #ddd; text-decoration: none; color: #333; border-radius: 4px;">Prev</a>
    <?php endif; ?>
    <span style="margin: 0 15px; font-weight: bold;">Page <?= $page ?> / <?= $total_pages ?></span>
    <?php if ($page < $total_pages): ?>
        <a href="index.php?page=<?= $page + 1 ?><?= $search ? '&q=' . urlencode($search) : '' ?>" style="padding: 8px 15px; border: 1px solid #ddd; text-decoration: none; color: #333; border-radius: 4px;">Next</a>
    <?php endif; ?>
</div>

<script>
function addToBag(productId) {
    // API call using Fetch
    fetch('api/cart/add.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Product added to bag successfully!');
            // Header mein cart count update karne ke liye page reload
            location.reload(); 
        } else {
            alert('Something went wrong. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Could not connect to the server.');
    });
}
</script>

</body>
</html>