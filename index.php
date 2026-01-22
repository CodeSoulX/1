<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Incluir el controlador
    require_once __DIR__ . '/Controllers/ProductoController.php';

    // Crear una instancia del controlador
    $controller = new ProductoController();

    // Obtener la acción desde la URL
    $accion = isset($_GET['accion']) ? $_GET['accion'] : 'index';

    // Ejecutar la acción correspondiente
    switch ($accion) {
        case 'index':
            $controller->index();
            break;
        case 'crear':
            $controller->crear();
            break;
        case 'guardar':
            $controller->guardar();
            break;
        case 'editar':
            $controller->editar();
            break;
        case 'actualizar':
            $controller->actualizar();
            break;
        case 'eliminar':
            $controller->eliminar();
            break;
        case 'buscar':
            $controller->buscar();
            break;
        default:
            $controller->index();
            break;
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    echo "<br>Archivo: " . $e->getFile();
    echo "<br>Línea: " . $e->getLine();
}
?>
