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
  echo json_encode(['success' => false, 'error' => 'ID pesanan tidak valid']);
  exit;
}

// Toggle status bayar
$stmt = $pdo->prepare("UPDATE pesanan SET status_bayar = NOT status_bayar WHERE id = ?");
$stmt->execute([$id]);

if ($stmt->rowCount() === 0) {
  http_response_code(404);
  echo json_encode(['success' => false, 'error' => 'Pesanan tidak ditemukan']);
  exit;
}

echo json_encode(['success' => true]);
