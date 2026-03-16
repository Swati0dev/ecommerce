<?php

function checkLogin() {
    if (!isset($_SESSION['users_id'])) {
        redirect('sign-in.php');
        exit;
    }
}

function isLoggedIn() {
    return isset($_SESSION['users_id']);
}

function login($email, $password, $pdo) {

    $email = trim($email);
    $password = trim($password);

    $stmt = $pdo->prepare("SELECT * FROM users_new WHERE LOWER(email) = LOWER(?) LIMIT 1");
    $stmt->execute([$email]);

    // ✅ FETCH ONLY ONCE
    $users = $stmt->fetch();

    if ($users && !empty($users['password']) && password_verify($password, $users['password'])) {

        session_regenerate_id(true);

        $_SESSION['users_id']   = $users['id'];
        $_SESSION['users_name'] = $users['name'];
        $_SESSION['users_email'] = $users['email'];
        $_SESSION['users_role'] = $users['role'] ?? 'users';

        return true;
    }

    return false;
}

function checkAdmin() {
    if (
        !isset($_SESSION['users_role']) ||
        $_SESSION['users_role'] !== 'admin'
    ) {
        redirect('dashboard.php');
        exit;
    }
}