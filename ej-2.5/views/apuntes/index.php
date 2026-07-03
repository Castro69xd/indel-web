<?php
$titulo = 'Mis apuntes · Apuntes INDEL';
require __DIR__ . '/../layouts/base.php';
?>
  <div class="panel-header">
    <div>
      <span class="panel-eyebrow">Panel privado</span>
      <h1>Mis apuntes · <?= count($apuntes) ?> entradas</h1>
    </div>
    <a href="index.php?accion=apunte-crear" class="btn btn-primary">+ Nuevo apunte</a>
  </div>

  <?php if (isset($_GET['ok'])): ?>
    <p class="msg-ok">Operación realizada correctamente.</p>
  <?php endif; ?>

  <input
    type="search"
    id="buscador-apuntes"
    class="buscador"
    placeholder="Buscar por título o materia..."
    autocomplete="off"
  >

  <div class="apuntes-grid" id="lista-apuntes">
    <?php if (empty($apuntes)): ?>
      <p class="vacio">Todavía no tienes apuntes. Crea el primero.</p>
    <?php endif; ?>

    <?php foreach ($apuntes as $a): ?>
      <article class="apunte-card" data-titulo="<?= htmlspecialchars(mb_strtolower($a['titulo'])) ?>" data-materia="<?= htmlspecialchars(mb_strtolower($a['materia'] ?? '')) ?>">
        <h3><a href="index.php?accion=apunte-ver&id=<?= $a['id'] ?>"><?= htmlspecialchars($a['titulo']) ?></a></h3>
        <p class="apunte-meta">
          <?= $a['materia'] ? htmlspecialchars($a['materia']) . ' · ' : '' ?>
          actualizado <?= date('d/m/Y H:i', strtotime($a['actualizado'])) ?>
        </p>
        <div class="apunte-actions">
          <a href="index.php?accion=apunte-editar&id=<?= $a['id'] ?>">Editar</a>
          <button
            type="button"
            class="btn-eliminar"
            data-id="<?= $a['id'] ?>"
            data-titulo="<?= htmlspecialchars($a['titulo']) ?>"
          >Eliminar</button>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <p class="sin-resultados" id="sin-resultados" hidden>No hay apuntes que coincidan con tu búsqueda.</p>

  <!-- Modal de confirmación elegante (sin usar confirm() del navegador) -->
  <div class="modal-overlay" id="modal-eliminar" hidden>
    <div class="modal-box">
      <h3>¿Eliminar este apunte?</h3>
      <p id="modal-titulo-apunte"></p>
      <form method="POST" id="form-eliminar" action="index.php?accion=apunte-eliminar">
        <div class="modal-actions">
          <button type="button" class="btn btn-ghost" id="modal-cancelar">Cancelar</button>
          <button type="submit" class="btn btn-danger">Sí, eliminar</button>
        </div>
      </form>
    </div>
  </div>

<?php require __DIR__ . '/../layouts/base-fin.php'; ?>
<script src="public/js/app.js"></script>
