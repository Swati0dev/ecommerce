<?php
require '../../include/load.php';
header('Content-Type: application/json');

checkLogin();
checkAdmin();

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;

if (!$id) {
    echo json_encode(['status'=>'error','message'=>'No ID']);
    exit;
}

if ($id == $_SESSION['users_id']) {
    echo json_encode(['status'=>'error','message'=>'You cannot delete yourself']);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM users_new WHERE id = ?");
$stmt->execute([$id]);

echo json_encode(['status'=>'success']);
