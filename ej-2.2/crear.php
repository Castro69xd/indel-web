<?php
require 'db.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio      = $_POST['precio'] ?? '';
    $stock       = $_POST['stock'] ?? '';

    // Validación server-side básica
    if ($nombre === '') {
        $errores[] = 'El nombre es obligatorio.';
    }
    if (!is_numeric($precio) || $precio < 0) {
        $errores[] = 'El precio debe ser un número mayor o igual a 0.';
    }
    if (!is_numeric($stock) || $stock < 0) {
        $errores[] = 'El stock debe ser un número entero mayor o igual a 0.';
    }

    if (empty($errores)) {
        $stmt = getDB()->prepare(
            'INSERT INTO productos (nombre, descripcion, precio, stock)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$nombre, $descripcion, $precio, $stock]);

        header('Location: index.php?ok=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nuevo producto · Inventario INDEL</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Nuevo producto</h1>
  <a href="index.php">&larr; Volver al listado</a>

  <?php if (!empty($errores)): ?>
    <div class="errores">
      <strong>Corrige lo siguiente:</strong>
      <ul>
        <?php foreach ($errores as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" action="crear.php">
    <label>Nombre
      <input type="text" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
    </label>

    <label>Descripción
      <textarea name="descripcion"><?= htmlspecialchars($_POST['descripcion'] ?? '') ?></textarea>
    </label>

    <label>Precio
      <input type="number" step="0.01" min="0" name="precio" value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>" required>
    </label>

    <label>Stock
      <input type="number" step="1" min="0" name="stock" value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>" required>
    </label>

    <button type="submit" class="btn">Guardar producto</button>
  </form>
</body>
</html>
