<?php
require_once 'config.php';
requireLogin();

$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard User - Kain Tenun NTT</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="user.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
</head>
<body>
  <!-- Navbar -->
  <header class="navbar">
    <div class="logo">
      <img src="logo2.png" alt="Logo Tenun" />
      <span>NTT Tenun</span>
    </div>
    <nav>
      <a href="index.html">Beranda</a>
      <a href="#profile">Profil</a>
      <a href="#koleksi">Koleksi</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
  </header>

  <div class="user-container">
    <div class="user-header">
      <div class="user-avatar">
        <div class="avatar-circle">
          <?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?>
        </div>
      </div>
      <div class="user-info">
        <h1>Selamat Datang, <?php echo htmlspecialchars($currentUser['name']); ?>!</h1>
        <p>Username: <?php echo htmlspecialchars($currentUser['username']); ?></p>
        <p>Email: <?php echo htmlspecialchars($currentUser['email']); ?></p>
      </div>
    </div>

    <!-- Profile Section -->
    <section id="profile" class="user-section">
      <h2>Profil Saya</h2>
      <div class="profile-card">
        <div class="profile-item">
          <strong>Nama Lengkap:</strong>
          <span><?php echo htmlspecialchars($currentUser['name']); ?></span>
        </div>
        <div class="profile-item">
          <strong>Username:</strong>
          <span><?php echo htmlspecialchars($currentUser['username']); ?></span>
        </div>
        <div class="profile-item">
          <strong>Email:</strong>
          <span><?php echo htmlspecialchars($currentUser['email']); ?></span>
        </div>
        <div class="profile-item">
          <strong>Role:</strong>
          <span class="role-badge role-<?php echo $currentUser['role']; ?>">
            <?php echo ucfirst($currentUser['role']); ?>
          </span>
        </div>
      </div>
    </section>

    <!-- Koleksi Section -->
    <section id="koleksi" class="user-section">
      <h2>Koleksi Kain Tenun</h2>
      <p class="section-description">Jelajahi koleksi kain tenun NTT yang indah dan penuh makna</p>
      
      <div class="koleksi-grid">
        <div class="koleksi-item">
          <img src="kain-sumba.png" alt="Kain Sumba" />
          <h3>Kain Sumba</h3>
          <a href="kain-sumba.html" class="btn-view">Lihat Detail</a>
        </div>
        <div class="koleksi-item">
          <img src="kain rote.jpeg" alt="Kain Rote" />
          <h3>Kain Rote</h3>
          <a href="kain_Rote.html" class="btn-view">Lihat Detail</a>
        </div>
        <div class="koleksi-item">
          <img src="kain ende.jpg" alt="Kain Ende" />
          <h3>Kain Ende</h3>
          <a href="kain_ende.html" class="btn-view">Lihat Detail</a>
        </div>
        <div class="koleksi-item">
          <img src="kain-flotim.jpg" alt="Kain Flotim" />
          <h3>Kain Flotim</h3>
          <a href="kain_flotim.html" class="btn-view">Lihat Detail</a>
        </div>
        <div class="koleksi-item">
          <img src="kain ngada.jpg" alt="Kain Ngada" />
          <h3>Kain Ngada</h3>
          <a href="kain_ngada.html" class="btn-view">Lihat Detail</a>
        </div>
        <div class="koleksi-item">
          <img src="kain-manggarai.jpg" alt="Kain Manggarai" />
          <h3>Kain Manggarai</h3>
          <a href="kain_manggarai.html" class="btn-view">Lihat Detail</a>
        </div>
      </div>
    </section>

    <!-- Quick Links -->
    <section class="user-section">
      <h2>Tautan Cepat</h2>
      <div class="quick-links">
        <a href="index.html#motif" class="quick-link-card">
          <div class="link-icon">🎨</div>
          <h3>Motif Kain</h3>
          <p>Lihat berbagai motif tradisional</p>
        </a>
        <a href="index.html#koleksi" class="quick-link-card">
          <div class="link-icon">📸</div>
          <h3>Galeri Foto</h3>
          <p>Koleksi foto kain tenun</p>
        </a>
        <a href="index.html#kontak" class="quick-link-card">
          <div class="link-icon">📞</div>
          <h3>Kontak Kami</h3>
          <p>Hubungi kami untuk informasi</p>
        </a>
      </div>
    </section>
  </div>
</body>
</html>

