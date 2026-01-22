-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS inventarios;
USE inventarios;

-- Crear la tabla de productos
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

-- Insertar algunos productos de ejemplo
INSERT INTO productos (nombre, descripcion, precio, cantidad, categoria) VALUES
('Laptop Dell XPS 13', 'Laptop ultradelgada con procesador Intel i7, 16GB RAM, 512GB SSD', 1299.99, 15, 'Electrónica'),
('Mouse Logitech MX Master 3', 'Mouse inalámbrico de alta precisión para productividad', 99.99, 32, 'Electrónica'),
('Teclado Mecánico RGB', 'Teclado mecánico con switches Cherry MX, retroiluminación RGB', 149.99, 8, 'Electrónica'),
('Monitor LG UltraWide 34"', 'Monitor ultraancho 34" 3440x1440 para multitarea', 799.99, 5, 'Electrónica'),
('Camiseta Básica Negra', 'Camiseta de algodón 100% color negro', 15.99, 50, 'Ropa'),
('Pantalón Jeans Azul', 'Jeans ajustado azul oscuro para hombre', 45.99, 25, 'Ropa'),
('Zapatillas Deportivas', 'Zapatillas para correr con suela antideslizante', 79.99, 12, 'Deportes'),
('Libro: Clean Code', 'Libro de programación sobre código limpio', 39.99, 18, 'Libros'),
('Lámpara LED Ajustable', 'Lámpara de escritorio LED con control de brillo', 34.99, 7, 'Hogar'),
('Organizador de Escritorio', 'Organizador de madera para papelería', 22.50, 20, 'Hogar');
