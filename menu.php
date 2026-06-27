<?php
require_once 'config/database.php';
auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $kategori = $_POST['kategori'];
  $harga = (int) $_POST['harga'];
  $foto = null;

  if (!empty($_FILES['foto']['name'])) {
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (in_array($ext, $allowed)) {
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mime = finfo_file($finfo, $_FILES['foto']['tmp_name']);
      finfo_close($finfo);
      $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
      if (in_array($mime, $allowedMime)) {
        $foto = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'assets/uploads/menu/' . $foto);
      }
    }
  }

  $stmt = $pdo->prepare("INSERT INTO menu (nama, kategori, harga, foto) VALUES (?, ?, ?, ?)");
  $stmt->execute([$nama, $kategori, $harga, $foto]);
  $success = 'Menu berhasil ditambahkan!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title>Atur Menu - Angkringan Ajai</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">

  <nav class="dashboard-nav">
    <div class="dashboard-nav-brand">
      <span class="brand-icon">🏮</span>
      <span>Angkringan Ajai</span>
    </div>
    <div class="dashboard-nav-menu">
      <a href="dashboard.php">
        <span class="nav-icon">📋</span>
        <span>Pesanan</span>
      </a>
      <a href="menu.php" class="active">
        <span class="nav-icon">🍽</span>
        <span>Menu</span>
      </a>
      <a href="qr/index.php" target="_blank">
        <span class="nav-icon">📱</span>
        <span>QR</span>
      </a>
      <a href="logout.php" class="nav-logout">
        <span class="nav-icon">🚪</span>
        <span>Keluar</span>
      </a>
    </div>
  </nav>

  <div class="dashboard-content">
    <div class="section-header">
      <h2>🍽 Atur Menu</h2>
    </div>

    <div class="menu-management">
      <!-- Form Tambah Menu -->
      <div class="menu-form-card">
        <h3>
          <span class="form-title-icon">➕</span>
          Tambah Menu Baru
        </h3>
        <?php if (isset($success)): ?>
          <div class="alert-success">
            ✅ <?= htmlspecialchars($success) ?>
          </div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="nama" placeholder="Contoh: Nasi Kucing" required>
          </div>
          <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
              <option value="makanan">🍜 Makanan</option>
              <option value="minuman">🥤 Minuman</option>
            </select>
          </div>
          <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" placeholder="Contoh: 5000" min="0" required>
          </div>
          <div class="form-group">
            <label>Foto (opsional)</label>
            <input type="file" name="foto" accept="image/*">
          </div>
          <button type="submit" name="simpan" class="btn-submit">
            <span>💾</span>
            <span>Simpan Menu</span>
          </button>
        </form>
      </div>

      <!-- Daftar Menu -->
      <div class="menu-table-card">
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th style="width:50px">Foto</th>
                <th>Nama</th>
                <th style="width:90px">Kategori</th>
                <th style="width:90px">Harga</th>
                <th style="width:70px">Aksi</th>
              </tr>
            </thead>
            <tbody id="menu-table-body">
              <tr>
                <td colspan="5" style="text-align:center;padding:24px;color:var(--text-muted)">Memuat data...</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>
</html>
