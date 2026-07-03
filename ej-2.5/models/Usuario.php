<?php
/**
 * Modelo Usuario.
 * Única responsabilidad: hablar con la tabla `usuarios`.
 */
class Usuario
{
    public function buscarPorEmail(string $email): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Crea un usuario nuevo. La contraseña ya debe venir hasheada. */
    public function registrar(string $email, string $passwordHash, string $nombre): int
    {
        $stmt = getDB()->prepare(
            'INSERT INTO usuarios (email, password_hash, nombre) VALUES (?, ?, ?)'
        );
        $stmt->execute([$email, $passwordHash, $nombre]);
        return (int) getDB()->lastInsertId();
    }

    public function actualizarUltimoLogin(int $id): void
    {
        getDB()->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
                ->execute([$id]);
    }
}
