<?php
// index.php — punto de entrada único (router)
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/models/Usuario.php';
require_once __DIR__ . '/models/Apunte.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ApunteController.php';

$accion = $_GET['accion'] ?? 'home';

$auth    = new AuthController();
$apuntes = new ApunteController();

match ($accion) {
    'home'             => require __DIR__ . '/views/home.php',
    'registro'         => $auth->registro(),
    'login'            => $auth->login(),
    'logout'           => $auth->logout(),
    'apuntes'          => $apuntes->index(),
    'apunte-ver'       => $apuntes->ver($_GET['id'] ?? null),
    'apunte-crear'     => $apuntes->crear(),
    'apunte-editar'    => $apuntes->editar($_GET['id'] ?? null),
    'apunte-eliminar'  => $apuntes->eliminar($_GET['id'] ?? null),
    default            => http_response_code(404),
};
