<?php
$titulo = $modo === 'crear' ? 'Nuevo apunte' : 'Editar apunte';
require __DIR__ . '/../layouts/base.php';

$accionUrl = $modo === 'crear'
    ? 'index.php?accion=apunte-crear'
    : 'index.php?accion=apunte-editar&id=' . $datos['id'];
?>
  <div class="panel-header">
    <div>
      <span class="panel-eyebrow"><?= $modo === 'crear' ? 'Nuevo' : 'Editar' ?></span>
      <h1><?= $titulo ?></h1>
    </div>
    <a href="index.php?accion=apuntes" class="btn btn-ghost">&larr; Volver</a>
  </div>

  <?php if (!empty($errores)): ?>
    <div class="alert alert-error">
      <?php foreach ($errores as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="<?= $accionUrl ?>" class="apunte-form">
    <label>Título
      <input type="text" name="titulo" value="<?= htmlspecialchars($datos['titulo']) ?>" required>
    </label>

    <label>Materia
      <input type="text" name="materia" value="<?= htmlspecialchars($datos['materia'] ?? '') ?>" placeholder="Ej. Programación II">
    </label>

    <label>Contenido
      <textarea name="contenido" id="contenido-apunte" rows="10" required><?= htmlspecialchars($datos['contenido']) ?></textarea>
      <span class="hint"><span id="contador-caracteres">0</span> caracteres</span>
    </label>

    <button type="submit" class="btn btn-primary">
      <?= $modo === 'crear' ? 'Guardar apunte' : 'Guardar cambios' ?>
    </button>
  </form>
<?php require __DIR__ . '/../layouts/base-fin.php'; ?>
<script src="public/js/app.js"></script>
