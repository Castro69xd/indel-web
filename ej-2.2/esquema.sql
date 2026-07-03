-- =====================================================
-- Ej 2.2 · Gestor de productos (CRUD con MySQL)
-- INDEL · Desarrollo Web con VS Code
-- =====================================================

CREATE DATABASE IF NOT EXISTS indel_inventario
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE indel_inventario;

CREATE TABLE IF NOT EXISTS productos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio      DECIMAL(10, 2) NOT NULL CHECK (precio >= 0),
    stock       INT NOT NULL DEFAULT 0,
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Cuaderno espiral', '100 hojas, rayado', 2.50, 120),
('Lapicero azul', 'Tinta gel, punta fina', 0.75, 340),
('Calculadora científica', 'Casio fx-82', 18.00, 15);
