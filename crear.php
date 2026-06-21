<?php
$archivo = __DIR__ . '/data/posts.json';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo']    ?? '');
    $autor     = trim($_POST['autor']     ?? '');
    $contenido = trim($_POST['contenido'] ?? '');

    if (!$titulo)    $errores[] = 'El título es obligatorio.';
    if (!$autor)     $errores[] = 'El autor es obligatorio.';
    if (!$contenido) $errores[] = 'El contenido es obligatorio.';

    if (empty($errores)) {
        $posts = json_decode(file_get_contents($archivo), true) ?? [];
        $maxId = empty($posts) ? 0 : max(array_column($posts, 'id'));
        $posts[] = [
            'id'        => $maxId + 1,
            'titulo'    => $titulo,
            'autor'     => $autor,
            'contenido' => $contenido,
            'fecha'     => date('d/m/Y H:i'),
        ];
        file_put_contents($archivo, json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        header('Location: index.php?msj=creado');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nuevo Post</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Blog PHP</h1>
  <a href="index.php" class="btn-nuevo">← Volver</a>
</header>
<main>
  <div class="form-card">
    <h2>Nuevo Post</h2>

    <?php foreach ($errores as $e): ?>
      <div class="alerta alerta-error"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <form method="POST">
      <label>Título</label>
      <input type="text" name="titulo" value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>" required>

      <label>Autor</label>
      <input type="text" name="autor" value="<?= htmlspecialchars($_POST['autor'] ?? '') ?>" required>

      <label>Contenido</label>
      <textarea name="contenido" required><?= htmlspecialchars($_POST['contenido'] ?? '') ?></textarea>

      <div class="botones">
        <a href="index.php" class="btn btn-volver">Cancelar</a>
        <button type="submit" class="btn btn-submit">Publicar</button>
      </div>
    </form>
  </div>
</main>
<footer>&copy; <?= date('Y') ?> Blog PHP</footer>
</body>
</html>
