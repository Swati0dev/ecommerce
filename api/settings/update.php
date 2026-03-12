<?php
require '../../include/load.php';
checkLogin(); // Security: only admin can update settings

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Helper function: insert or update setting
    function updateKey($key, $value, $pdo) {
        $sql = "INSERT INTO settings (setting_key, setting_value)
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE setting_value = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$key, $value, $value]);
    }

    // 1️⃣ Save text-based settings
    updateKey('site_title', $_POST['site_title'], $pdo);
    updateKey('contact_email', $_POST['contact_email'], $pdo);
    updateKey('footer_text', $_POST['footer_text'], $pdo);

    // 2️⃣ Handle logo upload
    if (!empty($_FILES['site_logo']['name'])) {

        $targetDir = "../../assets/uploads/";

        // uploads folder exist nahi karta to create karo
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = "logo_" . time() . ".png";
        $targetFile = $targetDir . $fileName;

        if (!empty($_FILES['site_logo']['name'])) {

            $logoName = uploadImage($_FILES['site_logo'], 'uploads');

            if ($logoName) {
                updateKey('site_logo', $logoName, $pdo);
            }
        }

    }

    // 3️⃣ Back to settings page
    redirect('../../settings/index.php');
}
