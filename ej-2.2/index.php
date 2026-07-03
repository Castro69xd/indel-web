<?php
require 'db.php';
$productos = getDB()->query('SELECT * FROM productos ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventario INDEL</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Inventario INDEL</h1>
  <a class="btn" href="crear.php">+ Nuevo producto</a>

  <?php if (isset($_GET['ok'])): ?>
    <p class="msg-ok">Operación realizada correctamente.</p>
  <?php endif; ?>

  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Stock</th><th>Creado</th><th></th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($productos)): ?>
      <tr><td colspan="7">No hay productos registrados todavía.</td></tr>
    <?php endif; ?>
    <?php foreach ($productos as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['nombre']) ?></td>
        <td><?= htmlspecialchars($p['descripcion']) ?></td>
        <td>$<?= number_format($p['precio'], 2) ?></td>
        <td><?= $p['stock'] ?></td>
        <td><?= $p['creado_en'] ?></td>
        <td>
          <a href="editar.php?id=<?= $p['id'] ?>">editar</a> ·
          <a href="eliminar.php?id=<?= $p['id'] ?>">borrar</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
