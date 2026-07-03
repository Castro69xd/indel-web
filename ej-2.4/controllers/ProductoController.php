<?php
/**
 * Controlador de productos.
 * Única responsabilidad: recibir la petición, hablar con el modelo,
 * y decidir qué vista mostrar. No contiene SQL ni HTML.
 */
class ProductoController
{
    private Producto $modelo;

    public function __construct()
    {
        $this->modelo = new Producto();
    }

    public function index(): void
    {
        $productos = $this->modelo->todos();
        require __DIR__ . '/../views/productos/index.php';
    }

    public function crear(): void
    {
        $errores = [];
        $datos = ['nombre' => '', 'descripcion' => '', 'precio' => '', 'stock' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->datosDelFormulario();
            $errores = $this->validar($datos);

            if (empty($errores)) {
                $this->modelo->crear($datos);
                header('Location: index.php?accion=index&ok=1');
                exit;
            }
        }

        $modo = 'crear';
        require __DIR__ . '/../views/productos/form.php';
    }

    public function editar(?string $id): void
    {
        $id = (int) $id;
        $producto = $this->modelo->buscar($id);

        if (!$producto) {
            header('Location: index.php?accion=index');
            exit;
        }

        $errores = [];
        $datos = $producto;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->datosDelFormulario();
            $errores = $this->validar($datos);

            if (empty($errores)) {
                $this->modelo->actualizar($id, $datos);
                header('Location: index.php?accion=index&ok=1');
                exit;
            }
        }

        $modo = 'editar';
        require __DIR__ . '/../views/productos/form.php';
    }

    public function eliminar(?string $id): void
    {
        $id = (int) $id;
        $producto = $this->modelo->buscar($id);

        if (!$producto) {
            header('Location: index.php?accion=index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->eliminar($id);
            header('Location: index.php?accion=index&ok=1');
            exit;
        }

        require __DIR__ . '/../views/productos/confirmar-eliminar.php';
    }

    /** Lee y limpia los datos del formulario desde $_POST */
    private function datosDelFormulario(): array
    {
        return [
            'nombre'      => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio'      => $_POST['precio'] ?? '',
            'stock'       => $_POST['stock'] ?? '',
        ];
    }

    /** Validación server-side básica, reutilizada por crear() y editar() */
    private function validar(array $datos): array
    {
        $errores = [];
        if ($datos['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        if (!is_numeric($datos['precio']) || $datos['precio'] < 0) {
            $errores[] = 'El precio debe ser un número mayor o igual a 0.';
        }
        if (!is_numeric($datos['stock']) || $datos['stock'] < 0) {
            $errores[] = 'El stock debe ser un número entero mayor o igual a 0.';
        }
        return $errores;
    }
}
