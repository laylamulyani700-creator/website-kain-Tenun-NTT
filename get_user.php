<?php
require_once 'config.php';
requireAdmin();

header('Content-Type: application/json');

$userId = intval($_GET['id'] ?? 0);

if ($userId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit();
}

$users = getUsers();
$user = null;

foreach ($users as $u) {
    if ($u['id'] === $userId) {
        $user = $u;
        // Remove password from response
        unset($user['password']);
        break;
    }
}

if ($user) {
    echo json_encode($user);
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}
?>

