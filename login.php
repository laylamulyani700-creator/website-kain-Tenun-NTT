<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    
    if (empty($username) || empty($password) || empty($role)) {
        $error = 'Harap lengkapi semua field!';
    } else {
        $users = getUsers();
        $user = null;
        
        foreach ($users as $u) {
            if ($u['username'] === $username && $u['role'] === $role) {
                if (password_verify($password, $u['password'])) {
                    $user = $u;
                    break;
                }
            }
        }
        
        if ($user) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect based on role
            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: user.php');
            }
            exit();
        } else {
            $error = 'Username, password, atau role tidak sesuai!';
        }
    }
}

// If already logged in, redirect
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin.php');
    } else {
        header('Location: user.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Kain Tenun NTT</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="login.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <div class="login-header">
        <img src="logo2.png" alt="Logo" class="login-logo" />
        <h1>Selamat Datang</h1>
        <p>Masuk ke akun Anda</p>
      </div>
      
      <form method="POST" action="login.php" class="login-form">
        <?php if ($error): ?>
          <div class="error-message show"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required autocomplete="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" />
        </div>
        
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required autocomplete="current-password" />
        </div>
        
        <div class="form-group">
          <label for="role">Masuk Sebagai</label>
          <select id="role" name="role" required>
            <option value="">Pilih Role</option>
            <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
            <option value="user" <?php echo (isset($_POST['role']) && $_POST['role'] === 'user') ? 'selected' : ''; ?>>User</option>
          </select>
        </div>
        
        <button type="submit" class="btn-login-submit">Masuk</button>
        
        <div class="login-footer">
          <p><a href="index.html">Kembali ke Beranda</a></p>
        </div>
      </form>
      
     
      
    </div>
  </div>
</body>
</html>

