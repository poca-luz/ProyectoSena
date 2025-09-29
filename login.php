<?php
require 'db.php';
session_start();
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$usuarioOrEmail = trim($input['usuario'] ?? '');
$clave = $input['clave'] ?? '';

if (!$usuarioOrEmail || !$clave) {
  echo json_encode(['success'=>false,'msg'=>'Faltan campos']);
  exit;
}

$stmt = $pdo->prepare('SELECT id, usuario, email, password, full_name, age, weight, height, goal, workout_count, days_streak, total_time FROM users WHERE usuario = :u OR email = :u LIMIT 1');
$stmt->execute(['u'=>$usuarioOrEmail]);
$user = $stmt->fetch();

if (!$user || !password_verify($clave, $user['password'])) {
  echo json_encode(['success'=>false,'msg'=>'Usuario o contraseña incorrectos']);
  exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
unset($user['password']); // no enviar la contraseña al cliente
echo json_encode(['success'=>true,'user'=>$user]);
