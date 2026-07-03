<?php
$titulo = 'Eliminar producto';
require __DIR__ . '/../layouts/base.php';
?>
  <h1>¿Eliminar este producto?</h1>
  <a href="index.php?accion=index">&larr; Cancelar y volver</a>

  <div class="confirmacion">
    <p><strong>Nombre:</strong> <?= htmlspecialchars($producto['nombre']) ?></p>
    <p><strong>Precio:</strong> $<?= number_format($producto['precio'], 2) ?></p>
    <p><strong>Stock:</strong> <?= $producto['stock'] ?></p>

    <form method="POST" action="index.php?accion=eliminar&id=<?= $producto['id'] ?>">
      <button type="submit" class="btn btn-danger">Sí, eliminar</button>
    </form>
  </div>
<?php require __DIR__ . '/../layouts/base-fin.php'; ?>
