<?php
declare(strict_types=1);

require_once __DIR__ . '/core.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect(url_public('contacto.php'));
}

if (!csrf_check($_POST['csrf_token'] ?? null)) {
  flash_set('error', 'Sesión caducada. Recarga la página y vuelve a intentarlo.');
  redirect(url_public('contacto.php'));
}

$nombre  = trim((string)($_POST['nombre'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$mensaje = trim((string)($_POST['mensaje'] ?? ''));

$errors = [];

if ($nombre === '' || mb_strlen($nombre) > 60) $errors[] = 'Nombre inválido.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 80) $errors[] = 'Email inválido.';
if ($mensaje === '' || mb_strlen($mensaje) > 600) $errors[] = 'Mensaje inválido (máx. 600).';

if ($errors) {
  flash_set('error', implode(' ', $errors));
  redirect(url_public('contacto.php'));
}

try {
  $pdo = db();

  // Tabla contactos
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS contacts (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      nombre TEXT NOT NULL,
      email TEXT NOT NULL,
      mensaje TEXT NOT NULL,
      created_at TEXT NOT NULL
    )
  ");

  $stmt = $pdo->prepare("
    INSERT INTO contacts (nombre, email, mensaje, created_at)
    VALUES (:nombre, :email, :mensaje, :created_at)
  ");

  $stmt->execute([
    ':nombre' => $nombre,
    ':email' => $email,
    ':mensaje' => $mensaje,
    ':created_at' => date('c'),
  ]);

  flash_set('success', '✅ Mensaje enviado. Gracias por contactar.');
  redirect(url_public('contacto.php'));

} catch (Throwable $e) {
  flash_set('error', '❌ No se pudo enviar el mensaje. Revisa permisos de la base de datos.');
  redirect(url_public('contacto.php'));
}