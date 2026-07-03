<?php
/**
 * Conexión PDO reutilizable a la base de datos indel_inventario.
 * Se usa "static" para que la conexión se cree una sola vez por request.
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=indel_inventario;charset=utf8mb4',
            'root',
            '', // en XAMPP el usuario root no tiene contraseña por defecto
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}
