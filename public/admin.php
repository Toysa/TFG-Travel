<?php
require_once __DIR__ . '/../php/core.php';
require_admin();

$user = current_user();

$totalUsuarios = (int)db()->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
$totalReservas = (int)db()->query('SELECT COUNT(*) FROM reservas')->fetchColumn();
$totalIngresos = (int)db()->query('SELECT COALESCE(SUM(precio), 0) FROM reservas')->fetchColumn();

$stmtReservas = db()->query('
  SELECT r.*, u.nombre AS usuario_nombre, u.email AS usuario_email
  FROM reservas r
  INNER JOIN usuarios u ON r.usuario_id = u.id
  ORDER BY r.created_at DESC
');
$reservas = $stmtReservas->fetchAll();

$stmtUsuarios = db()->query('
  SELECT id, nombre, email, rol, created_at
  FROM usuarios
  ORDER BY created_at DESC
');
$usuarios = $stmtUsuarios->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TFG Travel | Administración</title>

  <link rel="stylesheet" href="../css/styles.css">
  <script src="../js/main.js" defer></script>
</head>
<body>

<header class="h">
  <div class="container hi">
    <a class="logo" href="./index.php"><span class="dot"></span>TFG Travel</a>

    <nav class="nav">
      <a href="./index.php">Inicio</a>
      <a href="./catalogo.php">Catálogo</a>
      <a href="./contacto.php">Contacto</a>
      <a class="btn on" href="./admin.php">Admin</a>
      <a class="btn" href="./perfil.php"><?= e($user['nombre']) ?></a>
    </nav>
  </div>
</header>

<main>
  <section class="sec">
    <div class="container">

      <?php if ($f = flash_get()): ?>
        <div class="card" style="margin: 0 0 18px 0;">
          <div class="b">
            <strong><?= e($f['type']) ?>:</strong> <?= e($f['msg']) ?>
          </div>
        </div>
      <?php endif; ?>

      <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
        <div>
          <h1 class="title" style="font-size:22px; margin-bottom:6px;">Panel de administración</h1>
          <p class="sub" style="margin:0;">Gestiona usuarios y reservas del sistema.</p>
        </div>
      </div>

      <div class="grid4" style="margin-bottom:22px;">
        <article class="card">
          <div class="b">
            <h3>Total usuarios</h3>
            <p style="font-size:22px; font-weight:700; margin:8px 0 0;"><?= $totalUsuarios ?></p>
          </div>
        </article>

        <article class="card">
          <div class="b">
            <h3>Total reservas</h3>
            <p style="font-size:22px; font-weight:700; margin:8px 0 0;"><?= $totalReservas ?></p>
          </div>
        </article>

        <article class="card">
          <div class="b">
            <h3>Ingresos estimados</h3>
            <p style="font-size:22px; font-weight:700; margin:8px 0 0;"><?= $totalIngresos ?>€</p>
          </div>
        </article>
      </div>

      <h2 class="title" style="font-size:20px; margin-bottom:14px;">Usuarios registrados</h2>

      <?php if (!$usuarios): ?>
        <div class="card" style="margin-bottom:20px;">
          <div class="b">No hay usuarios registrados.</div>
        </div>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:14px; margin-bottom:26px;">
          <?php foreach ($usuarios as $u): ?>
            <article class="card">
              <div class="b">
                <p style="margin:0 0 6px;"><strong>Nombre:</strong> <?= e($u['nombre']) ?></p>
                <p style="margin:0 0 6px;"><strong>Email:</strong> <?= e($u['email']) ?></p>
                <p style="margin:0 0 6px;"><strong>Rol:</strong> <?= e($u['rol']) ?></p>
                <p style="margin:0;"><strong>Registro:</strong> <?= e($u['created_at']) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <h2 class="title" style="font-size:20px; margin-bottom:14px;">Reservas del sistema</h2>

      <?php if (!$reservas): ?>
        <div class="card">
          <div class="b">No hay reservas registradas.</div>
        </div>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:14px;">
          <?php foreach ($reservas as $r): ?>
            <article class="card">
              <div class="b">
                <p style="margin:0 0 6px;"><strong>Usuario:</strong> <?= e($r['usuario_nombre']) ?> (<?= e($r['usuario_email']) ?>)</p>
                <p style="margin:0 0 6px;"><strong>Destino:</strong> <?= e($r['destino']) ?></p>
                <p style="margin:0 0 6px;"><strong>Precio:</strong> <?= (int)$r['precio'] ?>€</p>
                <p style="margin:0 0 6px;"><strong>Entrada:</strong> <?= e($r['entrada']) ?></p>
                <p style="margin:0 0 6px;"><strong>Salida:</strong> <?= e($r['salida']) ?></p>
                <p style="margin:0;"><strong>Teléfono:</strong> <?= e($r['telefono']) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </section>
</main>

<footer class="f">
  <div class="container fi">
    <p>© <span id="year"></span> TFG Travel</p>
    <p><a href="./contacto.php">Contacto</a></p>
  </div>
</footer>

</body>
</html>