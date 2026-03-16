<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function redirect($url) {
    header("Location: $url");
    exit;
}

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
// Fetch a setting value from database
function getSetting($key, $pdo) {
    // Column names ko 'setting_key' aur 'setting_value' ke hisaab se set karein
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    return $stmt->fetchColumn();
}

/**
 * Universal Image Upload Function
 *
 * @param array  $file   The $_FILES['input_name'] array
 * @param string $folder Subfolder inside assets/ (default: uploads)
 * @return string|false  New filename on success, false on failure
 */
function uploadImage($file, $folder = 'uploads') {

    // 1️⃣ Basic error check
    if (!isset($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // 2️⃣ Target directory
    $targetDir = __DIR__ . "/../assets/" . $folder . "/";

    // Folder exist nahi karta to create karo
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // 3️⃣ Security: real image check
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return false;
    }

    // 4️⃣ Extension validation
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($extension, $allowed)) {
        return false;
    }

    // 5️⃣ Unique filename
    $newFileName = time() . "_" . rand(1000, 9999) . "." . $extension;
    $targetFile  = $targetDir . $newFileName;

    // 6️⃣ Move file
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return $newFileName;
    }

    return false;
}
function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->usersname   = 'choudharyswati2907@gmail.com';   // 🔴 YOUR GMAIL
        $mail->Password   = 'btzy jqiz yxah brav';    // 🔴 APP PASSWORD
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('choudharyswati2907@gmail.com', 'My Shop');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
