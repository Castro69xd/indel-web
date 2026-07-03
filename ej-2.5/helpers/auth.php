<?php
/**
 * Helper central de autenticación.
 * Inclúyelo en cualquier archivo que necesite verificar sesión.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?accion=login');
        exit;
    }
}

function currentUser(): ?array {
    return isset($_SESSION['user_id'])
        ? ['id' => $_SESSION['user_id'], 'nombre' => $_SESSION['nombre']]
        : null;
}
