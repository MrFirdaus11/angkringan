<?php
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$path = str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'])));
$url = rtrim($protocol . '://' . $host . $path, '/') . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QR Code - Angkringan Ajai</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .qr-page {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding: 20px;
      text-align: center;
    }
    .qr-card {
      background: white;
      border-radius: var(--radius);
      padding: 40px;
      box-shadow: var(--shadow-lg);
      max-width: 400px;
      width: 100%;
    }
    .qr-card h1 {
      font-size: 22px;
      font-weight: 700;
      margin-bottom: 4px;
    }
    .qr-card p {
      font-size: 13px;
      color: var(--text-muted);
      margin-bottom: 24px;
    }
    .qr-img {
      width: 280px;
      height: 280px;
      margin: 0 auto;
      display: block;
      border-radius: var(--radius-sm);
    }
    .qr-url {
      font-size: 12px;
      color: var(--text-muted);
      margin-top: 16px;
      word-break: break-all;
      background: var(--bg);
      padding: 8px 12px;
      border-radius: var(--radius-sm);
    }
    .btn-cetak {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-top: 20px;
      padding: 12px 28px;
      border: none;
      border-radius: var(--radius-sm);
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      font-size: 14px;
      font-weight: 600;
      font-family: 'Poppins', sans-serif;
      cursor: pointer;
      transition: all 0.3s;
      text-decoration: none;
    }
    .btn-cetak:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 16px rgba(211, 84, 0, 0.3);
    }
    @media print {
      .no-print { display: none; }
      .qr-card { box-shadow: none; padding: 20px; }
    }
  </style>
</head>
<body class="qr-page" style="background:var(--bg)">
  <div class="qr-card">
    <div style="font-size:48px;margin-bottom:8px">🏮</div>
    <h1>Angkringan Ajai</h1>
    <p>Scan QR untuk pesan online</p>

    <img src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=<?= rawurlencode($url) ?>"
         alt="QR Code"
         class="qr-img"
         id="qr-img"
         onerror="this.parentElement.innerHTML+='<div style=\'color:#FF5252;margin-top:12px;font-size:13px\'>Gagal memuat QR. Coba refresh halaman.</div>'">

    <div class="qr-url"><?= htmlspecialchars($url) ?></div>

    <button class="btn-cetak no-print" onclick="window.print()">
      🖨 Cetak QR
    </button>
  </div>
</body>
</html>
