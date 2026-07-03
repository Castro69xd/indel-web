<?php
require 'auth.php';
requireLogin();
require '../ej-2.2/db.php';

$user = currentUser();

// Traer datos completos del usuario (incluyendo último login) desde la BD
$stmt = getDB()->prepare('SELECT * FROM usuarios WHERE id = ?');
$stmt->execute([$user['id']]);
$datos = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel · Inventario INDEL</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="panel-page">
    <header class="panel-header">
      <div>
        <span class="panel-eyebrow">Sesión activa</span>
        <h1>Hola, <?= htmlspecialchars($datos['nombre']) ?> 👋</h1>
      </div>
      <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
    </header>

    <div class="panel-grid">
      <div class="panel-card">
        <span class="panel-icon">🕒</span>
        <h3>Último acceso</h3>
        <p>
          <?= $datos['ultimo_login']
              ? date('d/m/Y H:i', strtotime($datos['ultimo_login']))
              : 'Primer inicio de sesión' ?>
        </p>
      </div>

      <div class="panel-card">
        <span class="panel-icon">✉️</span>
        <h3>Email</h3>
        <p><?= htmlspecialchars($datos['email']) ?></p>
      </div>

      <div class="panel-card">
        <span class="panel-icon">📦</span>
        <h3>Inventario</h3>
        <p><a href="../ej-2.2/index.php">Ir al gestor de productos →</a></p>
      </div>
    </div>
  </div>
</body>
</html>
