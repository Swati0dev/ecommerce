<?php
require 'include/load.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (login($email, $password, $pdo)) {
        redirect('index.php');
        exit;
    } else {
        $error = "Invalid login credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign In</title>
</head>
<body>

<h2>Sign In</h2>

<?php if (!empty($error)): ?>
    <p style="color:red"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="email" name="email" required placeholder="Email">
    <br><br>
    <input type="password" name="password" required placeholder="Password">
    <br><br>
    <button type="submit">Login</button>
</form>

</body>
</html>