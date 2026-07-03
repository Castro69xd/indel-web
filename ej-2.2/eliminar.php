<?php
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit((string)$id)) {
    header('Location: index.php');
    exit;
}

$stmt = getDB()->prepare('SELECT * FROM productos WHERE id = ?');
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: index.php');
    exit;
}

// Si el usuario confirmó (POST), se elimina de verdad
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = getDB()->prepare('DELETE FROM productos WHERE id = ?');
    $stmt->execute([$id]);

    header('Location: index.php?ok=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eliminar producto · Inventario INDEL</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>¿Eliminar este producto?</h1>
  <a href="index.php">&larr; Cancelar y volver</a>

  <div class="confirmacion">
    <p><strong>Nombre:</strong> <?= htmlspecialchars($producto['nombre']) ?></p>
    <p><strong>Precio:</strong> $<?= number_format($producto['precio'], 2) ?></p>
    <p><strong>Stock:</strong> <?= $producto['stock'] ?></p>

    <form method="POST" action="eliminar.php?id=<?= $producto['id'] ?>">
      <button type="submit" class="btn btn-danger">Sí, eliminar</button>
    </form>
  </div>
</body>
</html>
