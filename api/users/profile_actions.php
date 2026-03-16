<?php
require '../../include/load.php';
checkLogin();
$users_id = $_SESSION['users_id'];

// ACTION: UPDATE PROFILE
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // Image Upload
    if (!empty($_FILES['profile_img']['name'])) {
        $img_name = time() . '_' . $_FILES['profile_img']['name'];
        $target = "../../assets/uploads/users/" . $img_name;
        if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $target)) {
            $pdo->prepare("UPDATE users_new SET image=? WHERE id=?")->execute([$img_name, $users_id]);
        }
    }
    $pdo->prepare("UPDATE users_new SET name=?, email=? WHERE id=?")->execute([$name, $email, $users_id]);
    header("Location: ../../users-profile.php?msg=updated");
}

// ACTION: REMOVE IMAGE
if (isset($_POST['remove_image'])) {
    $stmt = $pdo->prepare("SELECT image FROM users_new WHERE id=?");
    $stmt->execute([$users_id]);
    $img = $stmt->fetchColumn();

    if ($img && $img != 'default-users.png') {
        @unlink("../../assets/uploads/users/" . $img);
    }

    $pdo->prepare("UPDATE users_new SET image=NULL WHERE id=?")->execute([$users_id]);
    header("Location: ../../users-profile.php?msg=removed");
}