<?php
// index.php — punto de entrada único
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/controllers/ProductoController.php';

$accion = $_GET['accion'] ?? 'index';
$ctrl = new ProductoController();

match ($accion) {
    'index'    => $ctrl->index(),
    'crear'    => $ctrl->crear(),
    'editar'   => $ctrl->editar($_GET['id'] ?? null),
    'eliminar' => $ctrl->eliminar($_GET['id'] ?? null),
    default    => http_response_code(404),
};
