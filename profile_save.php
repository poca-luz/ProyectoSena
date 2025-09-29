<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success'=>false,'msg'=>'No autenticado']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$full_name = trim($data['fullName'] ?? '');
$age = is_numeric($data['age']) ? intval($data['age']) : null;
$weight = is_numeric($data['weight']) ? floatval($data['weight']) : null;
$height = is_numeric($data['height']) ? intval($data['height']) : null;
$goal = trim($data['goal'] ?? '');

$stmt = $pdo->prepare('UPDATE users SET full_name = :full, age = :age, weight = :weight, height = :height, goal = :goal, updated_at = NOW() WHERE id = :id');
$stmt->execute([
  'full' => $full_name,
  'age' => $age,
  'weight' => $weight,
  'height' => $height,
  'goal' => $goal,
  'id' => $_SESSION['user_id']
]);

echo json_encode(['success'=>true,'msg'=>'Perfil actualizado']);
