<?php
declare(strict_types=1);

require_once __DIR__ . '/core.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
  redirect(url_public('catalogo.php'));
}

require_booking_access();

if (!csrf_check($_POST['csrf_token'] ?? null)) {
  flash_set('Error', 'Sesión caducada. Recarga la página y prueba de nuevo.');
  redirect(url_public('reservar.php'));
}

$user = current_user();

$nombre   = trim((string)($_POST['nombre'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$telefono = trim((string)($_POST['telefono'] ?? ''));
$destino  = trim((string)($_POST['destino'] ?? ''));
$precio   = (int)($_POST['precio'] ?? 0);
$entrada  = trim((string)($_POST['entrada'] ?? ''));
$salida   = trim((string)($_POST['salida'] ?? ''));

$errors = [];

if ($destino === '' || mb_strlen($destino) > 80) {
  $errors[] = 'Destino inválido.';
}

if ($precio <= 0 || $precio > 200000) {
  $errors[] = 'Precio inválido.';
}

if ($nombre === '' || mb_strlen($nombre) > 60) {
  $errors[] = 'Nombre inválido.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 80) {
  $errors[] = 'Email inválido.';
}

if ($telefono === '' || mb_strlen($telefono) > 20) {
  $errors[] = 'Teléfono inválido.';
}

if (!valid_date($entrada)) {
  $errors[] = 'Fecha de entrada inválida.';
}

if (!valid_date($salida)) {
  $errors[] = 'Fecha de salida inválida.';
}

if ($entrada !== '' && $salida !== '' && $salida <= $entrada) {
  $errors[] = 'La fecha de salida debe ser posterior a la de entrada.';
}

$allowed = [
  'Roma' => 299,
  'Mallorca' => 399,
  'Cancún' => 899,
  'París' => 499,
];

if (!isset($allowed[$destino]) || $allowed[$destino] !== $precio) {
  $errors[] = 'El paquete seleccionado no es válido.';
}

if ($errors) {
  flash_set('Error', implode(' ', $errors));
  redirect(
    url_public('reservar.php') .
    '?destino=' . urlencode($destino) .
    '&precio=' . urlencode((string)$precio)
  );
}

try {
  $pdo = db();

  $stmt = $pdo->prepare("
    INSERT INTO reservas (
      usuario_id,
      destino,
      precio,
      nombre_cliente,
      email_cliente,
      telefono,
      entrada,
      salida
    ) VALUES (
      :usuario_id,
      :destino,
      :precio,
      :nombre_cliente,
      :email_cliente,
      :telefono,
      :entrada,
      :salida
    )
  ");

  $stmt->execute([
    ':usuario_id'     => (int)$user['id'],
    ':destino'        => $destino,
    ':precio'         => $precio,
    ':nombre_cliente' => $nombre,
    ':email_cliente'  => $email,
    ':telefono'       => $telefono,
    ':entrada'        => $entrada,
    ':salida'         => $salida,
  ]);

  flash_set('Éxito', "Reserva realizada correctamente para $destino.");
  redirect(url_public('perfil.php'));

} catch (Throwable $e) {
  flash_set('Error', 'No se pudo guardar la reserva. Revisa la estructura de la base de datos.');
  redirect(
    url_public('reservar.php') .
    '?destino=' . urlencode($destino) .
    '&precio=' . urlencode((string)$precio)
  );
}