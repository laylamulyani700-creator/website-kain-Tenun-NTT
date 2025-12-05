<?php
require_once 'config.php';
requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$action = $_POST['action'] ?? '';
$users = getUsers();

if ($action === 'add') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'user';
    
    // Validation
    if (empty($username) || empty($password) || empty($name) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi!']);
        exit();
    }
    
    // Check if username exists
    foreach ($users as $u) {
        if ($u['username'] === $username) {
            echo json_encode(['success' => false, 'message' => 'Username sudah digunakan!']);
            exit();
        }
    }
    
    // Create new user
    $newId = count($users) > 0 ? max(array_column($users, 'id')) + 1 : 1;
    $newUser = [
        'id' => $newId,
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'name' => $name,
        'email' => $email,
        'role' => $role,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $users[] = $newUser;
    saveUsers($users);
    
    echo json_encode(['success' => true, 'message' => 'User berhasil ditambahkan!']);
    
} elseif ($action === 'edit') {
    $userId = intval($_POST['user_id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'user';
    
    // Find user
    $userIndex = -1;
    foreach ($users as $index => $u) {
        if ($u['id'] === $userId) {
            $userIndex = $index;
            break;
        }
    }
    
    if ($userIndex === -1) {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan!']);
        exit();
    }
    
    // Check if username is taken by another user
    foreach ($users as $index => $u) {
        if ($u['username'] === $username && $u['id'] !== $userId) {
            echo json_encode(['success' => false, 'message' => 'Username sudah digunakan!']);
            exit();
        }
    }
    
    // Update user
    $users[$userIndex]['username'] = $username;
    $users[$userIndex]['name'] = $name;
    $users[$userIndex]['email'] = $email;
    $users[$userIndex]['role'] = $role;
    
    // Update password only if provided
    if (!empty($password)) {
        $users[$userIndex]['password'] = password_hash($password, PASSWORD_DEFAULT);
    }
    
    saveUsers($users);
    
    echo json_encode(['success' => true, 'message' => 'User berhasil diupdate!']);
    
} elseif ($action === 'delete') {
    $userId = intval($_POST['user_id'] ?? 0);
    
    // Prevent deleting yourself
    if ($userId === $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'Tidak dapat menghapus akun sendiri!']);
        exit();
    }
    
    // Find and remove user
    $users = array_filter($users, function($u) use ($userId) {
        return $u['id'] !== $userId;
    });
    
    $users = array_values($users); // Re-index array
    saveUsers($users);
    
    echo json_encode(['success' => true, 'message' => 'User berhasil dihapus!']);
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>

