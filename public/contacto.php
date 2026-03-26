<?php require_once __DIR__ . '/../php/core.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TFG Travel | Contacto</title>

  <link rel="stylesheet" href="../css/styles.css">
  <script src="../js/main.js" defer></script>
</head>
<body>

<header class="h">
  <div class="container hi">
    <a class="logo" href="./index.php"><span class="dot"></span>TFG Travel</a>
    <?php $user = current_user(); ?>
    <nav class="nav">
        <a href="./index.php">Inicio</a>
        <a href="./catalogo.php">Catálogo</a>
        <a class="on" href="./contacto.php">Contacto</a>

      <?php if (is_logged_in()): ?>
        <a class="btn" href="./perfil.php"><?= e($user['nombre']) ?></a>
      <?php else: ?>
        <a class="btn" href="./perfil.php">Perfil</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main>
  <section class="sec">
    <div class="container">
      <h1 class="title" style="font-size:22px; margin-bottom:10px;">Contacto</h1>
      <p class="sub" style="margin:0 0 18px;">¿Dudas? Escríbenos y te respondemos lo antes posible.</p>

      <div class="search">
        <form class="sform" action="../php/contacto_post.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

          <label class="wide">Nombre
            <input name="nombre" required maxlength="60" autocomplete="name" placeholder="Tu nombre">
          </label>

          <label>Email
            <input type="email" name="email" required maxlength="80" autocomplete="email" placeholder="tucorreo@email.com">
          </label>

          <label class="wide">Mensaje
            <input name="mensaje" required maxlength="600" placeholder="Escribe tu consulta (máx. 600 caracteres)">
          </label>

          <button class="cta" type="submit">Enviar mensaje</button>
        </form>

        <p class="note">📍 Atención local (Madrid) · L-V 9:00–18:00</p>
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