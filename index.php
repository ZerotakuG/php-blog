<?php
$archivo = __DIR__ . '/data/posts.json';
$posts   = json_decode(file_get_contents($archivo), true) ?? [];

usort($posts, fn($a, $b) => $b['id'] - $a['id']);

$msj = $_GET['msj'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog PHP</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>Blog PHP</h1>
  <a href="crear.php" class="btn-nuevo">+ Nuevo Post</a>
</header>

<main>

  <?php if ($msj === 'creado'): ?>
    <div class="alerta alerta-ok">Post publicado correctamente.</div>
  <?php elseif ($msj === 'editado'): ?>
    <div class="alerta alerta-ok">Post actualizado correctamente.</div>
  <?php elseif ($msj === 'eliminado'): ?>
    <div class="alerta alerta-ok">Post eliminado.</div>
  <?php endif; ?>

  <?php if (empty($posts)): ?>
    <p style="text-align:center;color:#aaa;padding:60px 0;">Aún no hay posts. <a href="crear.php">Crea el primero</a>.</p>
  <?php else: ?>
    <?php foreach ($posts as $p): ?>
      <div class="post-card">
        <h2><?= htmlspecialchars($p['titulo']) ?></h2>
        <div class="meta">
          <?= htmlspecialchars($p['autor']) ?> &bull; <?= $p['fecha'] ?>
        </div>
        <div class="extracto">
          <?= nl2br(htmlspecialchars(mb_strimwidth($p['contenido'], 0, 240, '…'))) ?>
        </div>
        <div class="acciones">
          <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-editar">Editar</a>
          <a href="eliminar.php?id=<?= $p['id'] ?>"
             class="btn btn-eliminar"
             onclick="return confirm('¿Eliminar este post?')">Eliminar</a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

</main>

<footer>&copy; <?= date('Y') ?> Blog PHP &mdash; Proyecto educativo</footer>
</body>
</html>
