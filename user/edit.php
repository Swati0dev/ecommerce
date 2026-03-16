<?php
require '../include/load.php';
checkLogin();
checkAdmin();

$id = $_GET['id'] ?? null;
if (!$id) redirect('index.php');

$stmt = $pdo->prepare("SELECT * FROM users_new WHERE id=?");
$stmt->execute([$id]);
$users = $stmt->fetch();
if (!$users) die("users not found");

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
    <h2>Edit users</h2>
    <form method="POST">
        Name:<br>
        <input name="name" value="<?= e($users['name']) ?>"><br><br>

        Email:<br>
        <input name="email" value="<?= e($users['email']) ?>"><br><br>

        New Password:<br>
        <input type="password" name="password"><br><br>

        Role:<br>
        <select name="role">
            <option value="users" <?= $users['role']=='users'?'selected':'' ?>>Customer</option>
            <option value="admin" <?= $users['role']=='admin'?'selected':'' ?>>Admin</option>
        </select><br><br>

        <button>Update</button>
    </form>
</div>
</body>
