<?php
/**
 * Controlador de autenticación.
 * Orquesta el modelo Usuario y las vistas de auth/.
 */
class AuthController
{
    private Usuario $modelo;

    public function __construct()
    {
        $this->modelo = new Usuario();
    }

    public function registro(): void
    {
        $errores = [];
        $datos = ['nombre' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos['nombre'] = trim($_POST['nombre'] ?? '');
            $datos['email']  = trim($_POST['email'] ?? '');
            $pwd = $_POST['password'] ?? '';

            if ($datos['nombre'] === '' || $datos['email'] === '') {
                $errores[] = 'Nombre y email son obligatorios.';
            }
            if (strlen($pwd) < 8) {
                $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
            }

            if (empty($errores)) {
                if ($this->modelo->buscarPorEmail($datos['email'])) {
                    $errores[] = 'Ese email ya está registrado.';
                } else {
                    $hash = password_hash($pwd, PASSWORD_DEFAULT);
                    $this->modelo->registrar($datos['email'], $hash, $datos['nombre']);
                    header('Location: index.php?accion=login&registrado=1');
                    exit;
                }
            }
        }

        require __DIR__ . '/../views/auth/registro.php';
    }

    public function login(): void
    {
        $errores = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pwd   = $_POST['password'] ?? '';

            $user = $this->modelo->buscarPorEmail($email);

            if ($user && password_verify($pwd, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nombre']  = $user['nombre'];
                $this->modelo->actualizarUltimoLogin($user['id']);

                header('Location: index.php?accion=apuntes');
                exit;
            }

            $errores[] = 'Email o contraseña incorrectos.';
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?accion=login');
        exit;
    }
}
