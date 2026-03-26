<?php
require_once __DIR__ . '/../php/core.php';
require_booking_access();

$destino = trim((string)($_GET['destino'] ?? ''));
$precio  = (int)($_GET['precio'] ?? 0);

$hasPack = ($destino !== '' && $precio > 0);
$user = current_user();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TFG Travel | Reservar</title>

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

      <?php if (is_logged_in()): ?>
        <?php if (is_admin()): ?>
          <a class="btn" href="./admin.php">Admin</a>
        <?php endif; ?>
        <a class="btn on" href="./perfil.php"><?= e($user['nombre']) ?></a>
      <?php else: ?>
        <a class="btn on" href="./perfil.php">Perfil</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main>
  <section class="sec">
    <div class="container">
      <h1 class="title" style="font-size:22px; margin-bottom:10px;">Reserva</h1>
      <p class="sub" style="margin:0 0 18px;">Completa tus datos y confirmaremos disponibilidad.</p>

      <?php if ($f = flash_get()): ?>
        <div class="card" style="margin:12px 0;">
          <div class="b">
            <strong><?= e($f['type']) ?>:</strong> <?= e($f['msg']) ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!$hasPack): ?>
        <div class="card" style="margin-bottom:14px;">
          <div class="b">
            No has seleccionado un paquete. Ve al <a href="./catalogo.php"><strong>catálogo</strong></a> y pulsa “Reservar”.
          </div>
        </div>
      <?php endif; ?>

      <div class="search">
        <form class="sform" action="../php/reservar_post.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

          <label class="wide">Destino
            <input name="destino" value="<?= e($destino) ?>" readonly required>
          </label>

          <label>Precio (€)
            <input name="precio" value="<?= $precio > 0 ? $precio : '' ?>" readonly required>
          </label>

          <label class="wide">Nombre completo
            <input name="nombre" value="<?= e($user['nombre']) ?>" required maxlength="60" autocomplete="name" placeholder="Tu nombre y apellidos">
          </label>

          <label>Email
            <input type="email" name="email" value="<?= e($user['email']) ?>" required maxlength="80" autocomplete="email" placeholder="tucorreo@email.com">
          </label>

          <label>Teléfono
            <input type="tel" name="telefono" required maxlength="20" autocomplete="tel" placeholder="600 000 000">
          </label>

          <label>Entrada
            <input type="date" name="entrada" required>
          </label>

          <label>Salida
            <input type="date" name="salida" required>
          </label>

          <button class="cta" type="submit" <?= $hasPack ? '' : 'disabled' ?>>Enviar reserva</button>
        </form>

        <p class="note">🔒 Solo los usuarios normales pueden reservar. El administrador solo tiene acceso de consulta.</p>
      </div>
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