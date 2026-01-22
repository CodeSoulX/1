# Documentación Técnica - Sistema de Inventarios MVC

## 📋 Tabla de Contenidos

1. [Arquitectura](#arquitectura)
2. [Base de Datos](#base-de-datos)
3. [Modelos](#modelos)
4. [Controladores](#controladores)
5. [Vistas](#vistas)
6. [Flujo de Datos](#flujo-de-datos)
7. [Métodos y Funciones](#métodos-y-funciones)

---

## Arquitectura

El proyecto sigue el patrón **MVC (Modelo-Vista-Controlador)**:

```
Usuario
   ↓
index.php (Router)
   ↓
ProductoController (Controlador)
   ↓
Producto (Modelo)
   ↓
Database (Conexión)
   ↓
MySQL
```

### Componentes:

- **Views (Vistas)**: Presentan datos al usuario
- **Controllers (Controladores)**: Procesan las acciones del usuario
- **Models (Modelos)**: Interactúan con la base de datos
- **Config (Configuración)**: Conexión y constantes

---

## Base de Datos

### Tabla: `productos`

```sql
CREATE TABLE productos (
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
);
```

### Campos:

| Campo                | Tipo          | Descripción              |
| -------------------- | ------------- | ------------------------ |
| `id`                 | INT           | Identificador único (PK) |
| `nombre`             | VARCHAR(100)  | Nombre del producto      |
| `descripcion`        | TEXT          | Descripción detallada    |
| `precio`             | DECIMAL(10,2) | Precio unitario          |
| `cantidad`           | INT           | Stock disponible         |
| `categoria`          | VARCHAR(50)   | Categoría del producto   |
| `fecha_creacion`     | TIMESTAMP     | Fecha de creación        |
| `fecha_modificacion` | TIMESTAMP     | Última modificación      |

---

## Modelos

### Clase: `Producto`

**Archivo**: `Models/Producto.php`

#### Propiedades:

```php
private $conn;           // Conexión a la BD
private $tabla = 'productos';  // Nombre de la tabla
```

#### Métodos Públicos:

##### 1. `obtenerTodos()`

```php
public function obtenerTodos()
```

**Descripción**: Obtiene todos los productos ordenados descendentemente.

**Retorna**: `mysqli_result` - Resultado de la consulta

**Ejemplo de uso**:

```php
$productos = $modelo->obtenerTodos();
while ($producto = $productos->fetch_assoc()) {
    echo $producto['nombre'];
}
```

##### 2. `obtenerPorId($id)`

```php
public function obtenerPorId($id)
```

**Parámetros**:

- `$id` (int): ID del producto

**Retorna**: Array asociativo o null

**Ejemplo**:

```php
$producto = $modelo->obtenerPorId(5);
echo $producto['nombre'];
```

##### 3. `crear($nombre, $descripcion, $precio, $cantidad, $categoria)`

```php
public function crear($nombre, $descripcion, $precio, $cantidad, $categoria)
```

**Parámetros**:

- `$nombre` (string): Nombre del producto
- `$descripcion` (string): Descripción
- `$precio` (float): Precio unitario
- `$cantidad` (int): Stock inicial
- `$categoria` (string): Categoría

**Retorna**: Boolean (true si se creó exitosamente)

**Ejemplo**:

```php
$resultado = $modelo->crear(
    "Laptop",
    "Laptop de alta potencia",
    1200.00,
    10,
    "Electrónica"
);
```

##### 4. `actualizar($id, $nombre, $descripcion, $precio, $cantidad, $categoria)`

```php
public function actualizar($id, $nombre, $descripcion, $precio, $cantidad, $categoria)
```

**Parámetros**: Similares a `crear()` + `$id`

**Retorna**: Boolean

##### 5. `eliminar($id)`

```php
public function eliminar($id)
```

**Parámetros**:

- `$id` (int): ID del producto a eliminar

**Retorna**: Boolean

##### 6. `buscar($termino)`

```php
public function buscar($termino)
```

**Parámetros**:

- `$termino` (string): Término a buscar

**Retorna**: `mysqli_result`

**Busca en**: nombre, descripción, categoría

---

## Controladores

### Clase: `ProductoController`

**Archivo**: `Controllers/ProductoController.php`

#### Métodos Públicos:

##### 1. `index()`

Muestra la lista de todos los productos.

**URL**: `index.php`

**Incluye**: `Views/productos/index.php`

##### 2. `crear()`

Muestra el formulario para crear un nuevo producto.

**URL**: `index.php?accion=crear`

**Incluye**: `Views/productos/crear.php`

##### 3. `guardar()`

Procesa el formulario de creación.

**Método**: POST

**URL**: `index.php?accion=guardar`

**Parámetros POST**:

```
nombre        (string, requerido)
descripcion   (string, opcional)
precio        (float, requerido)
cantidad      (int, requerido)
categoria     (string, requerido)
```

**Validaciones**:

- Campos requeridos no vacíos
- htmlspecialchars() para seguridad
- Tipos de datos correctos

##### 4. `editar()`

Muestra el formulario de edición.

**URL**: `index.php?accion=editar&id=X`

**Incluye**: `Views/productos/editar.php`

##### 5. `actualizar()`

Procesa la actualización de un producto.

**Método**: POST

**URL**: `index.php?accion=actualizar`

**Parámetros POST**: Igual a `guardar()` + `id`

##### 6. `eliminar()`

Elimina un producto.

**URL**: `index.php?accion=eliminar&id=X`

**Confirmación**: Requerida en el navegador

##### 7. `buscar()`

Busca productos por término.

**URL**: `index.php?accion=buscar&busqueda=TERMINO`

**Incluye**: `Views/productos/buscar.php`

---

## Vistas

### Estructura de Vistas

```
Views/
├── layout.php              # Plantilla principal
└── productos/
    ├── index.php           # Listar productos
    ├── crear.php           # Formulario crear
    ├── editar.php          # Formulario editar
    └── buscar.php          # Resultados búsqueda
```

### Vista Principal: `layout.php`

Contiene:

- Estructura HTML
- Barra de navegación
- Estilos Bootstrap
- Alertas de sesión
- Scripts JavaScript

### Vistas de Productos

Todas las vistas de productos incluyen:

- Iniciar sesión: `session_start()`
- Buffer de salida: `ob_start()`
- Inclusión de layout: `require_once`

**Patrón**:

```php
<?php
session_start();
ob_start();
?>

<!-- Contenido de la vista -->

<?php
$contenido = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>
```

---

## Flujo de Datos

### Crear Producto

```
1. Usuario accede a index.php?accion=crear
2. ProductoController::crear() carga el formulario
3. Usuario completa el formulario y envía
4. ProductoController::guardar() procesa los datos
5. Validación en el controlador
6. Producto::crear() inserta en la BD
7. Redirección a index.php con mensaje
```

### Editar Producto

```
1. Usuario hace clic en Editar
2. ProductoController::editar() obtiene el producto
3. Formulario se carga con datos del producto
4. Usuario modifica y envía
5. ProductoController::actualizar() procesa
6. Producto::actualizar() modifica la BD
7. Redirección a index.php
```

### Eliminar Producto

```
1. Usuario hace clic en Eliminar
2. Confirmación en JavaScript
3. ProductoController::eliminar() recibe la solicitud
4. Producto::eliminar() elimina de la BD
5. Redirección a index.php
```

### Buscar Producto

```
1. Usuario ingresa término en buscador
2. Formulario envía a index.php?accion=buscar
3. ProductoController::buscar() procesa
4. Producto::buscar() consulta la BD
5. Resultados se muestran en buscar.php
```

---

## Métodos y Funciones

### Funciones de Validación

#### htmlspecialchars()

```php
$nombre = htmlspecialchars($_POST['nombre']);
```

Previene ataques XSS convirtiendo caracteres especiales.

#### Prepared Statements

```php
$stmt = $this->conn->prepare($query);
$stmt->bind_param("i", $id);
```

Previene SQL Injection.

### Funciones de Formato

#### Dinero (Precio)

```php
number_format($producto['precio'], 2)
// Output: 1,299.99
```

#### Fecha

```php
date('d/m/Y', strtotime($producto['fecha_creacion']))
// Output: 21/01/2026
```

#### Truncar Texto

```php
substr($texto, 0, 30) . '...'
```

---

## Seguridad

### 1. Prepared Statements

Previenen SQL Injection:

```php
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
```

### 2. Sanitización de Entrada

```php
$nombre = htmlspecialchars($_POST['nombre']);
```

### 3. Validación de Datos

```php
if (empty($nombre) || empty($precio)) {
    // Mostrar error
}
```

### 4. Tipos de Datos Fuertes

```php
$id = intval($_GET['id']);
$precio = floatval($_POST['precio']);
```

---

## Configuración

### Archivo: `Config/Database.php`

```php
private $host = 'localhost';
private $db = 'inventarios';
private $user = 'root';
private $password = '';
```

**Modificar si**:

- Tu servidor MySQL está en otro host
- Tienes contraseña configurada
- Usas otro nombre de base de datos

---

## Errores Comunes

| Error                         | Solución                      |
| ----------------------------- | ----------------------------- |
| "Error de conexión"           | Verifica MySQL está corriendo |
| "Base de datos no existe"     | Importa `inventarios.sql`     |
| "Tabla no existe"             | Ejecuta `setup.php`           |
| "Caracteres especiales rotos" | Verifica charset UTF-8        |
| "SQL Injection error"         | Usa prepared statements       |

---

## Extensiones Futuras

- Autenticación de usuarios
- Roles y permisos
- Historial de cambios
- Reportes y estadísticas
- Importar/Exportar Excel
- Código de barras
- Fotos de productos
- API REST

---

Última actualización: 21 de enero de 2026
