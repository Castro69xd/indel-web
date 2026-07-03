<?php
$titulo = 'Iniciar sesión · Apuntes INDEL';
require __DIR__ . '/../layouts/base.php';
?>
  <div class="auth-page">
    <div class="auth-card">
      <h1>Iniciar sesión</h1>
      <p class="auth-sub">Ingresa tus credenciales para ver tus apuntes.</p>

      <?php if (isset($_GET['registrado'])): ?>
        <div class="alert alert-ok">Cuenta creada con éxito. Ahora inicia sesión.</div>
      <?php endif; ?>

      <?php if (!empty($errores)): ?>
        <div class="alert alert-error">
          <?php foreach ($errores as $e): ?>
            <p><?= htmlspecialchars($e) ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="index.php?accion=login">
        <label>Email
          <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
        </label>
        <label>Contraseña
          <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn btn-primary">Entrar</button>
      </form>

      <p class="auth-footer">¿No tienes cuenta? <a href="index.php?accion=registro">Regístrate</a></p>
    </div>
  </div>
<?php require __DIR__ . '/../layouts/base-fin.php'; ?>
