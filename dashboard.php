<?php
require_once 'config/database.php';
auth();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title>Dashboard - Angkringan Ajai</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">

  <nav class="dashboard-nav">
    <div class="dashboard-nav-brand">
      <span class="brand-icon">🏮</span>
      <span>Angkringan Ajai</span>
    </div>
    <div class="dashboard-nav-menu">
      <a href="dashboard.php" class="active">
        <span class="nav-icon">📋</span>
        <span>Pesanan</span>
      </a>
      <a href="menu.php">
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
    <!-- Date Filter -->
    <div class="date-filter-bar">
      <div class="date-filter-group">
        <label for="filter-tanggal">📅 Pilih Tanggal</label>
        <div class="date-input-row">
          <input type="date" id="filter-tanggal">
          <button class="btn-today" id="btn-today">Hari Ini</button>
        </div>
      </div>
      <div class="date-info" id="date-info">
        <span class="day-name" id="day-name"></span>
        <span class="full-date" id="full-date"></span>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card stat-revenue">
        <div class="stat-icon revenue">💰</div>
        <div class="stat-body">
          <div class="stat-label" id="stat-label-revenue">Pendapatan</div>
          <div class="stat-value revenue-value" id="revenue-today">Rp 0</div>
        </div>
      </div>
      <div class="stat-card stat-orders">
        <div class="stat-icon orders">📦</div>
        <div class="stat-body">
          <div class="stat-label" id="stat-label-orders">Total Pesanan</div>
          <div class="stat-value" id="total-orders">0</div>
        </div>
      </div>
      <div class="stat-card stat-pending">
        <div class="stat-icon pending">⏳</div>
        <div class="stat-body">
          <div class="stat-label" id="stat-label-pending">Belum Bayar</div>
          <div class="stat-value" id="pending-orders">0</div>
        </div>
      </div>
    </div>

    <!-- Orders Table -->
    <div class="section-header">
      <h2>
        📋 Pesanan Masuk
        <span class="badge-count" id="order-count-badge">0</span>
      </h2>
      <span class="auto-refresh-label">
        <span class="pulse-dot"></span>
        Auto-refresh tiap 10 detik
      </span>
    </div>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th style="width:40px">No</th>
            <th style="width:120px">Nama</th>
            <th>Pesanan</th>
            <th style="width:100px">Total</th>
            <th style="width:110px">Status</th>
            <th style="width:70px">Aksi</th>
          </tr>
        </thead>
        <tbody id="orders-table-body">
          <tr>
            <td colspan="6" style="text-align:center;padding:24px;color:var(--text-muted)">Memuat data...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <script src="assets/js/script.js"></script>
</body>
</html>
