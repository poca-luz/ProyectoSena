<?php
require 'db.php';
session_start();
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$usuario = trim($input['usuario'] ?? '');
$email   = trim($input['email'] ?? '');
$clave   = $input['clave'] ?? '';

if (!$usuario || !$email || !$clave) {
  echo json_encode(['success'=>false,'msg'=>'Faltan campos']);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode(['success'=>false,'msg'=>'Email inválido']);
  exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE usuario = :u OR email = :e');
$stmt->execute(['u'=>$usuario,'e'=>$email]);
if ($stmt->fetch()) {
  echo json_encode(['success'=>false,'msg'=>'Usuario o email ya existe']);
  exit;
}

$hash = password_hash($clave, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (usuario, email, password, created_at) VALUES (:u,:e,:p,NOW())');
$stmt->execute(['u'=>$usuario,'e'=>$email,'p'=>$hash]);

$user_id = $pdo->lastInsertId();
session_regenerate_id(true);
$_SESSION['user_id'] = $user_id;

echo json_encode(['success'=>true,'user'=>['id'=>$user_id,'usuario'=>$usuario,'email'=>$email]]);
