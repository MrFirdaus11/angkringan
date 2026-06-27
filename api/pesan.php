<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['success' => false, 'error' => 'Method not allowed']);
  exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$nama_pemesan = trim($input['nama_pemesan'] ?? '');
$items = $input['items'] ?? [];

if (!$nama_pemesan || empty($items)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'Nama dan pesanan harus diisi']);
  exit;
}

try {
  $pdo->beginTransaction();

  // Hitung total
  $total = 0;
  foreach ($items as $item) {
    $stmt = $pdo->prepare("SELECT harga FROM menu WHERE id = ?");
    $stmt->execute([$item['menu_id']]);
    $menu = $stmt->fetch();
    if (!$menu) {
      throw new Exception('Menu tidak ditemukan');
    }
    $total += $menu['harga'] * $item['qty'];
  }

  // Simpan pesanan
  $stmt = $pdo->prepare("INSERT INTO pesanan (nama_pemesan, total_harga) VALUES (?, ?)");
  $stmt->execute([$nama_pemesan, $total]);
  $pesanan_id = $pdo->lastInsertId();

  // Simpan detail
  $stmt = $pdo->prepare("INSERT INTO detail_pesanan (pesanan_id, menu_id, qty, subtotal) VALUES (?, ?, ?, ?)");
  foreach ($items as $item) {
    $stmt2 = $pdo->prepare("SELECT harga FROM menu WHERE id = ?");
    $stmt2->execute([$item['menu_id']]);
    $menu = $stmt2->fetch();
    $subtotal = $menu['harga'] * $item['qty'];
    $stmt->execute([$pesanan_id, $item['menu_id'], $item['qty'], $subtotal]);
  }

  $pdo->commit();
  echo json_encode(['success' => true, 'pesanan_id' => $pesanan_id]);
} catch (Exception $e) {
  $pdo->rollBack();
  http_response_code(500);
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
