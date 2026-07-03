<?php
/**
 * Controlador de apuntes.
 * Todas las acciones exigen sesión activa (requireLogin) y todas las
 * consultas al modelo pasan el usuario_id de la sesión, nunca uno
 * que venga del formulario o de la URL.
 */
class ApunteController
{
    private Apunte $modelo;

    public function __construct()
    {
        $this->modelo = new Apunte();
    }

    public function index(): void
    {
        requireLogin();
        $usuario = currentUser();
        $apuntes = $this->modelo->deUsuario($usuario['id']);
        require __DIR__ . '/../views/apuntes/index.php';
    }

    public function ver(?string $id): void
    {
        requireLogin();
        $usuario = currentUser();
        $apunte = $this->modelo->buscar((int) $id, $usuario['id']);

        if (!$apunte) {
            header('Location: index.php?accion=apuntes');
            exit;
        }

        require __DIR__ . '/../views/apuntes/ver.php';
    }

    public function crear(): void
    {
        requireLogin();
        $usuario = currentUser();
        $errores = [];
        $datos = ['titulo' => '', 'materia' => '', 'contenido' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->datosDelFormulario();
            $errores = $this->validar($datos);

            if (empty($errores)) {
                $this->modelo->crear($usuario['id'], $datos);
                header('Location: index.php?accion=apuntes&ok=1');
                exit;
            }
        }

        $modo = 'crear';
        require __DIR__ . '/../views/apuntes/form.php';
    }

    public function editar(?string $id): void
    {
        requireLogin();
        $usuario = currentUser();
        $apunte = $this->modelo->buscar((int) $id, $usuario['id']);

        if (!$apunte) {
            header('Location: index.php?accion=apuntes');
            exit;
        }

        $errores = [];
        $datos = $apunte;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->datosDelFormulario();
            $errores = $this->validar($datos);

            if (empty($errores)) {
                $this->modelo->actualizar((int) $id, $usuario['id'], $datos);
                header('Location: index.php?accion=apuntes&ok=1');
                exit;
            }

            $datos['id'] = $id;
        }

        $modo = 'editar';
        require __DIR__ . '/../views/apuntes/form.php';
    }

    public function eliminar(?string $id): void
    {
        requireLogin();
        $usuario = currentUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->eliminar((int) $id, $usuario['id']);
        }

        header('Location: index.php?accion=apuntes&ok=1');
        exit;
    }

    private function datosDelFormulario(): array
    {
        return [
            'titulo'    => trim($_POST['titulo'] ?? ''),
            'materia'   => trim($_POST['materia'] ?? ''),
            'contenido' => trim($_POST['contenido'] ?? ''),
        ];
    }

    private function validar(array $datos): array
    {
        $errores = [];
        if ($datos['titulo'] === '') {
            $errores[] = 'El título es obligatorio.';
        }
        if ($datos['contenido'] === '') {
            $errores[] = 'El contenido no puede estar vacío.';
        }
        return $errores;
    }
}
