<?php require_once 'config/database.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="description" content="Angkringan Ajai - Pesan makanan & minuman khas angkringan secara online. Nasi kucing, sate, es teh, kopi, dan lainnya.">
  <title>Angkringan Ajai - Pesan Online</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="customer-page">

  <header class="hero">
    <div class="hero-particles">
      <span></span><span></span><span></span><span></span><span></span>
      <span></span><span></span><span></span><span></span><span></span>
    </div>
    <div class="hero-content">
      <div class="hero-icon">🏮</div>
      <h1>Angkringan Ajai</h1>
      <p>Pesan makanan & minuman, langsung dibuatkan!</p>
    </div>
  </header>

  <div class="nama-section">
    <div class="nama-card">
      <label>Atas Nama</label>
      <div class="nama-input-wrapper">
        <span class="input-icon">👤</span>
        <input type="text" id="nama_pemesan" placeholder="Masukkan nama kamu..." autocomplete="off">
      </div>
    </div>
  </div>

  <div class="kategori-tabs">
    <button class="tab active" data-kategori="semua">
      <span class="tab-icon">🍽</span>
      <span>Semua</span>
    </button>
    <button class="tab" data-kategori="makanan">
      <span class="tab-icon">🍜</span>
      <span>Makanan</span>
    </button>
    <button class="tab" data-kategori="minuman">
      <span class="tab-icon">🥤</span>
      <span>Minuman</span>
    </button>
  </div>

  <div class="menu-grid" id="menu-grid"></div>

  <!-- Floating Cart -->
  <div class="floating-cart" id="floating-cart">
    <div class="cart-handle"></div>
    <div class="cart-header">
      <div class="cart-header-left">
        <span class="cart-icon-wrapper">🛒</span>
        <span>Pesanan Saya</span>
      </div>
      <span class="cart-count" id="cart-count">0</span>
    </div>
    <div class="cart-items" id="cart-items">
      <p class="cart-empty">Belum ada pesanan</p>
    </div>
    <div class="cart-footer">
      <div class="cart-total-row">
        <span class="cart-total-label">Total Pembayaran</span>
        <span class="cart-total-value" id="cart-total">Rp 0</span>
      </div>
      <button class="btn-pesan" id="btn-pesan" disabled>
        <span class="btn-pesan-icon">🚀</span>
        <span>Pesan Sekarang</span>
      </button>
    </div>
  </div>

  <div class="cart-overlay" id="cart-overlay"></div>

  <!-- Toast -->
  <div class="toast" id="toast"></div>

  <script src="assets/js/script.js"></script>
</body>
</html>
