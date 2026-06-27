<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['admin'])) {
  header('Location: dashboard.php');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->execute([$username]);
  $user = $stmt->fetch();

  if ($user) {
    $valid = false;
    if (password_verify($password, $user['password'])) {
      $valid = true;
    } elseif (md5($password) === $user['password']) {
      $valid = true;
      $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
      $stmt->execute([password_hash($password, PASSWORD_BCRYPT), $user['id']]);
    }
    if ($valid) {
      session_regenerate_id(true);
      $_SESSION['admin'] = $user['username'];
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
      header('Location: dashboard.php');
      exit;
    }
  }
  $error = 'Username atau password salah!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Angkringan Ajai</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
  <div class="login-bg-shapes">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
  </div>
  <div class="login-card">
    <div class="login-icon">🏮</div>
    <h1>Angkringan Ajai</h1>
    <p>Dashboard Penjual</p>

    <div class="login-error <?= $error ? 'show' : '' ?>" id="login-error">
      <?= $error ? htmlspecialchars($error) : '' ?>
    </div>

    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <div class="input-with-icon">
          <span class="form-icon">👤</span>
          <input type="text" name="username" placeholder="Masukkan username" required>
        </div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-with-icon">
          <span class="form-icon">🔒</span>
          <input type="password" name="password" placeholder="Masukkan password" required>
        </div>
      </div>
      <button type="submit" class="btn-login">
        <span>Masuk</span>
        <span class="btn-arrow">→</span>
      </button>
    </form>
  </div>
</body>
</html>
