<?php
require_once __DIR__ . '/core.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect(url_public('perfil.php'));
}

if (!csrf_check($_POST['csrf_token'] ?? null)) {
  flash_set('Error', 'Token de seguridad no válido.');
  redirect(url_public('perfil.php'));
}

$email = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($email === '' || $password === '') {
  flash_set('Error', 'Debes completar email y contraseña.');
  redirect(url_public('perfil.php'));
}

$user = find_user_by_email($email);

if (!$user || !password_verify($password, $user['password'])) {
  flash_set('Error', 'Credenciales incorrectas.');
  redirect(url_public('perfil.php'));
}

login_user($user);
flash_set('Éxito', 'Has iniciado sesión correctamente.');
redirect(url_public('perfil.php'));