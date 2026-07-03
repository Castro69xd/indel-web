<?php
$titulo = 'Inventario INDEL';
require __DIR__ . '/../layouts/base.php';
?>
  <h1>Inventario INDEL</h1>
  <a class="btn" href="index.php?accion=crear">+ Nuevo producto</a>

  <?php if (isset($_GET['ok'])): ?>
    <p class="msg-ok">Operación realizada correctamente.</p>
  <?php endif; ?>

  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Stock</th><th></th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($productos)): ?>
      <tr><td colspan="6">No hay productos registrados todavía.</td></tr>
    <?php endif; ?>
    <?php foreach ($productos as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['nombre']) ?></td>
        <td><?= htmlspecialchars($p['descripcion']) ?></td>
        <td>$<?= number_format($p['precio'], 2) ?></td>
        <td><?= $p['stock'] ?></td>
        <td>
          <a href="index.php?accion=editar&id=<?= $p['id'] ?>">editar</a> ·
          <a href="index.php?accion=eliminar&id=<?= $p['id'] ?>">borrar</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php require __DIR__ . '/../layouts/base-fin.php'; ?>
