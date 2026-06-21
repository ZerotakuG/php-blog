<?php
$archivo = __DIR__ . '/data/posts.json';
$posts   = json_decode(file_get_contents($archivo), true) ?? [];
$id      = (int)($_GET['id'] ?? 0);

$posts = array_values(array_filter($posts, fn($p) => $p['id'] !== $id));
file_put_contents($archivo, json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header('Location: index.php?msj=eliminado');
exit;
