<?php
$titulo = $modo === 'crear' ? 'Nuevo producto' : 'Editar producto';
require __DIR__ . '/../layouts/base.php';

$accionUrl = $modo === 'crear'
    ? 'index.php?accion=crear'
    : 'index.php?accion=editar&id=' . $datos['id'];
?>
  <h1><?= $titulo ?></h1>
  <a href="index.php?accion=index">&larr; Volver al listado</a>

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

  <form method="POST" action="<?= $accionUrl ?>">
    <label>Nombre
      <input type="text" name="nombre" value="<?= htmlspecialchars($datos['nombre']) ?>" required>
    </label>

    <label>Descripción
      <textarea name="descripcion"><?= htmlspecialchars($datos['descripcion']) ?></textarea>
    </label>

    <label>Precio
      <input type="number" step="0.01" min="0" name="precio" value="<?= htmlspecialchars($datos['precio']) ?>" required>
    </label>

    <label>Stock
      <input type="number" step="1" min="0" name="stock" value="<?= htmlspecialchars($datos['stock']) ?>" required>
    </label>

    <button type="submit" class="btn"><?= $modo === 'crear' ? 'Guardar producto' : 'Guardar cambios' ?></button>
  </form>
<?php require __DIR__ . '/../layouts/base-fin.php'; ?>
