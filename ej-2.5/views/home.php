<?php
$titulo = 'Apuntes INDEL — organiza tus notas de clase';
require __DIR__ . '/layouts/base.php';
?>
  <section class="hero">
    <span class="hero-eyebrow">Proyecto integrador · Ej 2.5</span>
    <h1>Tus apuntes de clase, siempre a la mano</h1>
    <p class="hero-lede">
      Apuntes INDEL es un mini-sistema de gestión académica: crea una cuenta,
      guarda tus apuntes por materia y accede a ellos desde cualquier
      navegador. Cada usuario ve únicamente sus propios apuntes.
    </p>
    <div class="hero-actions">
      <a href="index.php?accion=registro" class="btn btn-primary">Crear cuenta gratis</a>
      <a href="index.php?accion=login" class="btn btn-ghost">Ya tengo cuenta</a>
    </div>
  </section>

  <section class="features">
    <div class="feature-card">
      <span class="feature-icon">🔐</span>
      <h3>Cuentas seguras</h3>
      <p>Contraseñas hasheadas con bcrypt. Nunca se guardan en texto plano.</p>
    </div>
    <div class="feature-card">
      <span class="feature-icon">📚</span>
      <h3>Organiza por materia</h3>
      <p>Cada apunte tiene título, materia y contenido, ordenado por fecha.</p>
    </div>
    <div class="feature-card">
      <span class="feature-icon">🔍</span>
      <h3>Búsqueda en vivo</h3>
      <p>Filtra tus apuntes mientras escribes, sin recargar la página.</p>
    </div>
  </section>
<?php require __DIR__ . '/layouts/base-fin.php'; ?>
