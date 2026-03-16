<?php
require '../include/load.php';
checkLogin();
checkAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $pass = $_POST['password'];

    if (strlen($pass) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)"
            );
            $stmt->execute([$name,$email,$hashed,$role]);
            redirect('index.php');
        } catch (PDOException $e) {
            $error = "Email already exists.";
        }
    }
}

include '../partials/head.php';
?>

<body>
<?php include '../partials/sidebar.php'; ?>
<div class="content">
    <h2>Add New users</h2>
    <?php if($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>

    <form method="POST">
        Name:<br>
        <input name="name" required><br><br>

        Email:<br>
        <input type="email" name="email" required><br><br>

        Password:<br>
        <input type="password" name="password" required><br><br>

        Role:<br>
        <select name="role">
            <option value="users">Customer</option>
            <option value="admin">Admin</option>
        </select><br><br>

        <button type="submit">Save users</button>
    </form>
</div>
</body>
