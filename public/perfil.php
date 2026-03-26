<?php
require_once __DIR__ . '/../php/core.php';

$user = current_user();
$reservas = [];

if ($user) {
  $stmt = db()->prepare('SELECT * FROM reservas WHERE usuario_id = :uid ORDER BY created_at DESC');
  $stmt->execute([':uid' => $user['id']]);
  $reservas = $stmt->fetchAll();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TFG Travel | Perfil</title>

  <link rel="stylesheet" href="../css/styles.css">
  <script src="../js/main.js" defer></script>
</head>
<body>

<header class="h">
  <div class="container hi">
    <a class="logo" href="./index.php"><span class="dot"></span>TFG Travel</a>

    <?php $navUser = current_user(); ?>
    <nav class="nav">
      <a href="./index.php">Inicio</a>
      <a href="./catalogo.php">Catálogo</a>
      <a href="./contacto.php">Contacto</a>

      <?php if (is_logged_in()): ?>
        <?php if (is_admin()): ?>
          <a class="btn" href="./admin.php">Admin</a>
        <?php endif; ?>
        <a class="btn on" href="./perfil.php"><?= e($navUser['nombre']) ?></a>
      <?php else: ?>
        <a class="btn on" href="./perfil.php">Perfil</a>
      <?php endif; ?>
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

      <?php if (!is_logged_in()): ?>

        <div style="max-width: 760px; margin: 0 auto;">
          <h1 class="title" style="font-size: 22px; margin-bottom: 10px;">Mi perfil</h1>
          <p class="sub" style="margin: 0 0 28px 0;">
            Inicia sesión o crea una cuenta para gestionar tus viajes.
          </p>

          <div style="display: flex; flex-direction: column; gap: 24px;">

            <article class="card">
              <div class="b">
                <h3 style="margin-bottom: 18px;">Iniciar sesión</h3>

                <form action="../php/login_post.php" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span>Email</span>
                    <input type="email" name="email" required maxlength="80" autocomplete="email" placeholder="Tu email o admin">
                  </label>

                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span>Contraseña</span>
                    <input type="password" name="password" required maxlength="100" autocomplete="current-password" placeholder="Tu contraseña">
                  </label>

                  <div style="margin-top: 4px;">
                    <button class="cta" type="submit">Entrar</button>
                  </div>
                </form>
              </div>
            </article>

            <article class="card">
              <div class="b">
                <h3 style="margin-bottom: 18px;">Registrarse</h3>

                <form action="../php/register_post.php" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span>Nombre</span>
                    <input type="text" name="nombre" required maxlength="60" autocomplete="name" placeholder="Tu nombre">
                  </label>

                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span>Email</span>
                    <input type="email" name="email" required maxlength="80" autocomplete="email" placeholder="tucorreo@email.com">
                  </label>

                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span>Contraseña</span>
                    <input type="password" name="password" required minlength="6" maxlength="100" autocomplete="new-password" placeholder="Mínimo 6 caracteres">
                  </label>

                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span>Repetir contraseña</span>
                    <input type="password" name="password2" required minlength="6" maxlength="100" autocomplete="new-password" placeholder="Repite la contraseña">
                  </label>

                  <div style="margin-top: 4px;">
                    <button class="cta" type="submit">Crear cuenta</button>
                  </div>
                </form>
              </div>
            </article>

          </div>
        </div>

      <?php else: ?>

        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px;">
          <div>
            <h1 class="title" style="font-size:22px; margin-bottom:6px;">Hola, <?= e($user['nombre']) ?></h1>
            <p class="sub" style="margin:0;">Gestiona aquí tus viajes y reservas.</p>
          </div>

          <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <?php if (is_admin()): ?>
              <a class="btn2" href="./admin.php">Panel admin</a>
            <?php endif; ?>
            <a class="btn2" href="../php/logout.php">Cerrar sesión</a>
          </div>
        </div>

        <div class="card" style="margin-bottom:16px;">
          <div class="b">
            <p style="margin:0 0 6px;"><strong>Nombre:</strong> <?= e($user['nombre']) ?></p>
            <p style="margin:0 0 6px;"><strong>Email:</strong> <?= e($user['email']) ?></p>
            <p style="margin:0;"><strong>Rol:</strong> <?= e($user['rol'] ?? 'user') ?></p>
          </div>
        </div>

        <h2 class="title" style="font-size:20px; margin-bottom:14px;">Mis viajes</h2>

        <?php if (!$reservas): ?>
          <div class="card">
            <div class="b">
              <p style="margin:0; font-size:16px;">
                Empieza a embarcarte en nuevas aventuras. Tu próxima escapada te está esperando.
              </p>
            </div>
          </div>
        <?php else: ?>
          <div class="grid4">
            <?php foreach ($reservas as $r): ?>
              <article class="card">
                <div class="img"></div>
                <div class="b">
                  <h3><?= e($r['destino']) ?></h3>
                  <p><strong><?= (int)$r['precio'] ?>€</strong></p>
                  <p>Entrada: <?= e($r['entrada']) ?></p>
                  <p>Salida: <?= e($r['salida']) ?></p>
                  <p>Teléfono: <?= e($r['telefono']) ?></p>

                  <form action="../php/cancelar_reserva.php" method="POST" style="margin-top:12px;">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="reserva_id" value="<?= (int)$r['id'] ?>">

                    <button
                      class="cancel-btn"
                      type="submit"
                      onclick="return confirm('¿Desea cancelar esta reserva?');"
                    >
                      Cancelar reserva
                    </button>
                  </form>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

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