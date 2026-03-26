<?php require_once __DIR__ . '/../php/core.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TFG Travel | Inicio</title>

  <link rel="stylesheet" href="../css/styles.css">
  <script src="../js/main.js" defer></script>
  <script src="../js/tabs.js" defer></script>
</head>
<body>

<header class="h">
  <div class="container hi">
    <a class="logo" href="./index.php"><span class="dot"></span>TFG Travel</a>

    <?php $user = current_user(); ?>
    <nav class="nav">
      <a class="on" href="./index.php">Inicio</a>
      <a href="./catalogo.php">Catálogo</a>
      <a href="./contacto.php">Contacto</a>

      <?php if (is_logged_in()): ?>
        <?php if (is_admin()): ?>
          <a class="btn" href="./admin.php">Admin</a>
        <?php endif; ?>
        <a class="btn" href="./perfil.php"><?= e($user['nombre']) ?></a>
      <?php else: ?>
        <a class="btn" href="./perfil.php">Perfil</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main>
  <section class="hero">
    <div class="container heroGrid">
      <div class="copy">
        <p class="k">Invierno 2026</p>
        <h1>Escápate a donde<br>siempre soñaste</h1>
        <p class="sub">Encuentra ofertas, filtra por tipo y reserva en minutos.</p>
      </div>

      <div class="search">
        <div class="tabs" role="tablist" aria-label="Tipo de búsqueda">
          <button class="tab on" type="button" data-tab="hoteles" aria-selected="true">Hoteles</button>
          <button class="tab" type="button" data-tab="vuelos" aria-selected="false">Vuelos</button>
          <button class="tab" type="button" data-tab="viajes" aria-selected="false">Viajes</button>
          <button class="tab" type="button" data-tab="vuelo_hotel" aria-selected="false">Vuelo + Hotel</button>
        </div>

        <form class="sform" action="./catalogo.php" method="GET">
          <label class="wide">Destino
            <input name="destino" placeholder="Ej: Roma, Cancún, París..." autocomplete="off">
          </label>

          <label>Entrada
            <input type="date" name="entrada">
          </label>

          <label>Salida
            <input type="date" name="salida">
          </label>

          <label>Tipo
            <select name="tipo">
              <option value="todos">Todos</option>
              <option value="todo incluido">Todo incluido</option>
              <option value="solo alojamiento">Solo alojamiento</option>
              <option value="hotel 4★">Hotel 4★</option>
            </select>
          </label>

          <button class="cta" type="submit">Buscar</button>
        </form>

        <p class="note">📞 675 70 78 01 · ✉️ mariomartinez@tfgtravel.com</p>
      </div>
    </div>
  </section>

  <section class="sec">
    <div class="container">
      <h2 class="title">Ofertas destacadas</h2>

      <div class="grid4">
        <?php
          $destacados = [
            ['destino' => 'Roma', 'tipo' => 'Solo alojamiento', 'noches' => 3, 'precio' => 299],
            ['destino' => 'Mallorca', 'tipo' => 'Hotel 4★', 'noches' => 5, 'precio' => 399],
            ['destino' => 'Cancún', 'tipo' => 'Todo incluido', 'noches' => 7, 'precio' => 899],
          ];

          foreach ($destacados as $item):
            $href = './reservar.php?destino=' . urlencode($item['destino']) . '&precio=' . urlencode((string)$item['precio']);
        ?>
        <article class="card">
          <div class="img"></div>
          <div class="b">
            <h3><?= e($item['destino']) ?></h3>
            <p><?= e($item['tipo']) ?> · <?= (int)$item['noches'] ?> noches · <strong><?= (int)$item['precio'] ?>€</strong></p>

            <?php if (!is_logged_in()): ?>
              <a class="btn2" href="./perfil.php">Iniciar sesión</a>
            <?php elseif (is_admin()): ?>
              <span class="btn2" style="opacity:.65;cursor:not-allowed;">Solo lectura</span>
            <?php else: ?>
              <a class="btn2" href="<?= e($href) ?>">Reservar</a>
            <?php endif; ?>
          </div>
        </article>
        <?php endforeach; ?>

        <article class="card banner">
          <div class="bb">
            <p>¿Lista para tu próxima escapada?</p>
            <a class="btn2" href="./catalogo.php">Ver catálogo</a>
          </div>
        </article>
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