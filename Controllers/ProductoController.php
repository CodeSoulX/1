<?php
require_once __DIR__ . '/../Models/Producto.php';

class ProductoController {
    private $modelo;

    public function __construct() {
        try {
            $this->modelo = new Producto();
        } catch (Exception $e) {
            die("Error al conectar con la base de datos: " . $e->getMessage());
        }
    }

    // Mostrar lista de productos
    public function index() {
        try {
            // Verificar si hay búsqueda
            if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
                $this->buscar();
                return;
            }
            
            $productos = $this->modelo->obtenerTodos();
            require_once __DIR__ . '/../Views/productos/index.php';
        } catch (Exception $e) {
            die("Error al obtener productos: " . $e->getMessage());
        }
    }

    // Mostrar formulario de crear
    public function crear() {
        require_once __DIR__ . '/../Views/productos/crear.php';
    }

    // Guardar nuevo producto
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = htmlspecialchars($_POST['nombre'] ?? '');
            $descripcion = htmlspecialchars($_POST['descripcion'] ?? '');
            $precio = floatval($_POST['precio'] ?? 0);
            $cantidad = intval($_POST['cantidad'] ?? 0);
            $categoria = htmlspecialchars($_POST['categoria'] ?? '');

            // Validar que los campos no estén vacíos
            if (empty($nombre) || empty($precio) || empty($cantidad) || empty($categoria)) {
                $_SESSION['error'] = 'Por favor completa todos los campos requeridos';
                header('Location: index.php?accion=crear');
                return;
            }

            if ($this->modelo->crear($nombre, $descripcion, $precio, $cantidad, $categoria)) {
                $_SESSION['mensaje'] = 'Producto creado exitosamente';
                header('Location: index.php');
            } else {
                $_SESSION['error'] = 'Error al crear el producto';
                header('Location: index.php?accion=crear');
            }
        }
    }

    // Mostrar formulario de editar
    public function editar() {
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php');
            return;
        }

        $producto = $this->modelo->obtenerPorId($id);
        if (!$producto) {
            $_SESSION['error'] = 'Producto no encontrado';
            header('Location: index.php');
            return;
        }

        require_once __DIR__ . '/../Views/productos/editar.php';
    }

    // Actualizar producto
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $nombre = htmlspecialchars($_POST['nombre'] ?? '');
            $descripcion = htmlspecialchars($_POST['descripcion'] ?? '');
            $precio = floatval($_POST['precio'] ?? 0);
            $cantidad = intval($_POST['cantidad'] ?? 0);
            $categoria = htmlspecialchars($_POST['categoria'] ?? '');

            if (empty($nombre) || empty($precio) || empty($cantidad) || empty($categoria)) {
                $_SESSION['error'] = 'Por favor completa todos los campos requeridos';
                header("Location: index.php?accion=editar&id={$id}");
                return;
            }

            if ($this->modelo->actualizar($id, $nombre, $descripcion, $precio, $cantidad, $categoria)) {
                $_SESSION['mensaje'] = 'Producto actualizado exitosamente';
                header('Location: index.php');
            } else {
                $_SESSION['error'] = 'Error al actualizar el producto';
                header("Location: index.php?accion=editar&id={$id}");
            }
        }
    }

    // Eliminar producto
    public function eliminar() {
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php');
            return;
        }

        if ($this->modelo->eliminar($id)) {
            $_SESSION['mensaje'] = 'Producto eliminado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el producto';
        }

        header('Location: index.php');
    }

    // Buscar productos
    public function buscar() {
        $termino = htmlspecialchars($_GET['busqueda'] ?? '');
        if (empty($termino)) {
            header('Location: index.php');
            return;
        }

        $productos = $this->modelo->buscar($termino);
        require_once __DIR__ . '/../Views/productos/buscar.php';
    }
}
?>
