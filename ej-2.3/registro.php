<?php
require '../ej-2.2/db.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email'] ?? '');
    $pwd    = $_POST['password'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');

    if ($nombre === '' || $email === '') {
        $error = 'Nombre y email son obligatorios.';
    } elseif (strlen($pwd) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres.';
    } else {
        try {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            getDB()->prepare(
                'INSERT INTO usuarios (email, password_hash, nombre) VALUES (?, ?, ?)'
            )->execute([$email, $hash, $nombre]);

            header('Location: login.php?registrado=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Ese email ya está registrado.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear cuenta · Inventario INDEL</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="auth-page">
    <div class="auth-card">
      <div class="auth-badge">🔐 Ej 2.3</div>
      <h1>Crear cuenta</h1>
      <p class="auth-sub">Regístrate para acceder al panel de inventario.</p>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="registro.php">
        <label>Nombre
          <input type="text" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
        </label>

        <label>Email
          <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </label>

        <label>Contraseña
          <input type="password" name="password" minlength="8" required>
          <span class="hint">Mínimo 8 caracteres</span>
        </label>

        <button type="submit" class="btn btn-primary">Crear cuenta</button>
      </form>

      <p class="auth-footer">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
  </div>
</body>
</html>
