<?php
/**
 * Layout base. Se incluye al inicio y al final de cada vista
 * usando $titulo como variable de entrada.
 * Uso:
 *   $titulo = 'Mi página';
 *   require __DIR__ . '/../layouts/base.php';
 *   ... contenido ...
 *   require __DIR__ . '/../layouts/base-fin.php';
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($titulo ?? 'Inventario INDEL') ?></title>
<link rel="stylesheet" href="public/styles.css">
</head>
<body>
  <div class="layout">
