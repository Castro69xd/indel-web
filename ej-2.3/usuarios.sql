-- =====================================================
-- Ej 2.3 · Sesiones y autenticación segura
-- INDEL · Desarrollo Web con VS Code
-- =====================================================

USE indel_inventario;

CREATE TABLE IF NOT EXISTS usuarios (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nombre        VARCHAR(100) NOT NULL,
    ultimo_login  DATETIME NULL,
    creado_en     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
