<?php
require '../include/load.php';
checkLogin();
checkAdmin();

$id = $_GET['id'] ?? null;
if (!$id) redirect('index.php');

$stmt = $pdo->prepare("SELECT * FROM users_new WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) die("User not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    if (!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET name=?,email=?,role=?,password=? WHERE id=?";
        $params = [$name,$email,$role,$pass,$id];
    } else {
        $sql = "UPDATE users SET name=?,email=?,role=? WHERE id=?";
        $params = [$name,$email,$role,$id];
    }

    $pdo->prepare($sql)->execute($params);
    redirect('index.php');
}

include '../partials/head.php';
?>

<body>
<?php include '../partials/sidebar.php'; ?>
<div class="content">
    <h2>Edit User</h2>
    <form method="POST">
        Name:<br>
        <input name="name" value="<?= e($user['name']) ?>"><br><br>

        Email:<br>
        <input name="email" value="<?= e($user['email']) ?>"><br><br>

        New Password:<br>
        <input type="password" name="password"><br><br>

        Role:<br>
        <select name="role">
            <option value="user" <?= $user['role']=='user'?'selected':'' ?>>Customer</option>
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        </select><br><br>

        <button>Update</button>
    </form>
</div>
</body>
