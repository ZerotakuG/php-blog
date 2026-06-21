<?php
$archivo = __DIR__ . '/data/posts.json';
$posts   = json_decode(file_get_contents($archivo), true) ?? [];
$id      = (int)($_GET['id'] ?? 0);
$errores = [];

$idx = array_search($id, array_column($posts, 'id'));
if ($idx === false) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo']    ?? '');
    $autor     = trim($_POST['autor']     ?? '');
    $contenido = trim($_POST['contenido'] ?? '');

    if (!$titulo)    $errores[] = 'El título es obligatorio.';
    if (!$autor)     $errores[] = 'El autor es obligatorio.';
    if (!$contenido) $errores[] = 'El contenido es obligatorio.';

    if (empty($errores)) {
        $posts[$idx]['titulo']    = $titulo;
        $posts[$idx]['autor']     = $autor;
        $posts[$idx]['contenido'] = $contenido;
        file_put_contents($archivo, json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        header('Location: index.php?msj=editado');
        exit;
    }
} else {
    $titulo    = $posts[$idx]['titulo'];
    $autor     = $posts[$idx]['autor'];
    $contenido = $posts[$idx]['contenido'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Post</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Blog PHP</h1>
  <a href="index.php" class="btn-nuevo">← Volver</a>
</header>
<main>
  <div class="form-card">
    <h2>Editar Post</h2>

    <?php foreach ($errores as $e): ?>
      <div class="alerta alerta-error"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <form method="POST">
      <label>Título</label>
      <input type="text" name="titulo" value="<?= htmlspecialchars($titulo) ?>" required>

      <label>Autor</label>
      <input type="text" name="autor" value="<?= htmlspecialchars($autor) ?>" required>

      <label>Contenido</label>
      <textarea name="contenido" required><?= htmlspecialchars($contenido) ?></textarea>

      <div class="botones">
        <a href="index.php" class="btn btn-volver">Cancelar</a>
        <button type="submit" class="btn btn-submit">Actualizar</button>
      </div>
    </form>
  </div>
</main>
<footer>&copy; <?= date('Y') ?> Blog PHP</footer>
</body>
</html>
