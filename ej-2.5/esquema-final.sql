-- =====================================================
-- Ej 2.5 · Proyecto integrador — Apuntes INDEL
-- INDEL · Desarrollo Web con VS Code
-- =====================================================

CREATE DATABASE IF NOT EXISTS indel_apuntes
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE indel_apuntes;

-- ---------------------------------------------------
-- Tabla usuarios
-- ---------------------------------------------------
CREATE TABLE usuarios (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nombre        VARCHAR(100) NOT NULL,
    ultimo_login  DATETIME NULL,
    creado_en     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------
-- Tabla apuntes (cada apunte pertenece a un usuario)
-- ---------------------------------------------------
CREATE TABLE apuntes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT NOT NULL,
    titulo      VARCHAR(200) NOT NULL,
    materia     VARCHAR(100),
    contenido   TEXT NOT NULL,
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE INDEX idx_apuntes_usuario ON apuntes(usuario_id);

-- ---------------------------------------------------
-- Datos seed (opcional)
-- ---------------------------------------------------
-- IMPORTANTE: las contraseñas NUNCA se hashean manualmente en SQL.
-- El hash correcto lo genera PHP con password_hash() cuando alguien
-- se registra desde el formulario real (ver 1. Primer usuario).
--
-- Pasos para tener datos de ejemplo:
--   1. Registra tu primer usuario en:
--      http://localhost/.../ej-2.5/index.php?accion=registro
--   2. Ve a phpMyAdmin -> tabla usuarios -> copia el id que te asignó.
--   3. Reemplaza <ID_DE_TU_USUARIO> abajo por ese número y ejecuta
--      este bloque en la pestaña "SQL" de phpMyAdmin para tener
--      apuntes de ejemplo:

-- INSERT INTO apuntes (usuario_id, titulo, materia, contenido) VALUES
-- (<ID_DE_TU_USUARIO>, 'Repaso Estructura de Datos — Pilas y Colas', 'Programación II', 'Una pila (stack) sigue el orden LIFO...'),
-- (<ID_DE_TU_USUARIO>, 'SQL — JOINs y subconsultas', 'Bases de Datos I', 'INNER JOIN devuelve solo las filas que coinciden...'),
-- (<ID_DE_TU_USUARIO>, 'CSS Grid — grid-template-areas', 'Diseño Web', 'grid-template-areas permite nombrar regiones del layout...');
