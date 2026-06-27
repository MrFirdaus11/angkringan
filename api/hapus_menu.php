<?php
require_once '../config/database.php';
auth_api();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['success' => false, 'error' => 'Method not allowed']);
  exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = (int) ($input['id'] ?? 0);

if (!$id) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'ID tidak valid']);
  exit;
}

// Cek apakah menu dipakai di pesanan
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM detail_pesanan WHERE menu_id = ?");
$stmt->execute([$id]);
$used = $stmt->fetch()['total'];

if ($used > 0) {
  echo json_encode(['success' => false, 'error' => 'Menu sedang digunakan di pesanan, tidak bisa dihapus']);
  exit;
}

// Hapus foto jika ada
$stmt = $pdo->prepare("SELECT foto FROM menu WHERE id = ?");
$stmt->execute([$id]);
$menu = $stmt->fetch();
if ($menu && $menu['foto'] && file_exists('../assets/uploads/menu/' . basename($menu['foto']))) {
  unlink('../assets/uploads/menu/' . basename($menu['foto']));
}

$stmt = $pdo->prepare("DELETE FROM menu WHERE id = ?");
$stmt->execute([$id]);

echo json_encode(['success' => true]);
