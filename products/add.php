<?php
require '../include/load.php';
checkLogin();
checkAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // ✅ Centralized image upload (Module 3 rule)
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $image = uploadImage($_FILES['image'], 'uploads');

        if ($image === false) {
            die('Image upload failed. Please upload a valid image.');
        }
    }

   $stmt = $pdo->prepare(
    "INSERT INTO products (name, description, price, image)
     VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$name, $description, $price, $image]);

    redirect('index.php');
}

include '../partials/head.php';
?>

<body>
<?php include '../partials/sidebar.php'; ?>

<div class="content">
    <h2>Add Product</h2>

    <form method="POST" enctype="multipart/form-data">
        Name:<br>
        <input name="name" required><br><br>
        Description:<br>
        <textarea name="description" required></textarea><br><br>

        Price:<br>
        <input type="number" name="price" required><br><br>

        Image:<br>
        <input type="file" name="image" accept="image/*"><br><br>

        <button>Add Product</button>
    </form>
</div>
</body>
