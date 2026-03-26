<?php
require_once __DIR__ . '/core.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect(url_public('perfil.php'));
}

if (!csrf_check($_POST['csrf_token'] ?? null)) {
  flash_set('Error', 'Token de seguridad no válido.');
  redirect(url_public('perfil.php'));
}

$nombre = trim((string)($_POST['nombre'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$password2 = (string)($_POST['password2'] ?? '');

if ($nombre === '' || $email === '' || $password === '' || $password2 === '') {
  flash_set('Error', 'Todos los campos son obligatorios.');
  redirect(url_public('perfil.php'));
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  flash_set('Error', 'El email no es válido.');
  redirect(url_public('perfil.php'));
}

if (mb_strlen($nombre) > 60) {
  flash_set('Error', 'El nombre es demasiado largo.');
  redirect(url_public('perfil.php'));
}

if (strlen($password) < 6) {
  flash_set('Error', 'La contraseña debe tener al menos 6 caracteres.');
  redirect(url_public('perfil.php'));
}

if ($password !== $password2) {
  flash_set('Error', 'Las contraseñas no coinciden.');
  redirect(url_public('perfil.php'));
}

if (find_user_by_email($email)) {
  flash_set('Error', 'Ya existe una cuenta con ese email.');
  redirect(url_public('perfil.php'));
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = db()->prepare('
  INSERT INTO usuarios (nombre, email, password)
  VALUES (:nombre, :email, :password)
');

$stmt->execute([
  ':nombre' => $nombre,
  ':email' => $email,
  ':password' => $hash,
]);

$userId = (int)db()->lastInsertId();
$user = find_user_by_id($userId);

if (!$user) {
  flash_set('Error', 'No se pudo crear la cuenta.');
  redirect(url_public('perfil.php'));
}

login_user($user);
flash_set('Éxito', 'Cuenta creada correctamente. Bienvenida a tu perfil.');
redirect(url_public('perfil.php'));