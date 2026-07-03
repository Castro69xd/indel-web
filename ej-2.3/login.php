<?php
session_start();
require '../ej-2.2/db.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd   = $_POST['password'] ?? '';

    $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pwd, $user['password_hash'])) {
        // Credenciales OK — iniciar sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nombre']  = $user['nombre'];

        // Actualizar último login
        getDB()->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
                  ->execute([$user['id']]);

        header('Location: panel.php');
        exit;
    } else {
        $error = 'Email o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar sesión · Inventario INDEL</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="auth-page">
    <div class="auth-card">
      <div class="auth-badge">🔐 Ej 2.3</div>
      <h1>Iniciar sesión</h1>
      <p class="auth-sub">Ingresa tus credenciales para acceder al panel.</p>

      <?php if (isset($_GET['registrado'])): ?>
        <div class="alert alert-ok">Cuenta creada con éxito. Ahora inicia sesión.</div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <label>Email
          <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </label>

        <label>Contraseña
          <input type="password" name="password" required>
        </label>

        <button type="submit" class="btn btn-primary">Entrar</button>
      </form>

      <p class="auth-footer">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
    </div>
  </div>
</body>
</html>
