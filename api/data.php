<?php
require_once '../config/database.php';
auth_api();

header('Content-Type: application/json');

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
  $tanggal = date('Y-m-d');
}

$stmt = $pdo->prepare("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE DATE(created_at) = ? AND status_bayar = 1");
$stmt->execute([$tanggal]);
$revenue = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pesanan WHERE DATE(created_at) = ?");
$stmt->execute([$tanggal]);
$totalOrders = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pesanan WHERE DATE(created_at) = ? AND status_bayar = 0");
$stmt->execute([$tanggal]);
$pendingOrders = $stmt->fetch()['total'];

$stmt = $pdo->prepare("
  SELECT p.id, p.nama_pemesan, p.total_harga, p.status_bayar, p.created_at,
    GROUP_CONCAT(CONCAT(m.nama, ' (', dp.qty, ')') SEPARATOR ', ') as items
  FROM pesanan p
  LEFT JOIN detail_pesanan dp ON dp.pesanan_id = p.id
  LEFT JOIN menu m ON m.id = dp.menu_id
  WHERE DATE(p.created_at) = ?
  GROUP BY p.id
  ORDER BY p.created_at DESC
");
$stmt->execute([$tanggal]);
$pesanan = $stmt->fetchAll();

echo json_encode([
  'tanggal' => $tanggal,
  'revenue_today' => (int) $revenue,
  'total_orders' => (int) $totalOrders,
  'pending_orders' => (int) $pendingOrders,
  'pesanan' => $pesanan
]);
