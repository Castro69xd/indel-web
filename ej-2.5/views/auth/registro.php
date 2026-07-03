<?php
$titulo = 'Crear cuenta · Apuntes INDEL';
require __DIR__ . '/../layouts/base.php';
?>
  <div class="auth-page">
    <div class="auth-card">
      <h1>Crear cuenta</h1>
      <p class="auth-sub">Regístrate para empezar a guardar tus apuntes.</p>

      <?php if (!empty($errores)): ?>
        <div class="alert alert-error">
          <?php foreach ($errores as $e): ?>
            <p><?= htmlspecialchars($e) ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="index.php?accion=registro">
        <label>Nombre
          <input type="text" name="nombre" value="<?= htmlspecialchars($datos['nombre']) ?>" required>
        </label>
        <label>Email
          <input type="email" name="email" value="<?= htmlspecialchars($datos['email']) ?>" required>
        </label>
        <label>Contraseña
          <input type="password" name="password" minlength="8" required>
          <span class="hint">Mínimo 8 caracteres</span>
        </label>
        <button type="submit" class="btn btn-primary">Crear cuenta</button>
      </form>

      <p class="auth-footer">¿Ya tienes cuenta? <a href="index.php?accion=login">Inicia sesión</a></p>
    </div>
  </div>
<?php require __DIR__ . '/../layouts/base-fin.php'; ?>
