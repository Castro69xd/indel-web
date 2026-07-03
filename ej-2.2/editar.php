<?php
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit((string)$id)) {
    header('Location: index.php');
    exit;
}

$errores = [];

// Recuperar el producto actual
$stmt = getDB()->prepare('SELECT * FROM productos WHERE id = ?');
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio      = $_POST['precio'] ?? '';
    $stock       = $_POST['stock'] ?? '';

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
            'UPDATE productos
             SET nombre = ?, descripcion = ?, precio = ?, stock = ?
             WHERE id = ?'
        );
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $id]);

        header('Location: index.php?ok=1');
        exit;
    }

    // Si hubo error, mantener en pantalla lo que el usuario escribió
    $producto['nombre']      = $nombre;
    $producto['descripcion'] = $descripcion;
    $producto['precio']      = $precio;
    $producto['stock']       = $stock;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar producto · Inventario INDEL</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Editar producto #<?= $producto['id'] ?></h1>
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

  <form method="POST" action="editar.php?id=<?= $producto['id'] ?>">
    <label>Nombre
      <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
    </label>

    <label>Descripción
      <textarea name="descripcion"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
    </label>

    <label>Precio
      <input type="number" step="0.01" min="0" name="precio" value="<?= htmlspecialchars($producto['precio']) ?>" required>
    </label>

    <label>Stock
      <input type="number" step="1" min="0" name="stock" value="<?= htmlspecialchars($producto['stock']) ?>" required>
    </label>

    <button type="submit" class="btn">Guardar cambios</button>
  </form>
</body>
</html>
