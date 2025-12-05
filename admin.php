<?php
require_once 'config.php';
requireAdmin();

$currentUser = getCurrentUser();
$users = getUsers();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin - Kain Tenun NTT</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="admin.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
</head>
<body>
  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">
      <img src="logo2.png" alt="Logo Tenun" />
      <span>NTT Tenun - Admin</span>
    </div>
    <nav>
      <a href="index.html">Beranda</a>
      <a href="#dashboard">Dashboard</a>
      <a href="#users">Users</a>
      <a href="#settings">Pengaturan</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
  </header>

  <div class="admin-container">
    <div class="admin-header">
      <h1>Dashboard Administrator</h1>
      <p>Selamat datang, <strong><?php echo htmlspecialchars($currentUser['name']); ?></strong></p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
          <h3><?php echo count($users); ?></h3>
          <p>Total Users</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">👑</div>
        <div class="stat-info">
          <h3><?php echo count(array_filter($users, fn($u) => $u['role'] === 'admin')); ?></h3>
          <p>Admin</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">👤</div>
        <div class="stat-info">
          <h3><?php echo count(array_filter($users, fn($u) => $u['role'] === 'user')); ?></h3>
          <p>Users</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-info">
          <h3>Aktif</h3>
          <p>Status Sistem</p>
        </div>
      </div>
    </div>

    <!-- Users Management -->
    <section id="users" class="admin-section">
      <div class="section-header">
        <h2>Manajemen Users</h2>
        <button class="btn-primary" onclick="showAddUserModal()">+ Tambah User</button>
      </div>

      <div class="table-container">
        <table class="users-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Role</th>
              <th>Tanggal Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
              <td><?php echo $user['id']; ?></td>
              <td><?php echo htmlspecialchars($user['username']); ?></td>
              <td><?php echo htmlspecialchars($user['name']); ?></td>
              <td><?php echo htmlspecialchars($user['email']); ?></td>
              <td>
                <span class="role-badge role-<?php echo $user['role']; ?>">
                  <?php echo ucfirst($user['role']); ?>
                </span>
              </td>
              <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
              <td>
                <button class="btn-edit" onclick="editUser(<?php echo $user['id']; ?>)">Edit</button>
                <?php if ($user['id'] != $currentUser['id']): ?>
                  <button class="btn-delete" onclick="deleteUser(<?php echo $user['id']; ?>)">Hapus</button>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

  <!-- Add/Edit User Modal -->
  <div id="userModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2 id="modalTitle">Tambah User</h2>
      <form id="userForm" method="POST" action="admin_action.php">
        <input type="hidden" name="action" id="formAction" value="add">
        <input type="hidden" name="user_id" id="userId">
        
        <div class="form-group">
          <label for="modal_username">Username</label>
          <input type="text" id="modal_username" name="username" required>
        </div>
        
        <div class="form-group">
          <label for="modal_password">Password</label>
          <input type="password" id="modal_password" name="password" required>
          <small id="passwordHint">Kosongkan jika tidak ingin mengubah password</small>
        </div>
        
        <div class="form-group">
          <label for="modal_name">Nama Lengkap</label>
          <input type="text" id="modal_name" name="name" required>
        </div>
        
        <div class="form-group">
          <label for="modal_email">Email</label>
          <input type="email" id="modal_email" name="email" required>
        </div>
        
        <div class="form-group">
          <label for="modal_role">Role</label>
          <select id="modal_role" name="role" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        
        <div class="modal-actions">
          <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
          <button type="submit" class="btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <script src="admin.js"></script>
</body>
</html>

