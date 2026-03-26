<?php
declare(strict_types=1);

require_once __DIR__ . '/core.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
  redirect(url_public('perfil.php'));
}

require_login();

if (!csrf_check($_POST['csrf_token'] ?? null)) {
  flash_set('Error', 'Sesión caducada. Recarga la página y prueba de nuevo.');
  redirect(url_public('perfil.php'));
}

$user = current_user();
$reservaId = (int)($_POST['reserva_id'] ?? 0);

if ($reservaId <= 0) {
  flash_set('Error', 'Reserva no válida.');
  redirect(url_public('perfil.php'));
}

try {
  $stmt = db()->prepare('
    DELETE FROM reservas
    WHERE id = :id AND usuario_id = :usuario_id
  ');

  $stmt->execute([
    ':id' => $reservaId,
    ':usuario_id' => (int)$user['id'],
  ]);

  if ($stmt->rowCount() > 0) {
    flash_set('Éxito', 'La reserva se ha cancelado correctamente.');
  } else {
    flash_set('Error', 'No se pudo cancelar la reserva o no te pertenece.');
  }
} catch (Throwable $e) {
  flash_set('Error', 'Ha ocurrido un error al cancelar la reserva.');
}

redirect(url_public('perfil.php'));