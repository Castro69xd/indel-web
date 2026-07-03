<?php
// Conexión a MySQL
$host   = 'localhost';
$user   = 'root';
$pass   = '';        // XAMPP no tiene contraseña por defecto
$db     = 'indel_web';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

$errores = [];
$valores = ['nombre' => '', 'email' => '', 'asunto' => '', 'mensaje' => ''];
$enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Sanitizar
    $valores['nombre']  = htmlspecialchars(trim($_POST['nombre']  ?? ''));
    $valores['email']   = htmlspecialchars(trim($_POST['email']   ?? ''));
    $valores['asunto']  = htmlspecialchars(trim($_POST['asunto']  ?? ''));
    $valores['mensaje'] = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

    // 2. Validar
    if (strlen($valores['nombre']) < 2) {
        $errores[] = 'El nombre debe tener al menos 2 caracteres.';
    }
    if (!filter_var($valores['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no tiene un formato válido.';
    }
    if (empty($valores['mensaje'])) {
        $errores[] = 'El mensaje no puede estar vacío.';
    }

    // 3. Si todo OK, guardar en MySQL
    if (empty($errores)) {
        $stmt = $conn->prepare(
            "INSERT INTO contactos (nombre, email, asunto, mensaje) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss',
            $valores['nombre'],
            $valores['email'],
            $valores['asunto'],
            $valores['mensaje']
        );
        $stmt->execute();
        $stmt->close();

        $enviado = true;
        $valores = array_fill_keys(array_keys($valores), '');
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contáctanos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 0 20px; }
        h1 { color: #333; }
        .errores { background: #fee; border: 1px solid #c33; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .errores ul { margin: 5px 0 0 20px; }
        .exito { background: #efe; border: 1px solid #3c3; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 20px; background: #333; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #555; }
    </style>
</head>
<body>
    <h1>Contáctanos</h1>

    <?php if (!empty($errores)): ?>
        <div class="errores">
            <strong>Errores en el formulario:</strong>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($enviado): ?>
        <div class="exito">Mensaje recibido correctamente. ¡Gracias por contactarnos!</div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="<?= $valores['nombre'] ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= $valores['email'] ?>">

        <label for="asunto">Asunto</label>
        <select id="asunto" name="asunto">
            <option value="">-- Selecciona --</option>
            <option value="Consulta general" <?= $valores['asunto'] === 'Consulta general' ? 'selected' : '' ?>>Consulta general</option>
            <option value="Soporte tecnico"  <?= $valores['asunto'] === 'Soporte tecnico'  ? 'selected' : '' ?>>Soporte técnico</option>
            <option value="Ventas"           <?= $valores['asunto'] === 'Ventas'           ? 'selected' : '' ?>>Ventas</option>
        </select>

        <label for="mensaje">Mensaje</label>
        <textarea id="mensaje" name="mensaje" rows="5"><?= $valores['mensaje'] ?></textarea>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>