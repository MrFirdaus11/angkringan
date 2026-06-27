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

$stmt = $pdo->prepare("DELETE FROM pesanan WHERE id = ?");
$stmt->execute([$id]);

echo json_encode(['success' => true]);
