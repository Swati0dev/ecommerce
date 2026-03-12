<?php

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        redirect('sign-in.php');
        exit;
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function login($email, $password, $pdo) {

    $email = trim($email);
    $password = trim($password);

    $stmt = $pdo->prepare("SELECT * FROM users_new WHERE LOWER(email) = LOWER(?) LIMIT 1");
    $stmt->execute([$email]);

    // ✅ FETCH ONLY ONCE
    $user = $stmt->fetch();

    if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'] ?? 'user';

        return true;
    }

    return false;
}

function checkAdmin() {
    if (
        !isset($_SESSION['user_role']) ||
        $_SESSION['user_role'] !== 'admin'
    ) {
        redirect('dashboard.php');
        exit;
    }
}