<?php require_once __DIR__ . '/../php/core.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TFG Travel | Catálogo</title>

  <link rel="stylesheet" href="../css/styles.css">
  <script src="../js/main.js" defer></script>
  <script src="../js/filtros.js" defer></script>
</head>
<body>

<header class="h">
  <div class="container hi">
    <a class="logo" href="./index.php"><span class="dot"></span>TFG Travel</a>

    <?php $user = current_user(); ?>
    <nav class="nav">
      <a href="./index.php">Inicio</a>
      <a class="on" href="./catalogo.php">Catálogo</a>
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
  <section class="sec">
    <div class="container">
      <h1 class="title" style="font-size:22px; margin-bottom:10px;">Catálogo</h1>
      <p class="sub" style="margin:0 0 18px;">Elige un destino y completa tus datos en la reserva.</p>

      <?php if ($f = flash_get()): ?>
        <div class="card" style="margin:12px 0;">
          <div class="b">
            <strong><?= e($f['type']) ?>:</strong> <?= e($f['msg']) ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="search" style="margin-bottom:14px;">
        <form class="sform catalogo-filtros" action="#" method="GET">
          <label class="wide">Destino
            <input name="destino" placeholder="Ej: Roma, Cancún, Mallorca...">
          </label>

          <label>Precio máx. (€)
            <input type="number" name="precio_max" min="0" placeholder="Ej: 600">
          </label>

          <label>Tipo
            <select name="tipo">
              <option value="todos">Todos</option>
              <option value="todo incluido">Todo incluido</option>
              <option value="solo alojamiento">Solo alojamiento</option>
              <option value="hotel 4★">Hotel 4★</option>
            </select>
          </label>

          <button class="cta" type="submit">Filtrar</button>
        </form>

        <p class="note" id="contador-resultados"></p>
      </div>

      <div class="grid4">
        <?php
          $packs = [
            ['destino' => 'Roma',     'precio' => 299, 'tipo' => 'solo alojamiento', 'noches' => 3],
            ['destino' => 'Mallorca', 'precio' => 399, 'tipo' => 'hotel 4★',         'noches' => 5],
            ['destino' => 'Cancún',   'precio' => 899, 'tipo' => 'todo incluido',    'noches' => 7],
            ['destino' => 'París',    'precio' => 499, 'tipo' => 'hotel 4★',         'noches' => 4],
          ];

          foreach ($packs as $p):
            $d = $p['destino'];
            $precio = (int)$p['precio'];
            $tipo = $p['tipo'];
            $noches = (int)$p['noches'];

            $dataDestino = mb_strtolower($d);
            $dataTipo = mb_strtolower($tipo);

            $href = './reservar.php?destino=' . urlencode($d) . '&precio=' . urlencode((string)$precio);
        ?>
        <article class="card" data-destino="<?= e($dataDestino) ?>" data-precio="<?= $precio ?>" data-tipo="<?= e($dataTipo) ?>">
          <div class="img"></div>
          <div class="b">
            <h3><?= e($d) ?></h3>
            <p><?= e(ucfirst($tipo)) ?> · <?= $noches ?> noches · <strong><?= $precio ?>€</strong></p>

            <?php if (!is_logged_in()): ?>
              <a class="btn2" href="./perfil.php" style="display:inline-block;margin-top:6px;">Iniciar sesión</a>
            <?php elseif (is_admin()): ?>
              <span class="btn2" style="display:inline-block;margin-top:6px;opacity:.65;cursor:not-allowed;">Solo lectura</span>
            <?php else: ?>
              <a class="btn2" href="<?= e($href) ?>" style="display:inline-block;margin-top:6px;">Reservar</a>
            <?php endif; ?>
          </div>
        </article>
        <?php endforeach; ?>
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