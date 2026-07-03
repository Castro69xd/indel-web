<?php
/**
 * Layout base — header.
 * Variables de entrada esperadas: $titulo
 * Uso en cada vista:
 *   $titulo = 'Mi página';
 *   require __DIR__ . '/../layouts/base.php';
 *   ... contenido ...
 *   require __DIR__ . '/../layouts/base-fin.php';
 */
$usuarioActual = currentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($titulo ?? 'Apuntes INDEL') ?></title>
<link rel="stylesheet" href="public/css/styles.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php">📓 Apuntes INDEL</a>
    <nav class="site-nav">
      <?php if ($usuarioActual): ?>
        <span class="nav-user">👤 <?= htmlspecialchars($usuarioActual['nombre']) ?></span>
        <a href="index.php?accion=apuntes">Mis apuntes</a>
        <a href="index.php?accion=logout" class="nav-logout">Cerrar sesión</a>
      <?php else: ?>
        <a href="index.php?accion=login">Iniciar sesión</a>
        <a href="index.php?accion=registro" class="btn-nav">Registrarse</a>
      <?php endif; ?>
    </nav>
  </header>
  <main class="site-main">
