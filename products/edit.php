<?php
require '../include/load.php';
checkLogin();
checkAdmin();

$id = $_GET['id'] ?? null;
if (!$id) redirect('index.php');

// Fetch product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) die("Product not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $price = $_POST['price'];

    // Default: keep old image
    $imagePath = $product['image'];

    // If new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $imagePath = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../assets/uploads/" . $imagePath
        );
    }

    // UPDATE query (correct column name)
    $stmt = $pdo->prepare(
        "UPDATE products SET name=?, price=?, image=? WHERE id=?"
    );
    $stmt->execute([$name, $price, $imagePath, $id]);

    redirect('index.php');
}

include '../partials/head.php';
?>

<body>
<?php include '../partials/sidebar.php'; ?>
<div class="content">
    <h2>Edit Product</h2>

    <form method="POST" enctype="multipart/form-data">
        Name:<br>
        <input name="name" value="<?= e($product['name']) ?>" required><br><br>

        Price:<br>
        <input type="number" name="price" value="<?= e($product['price']) ?>" required><br><br>

        Change Image (optional):<br>
        <input type="file" name="image"><br><br>

        <button>Update Product</button>
    </form>
</div>
</body>
