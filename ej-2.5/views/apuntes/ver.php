<?php
$titulo = $apunte['titulo'] . ' · Apuntes INDEL';
require __DIR__ . '/../layouts/base.php';
?>
  <div class="panel-header">
    <div>
      <span class="panel-eyebrow"><?= htmlspecialchars($apunte['materia'] ?: 'Sin materia') ?></span>
      <h1><?= htmlspecialchars($apunte['titulo']) ?></h1>
    </div>
    <a href="index.php?accion=apuntes" class="btn btn-ghost">&larr; Volver</a>
  </div>

  <p class="apunte-meta">
    Creado <?= date('d/m/Y H:i', strtotime($apunte['creado_en'])) ?>
    · actualizado <?= date('d/m/Y H:i', strtotime($apunte['actualizado'])) ?>
  </p>

  <article class="apunte-detalle">
    <?= nl2br(htmlspecialchars($apunte['contenido'])) ?>
  </article>

  <div class="apunte-actions">
    <a href="index.php?accion=apunte-editar&id=<?= $apunte['id'] ?>" class="btn btn-primary">Editar</a>
  </div>
<?php require __DIR__ . '/../layouts/base-fin.php'; ?>
