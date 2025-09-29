<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success'=>false,'msg'=>'No autenticado']);
  exit;
}

$stmt = $pdo->prepare('SELECT id, usuario, email, full_name, age, weight, height, goal, workout_count, days_streak, total_time FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id'=>$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
  echo json_encode(['success'=>false,'msg'=>'Usuario no encontrado']);
  exit;
}

echo json_encode(['success'=>true,'user'=>$user]);
