<?php
require_once __DIR__ . '/../Config/Database.php';

class Producto {
    private $conn;
    private $tabla = 'productos';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Obtener todos los productos
    public function obtenerTodos() {
        $query = "SELECT * FROM {$this->tabla} ORDER BY id DESC";
        $resultado = $this->conn->query($query);
        return $resultado;
    }

    // Obtener un producto por ID
    public function obtenerPorId($id) {
        $query = "SELECT * FROM {$this->tabla} WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Crear un nuevo producto
    public function crear($nombre, $descripcion, $precio, $cantidad, $categoria) {
        $query = "INSERT INTO {$this->tabla} (nombre, descripcion, precio, cantidad, categoria, fecha_creacion) 
                  VALUES (?, ?, ?, ?, ?, NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $cantidad, $categoria);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Actualizar un producto
    public function actualizar($id, $nombre, $descripcion, $precio, $cantidad, $categoria) {
        $query = "UPDATE {$this->tabla} SET nombre = ?, descripcion = ?, precio = ?, cantidad = ?, categoria = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssdisi", $nombre, $descripcion, $precio, $cantidad, $categoria, $id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Eliminar un producto
    public function eliminar($id) {
        $query = "DELETE FROM {$this->tabla} WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Buscar productos
    public function buscar($termino) {
        $query = "SELECT * FROM {$this->tabla} WHERE nombre LIKE ? OR descripcion LIKE ? OR categoria LIKE ? ORDER BY id DESC";
        $busqueda = "%{$termino}%";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sss", $busqueda, $busqueda, $busqueda);
        $stmt->execute();
        
        return $stmt->get_result();
    }
}
?>
