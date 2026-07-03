<?php
/**
 * Modelo Apunte.
 * Única responsabilidad: hablar con la tabla `apuntes`.
 *
 * REGLA DE ORO: todo método recibe $usuarioId y lo usa en el WHERE.
 * Así un usuario nunca puede leer, editar ni borrar los apuntes de otro,
 * sin importar qué id le pasen por la URL.
 */
class Apunte
{
    public function deUsuario(int $usuarioId): array
    {
        $stmt = getDB()->prepare(
            'SELECT * FROM apuntes WHERE usuario_id = ? ORDER BY actualizado DESC'
        );
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    public function buscar(int $id, int $usuarioId): ?array
    {
        $stmt = getDB()->prepare(
            'SELECT * FROM apuntes WHERE id = ? AND usuario_id = ?'
        );
        $stmt->execute([$id, $usuarioId]);
        return $stmt->fetch() ?: null;
    }

    public function crear(int $usuarioId, array $datos): int
    {
        $stmt = getDB()->prepare(
            'INSERT INTO apuntes (usuario_id, titulo, materia, contenido)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$usuarioId, $datos['titulo'], $datos['materia'], $datos['contenido']]);
        return (int) getDB()->lastInsertId();
    }

    public function actualizar(int $id, int $usuarioId, array $datos): bool
    {
        $stmt = getDB()->prepare(
            'UPDATE apuntes
             SET titulo = ?, materia = ?, contenido = ?
             WHERE id = ? AND usuario_id = ?'
        );
        return $stmt->execute([
            $datos['titulo'], $datos['materia'], $datos['contenido'], $id, $usuarioId,
        ]);
    }

    public function eliminar(int $id, int $usuarioId): bool
    {
        $stmt = getDB()->prepare(
            'DELETE FROM apuntes WHERE id = ? AND usuario_id = ?'
        );
        return $stmt->execute([$id, $usuarioId]);
    }
}
