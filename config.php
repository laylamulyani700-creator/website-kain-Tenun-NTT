<?php
// Configuration file
session_start();

// Database file path
define('USERS_FILE', __DIR__ . '/data/users.json');
define('DATA_DIR', __DIR__ . '/data');

// Create data directory if it doesn't exist
if (!file_exists(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}

// Initialize default users if file doesn't exist
function initializeUsers() {
    if (!file_exists(USERS_FILE)) {
        $defaultUsers = [
            [
                'id' => 1,
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'name' => 'Administrator',
                'email' => 'admin@ntttenun.com',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => 2,
                'username' => 'user',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'role' => 'user',
                'name' => 'User',
                'email' => 'user@ntttenun.com',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        file_put_contents(USERS_FILE, json_encode($defaultUsers, JSON_PRETTY_PRINT));
    }
}

// Get all users
function getUsers() {
    if (!file_exists(USERS_FILE)) {
        initializeUsers();
    }
    $data = file_get_contents(USERS_FILE);
    return json_decode($data, true) ?: [];
}

// Save users
function saveUsers($users) {
    file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT));
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

// Check if user is admin
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Get current user
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'name' => $_SESSION['name'] ?? '',
        'email' => $_SESSION['email'] ?? '',
        'role' => $_SESSION['role'] ?? 'user'
    ];
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Require admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: user.php');
        exit();
    }
}

// Initialize on include
initializeUsers();
?>

