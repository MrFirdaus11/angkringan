<?php
require_once '../config/database.php';

$all = isset($_GET['all']);
$kategori = $_GET['kategori'] ?? '';

if ($all) {
  $stmt = $pdo->query("SELECT * FROM menu ORDER BY kategori, nama");
} elseif ($kategori && in_array($kategori, ['makanan', 'minuman'])) {
  $stmt = $pdo->prepare("SELECT * FROM menu WHERE kategori = ? ORDER BY nama");
  $stmt->execute([$kategori]);
} else {
  $stmt = $pdo->query("SELECT * FROM menu ORDER BY kategori, nama");
}

$menu = $stmt->fetchAll();
header('Content-Type: application/json');
echo json_encode($menu);
