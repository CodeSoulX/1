<?php
require_once __DIR__ . '/Config/Database.php';

$db = new Database();
$conn = $db->connect();

// Script SQL para crear la base de datos y tabla
$sql = "
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    cantidad INT NOT NULL DEFAULT 0,
    categoria VARCHAR(50) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_categoria (categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
";

if ($conn->multi_query($sql)) {
    echo "<div style='padding: 20px; background-color: #d4edda; color: #155724; border-radius: 5px; text-align: center;'>
            <h2>✓ Base de datos configurada exitosamente</h2>
            <p>La tabla de productos ha sido creada correctamente.</p>
            <a href='index.php' style='display: inline-block; padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 3px; margin-top: 10px;'>
                Ir al Sistema de Inventarios
            </a>
          </div>";
} else {
    echo "<div style='padding: 20px; background-color: #f8d7da; color: #721c24; border-radius: 5px; text-align: center;'>
            <h2>✗ Error en la configuración</h2>
            <p>Error: " . $conn->error . "</p>
            <p>Asegúrate de que la base de datos 'inventarios' existe en tu servidor MySQL.</p>
          </div>";
}

$conn->close();
?>
