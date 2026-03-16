<?php
require '../include/load.php';
checkLogin();
checkAdmin();

// Fetch all users_new
$stmt = $pdo->query("SELECT * FROM users_new ORDER BY created_at DESC");
$users_new = $stmt->fetchAll();

include '../partials/head.php';
?>

<body>
<?php include '../partials/sidebar.php'; ?>

<div class="content">
    <div style="display:flex; justify-content:space-between;">
        <h1>Manage users_new</h1>
        <a href="add.php">+ Add New users</a>
    </div>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($users_new as $u): ?>
        <tr>
            <td><?= e($u['id']) ?></td>
            <td><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['role']) ?></td>
            <td>
                <a href="edit.php?id=<?= $u['id'] ?>">Edit</a> |
                <a href="#" onclick="deleteItem(<?= $u['id'] ?>,'users_new')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<script src="../assets/js/app.js"></script>
</body>
</html>
