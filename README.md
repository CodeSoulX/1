# Sistema de Inventarios - MVC

Un sistema completo de gestión de inventarios desarrollado con arquitectura MVC, PHP, MySQL y Bootstrap 4.

## 📋 Características

✅ **Gestión de Productos**

- Crear nuevos productos
- Listar todos los productos
- Editar productos existentes
- Eliminar productos
- Buscar productos por nombre, descripción o categoría

✅ **Interfaz Responsiva**

- Diseño moderno con Bootstrap 4
- Navegación intuitiva
- Estilos personalizados profesionales
- Iconos con Bootstrap Icons

✅ **Base de Datos**

- Conexión MySQL segura con prepared statements
- Validación de datos en el servidor
- Índices para búsquedas rápidas
- Timestamps automáticos de creación y modificación

## 🏗️ Estructura del Proyecto

```
c:\xampp\htdocs\Proyectos\1\
│
├── Config/
│   └── Database.php          # Conexión a la base de datos
│
├── Controllers/
│   └── ProductoController.php # Lógica de negocio
│
├── Models/
│   └── Producto.php          # Modelo de datos
│
├── Views/
│   ├── layout.php            # Plantilla principal
│   └── productos/
│       ├── index.php         # Listar productos
│       ├── crear.php         # Formulario crear
│       ├── editar.php        # Formulario editar
│       └── buscar.php        # Resultados búsqueda
│
├── Public/                   # Carpeta para archivos estáticos (css, js)
│
├── index.php                 # Punto de entrada
├── setup.php                 # Script de configuración
└── inventarios.sql           # Script SQL para base de datos
```

## 🚀 Instalación

### 1. Preparar la Base de Datos

#### Opción A: Usando phpMyAdmin

1. Abre phpMyAdmin en `http://localhost/phpmyadmin`
2. Crea una nueva base de datos llamada **`inventarios`**
3. Selecciona la base de datos
4. Ve a la pestaña "SQL"
5. Copia el contenido de `inventarios.sql` y ejecuta

#### Opción B: Usando la línea de comandos

```bash
mysql -u root -p < "c:\xampp\htdocs\Proyectos\1\inventarios.sql"
```

#### Opción C: Usando el script de setup.php

1. Abre en tu navegador: `http://localhost/Proyectos/1/setup.php`
2. El script creará la base de datos automáticamente

### 2. Configurar la Conexión

Edita el archivo [Config/Database.php](Config/Database.php) si es necesario:

```php
private $host = 'localhost';     // Tu servidor MySQL
private $db = 'inventarios';     // Nombre de la BD
private $user = 'root';          // Usuario MySQL
private $password = '';          // Contraseña MySQL (vacío por defecto en XAMPP)
```

### 3. Acceder a la Aplicación

Abre tu navegador y ve a:

```
http://localhost/Proyectos/1/
```

## 📝 Funcionalidades

### Ver Productos

- Visualiza todos los productos en una tabla
- Indicadores de cantidad con colores (Stock normal, Bajo stock, Agotado)
- Información detallada de cada producto

### Crear Producto

- Formulario intuitivo con validación
- Campos requeridos: Nombre, Precio, Cantidad, Categoría
- Campo opcional: Descripción

### Editar Producto

- Modifica la información de productos existentes
- Mantiene los datos actuales precargados
- Validación de campos

### Eliminar Producto

- Confirmación antes de eliminar
- Eliminación segura de datos

### Buscar Producto

- Busca por nombre, descripción o categoría
- Búsqueda en tiempo real
- Resultados instantáneos

## 🎨 Tecnologías Utilizadas

- **Backend**: PHP 7+
- **Base de Datos**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 4
- **Iconos**: Bootstrap Icons
- **Patrón**: MVC (Modelo-Vista-Controlador)

## 🔒 Seguridad

- ✅ Prepared Statements para prevenir SQL Injection
- ✅ Sanitización de entrada con htmlspecialchars()
- ✅ Validación de datos en servidor
- ✅ Sesiones PHP para gestión de mensajes

## 📦 Categorías Disponibles

- Electrónica
- Ropa
- Alimentos
- Libros
- Hogar
- Deportes
- Otros

## 🛠️ Personalización

### Agregar Nuevas Categorías

Edita [Views/productos/crear.php](Views/productos/crear.php) y [Views/productos/editar.php](Views/productos/editar.php):

```html
<option value="Mi Categoría">Mi Categoría</option>
```

### Cambiar Estilos

Modifica los colores en [Views/layout.php](Views/layout.php) en la sección `<style>`

### Agregar Más Campos

1. Modifica la tabla en MySQL
2. Actualiza el modelo en [Models/Producto.php](Models/Producto.php)
3. Actualiza el controlador en [Controllers/ProductoController.php](Controllers/ProductoController.php)
4. Actualiza las vistas necesarias

## 📚 Documentación de Archivos

### [Config/Database.php](Config/Database.php)

Gestiona la conexión a MySQL con manejo de errores.

### [Models/Producto.php](Models/Producto.php)

Define las operaciones CRUD para productos:

- `obtenerTodos()` - Obtiene todos los productos
- `obtenerPorId($id)` - Obtiene un producto específico
- `crear()` - Crea un nuevo producto
- `actualizar()` - Actualiza un producto
- `eliminar()` - Elimina un producto
- `buscar()` - Busca productos

### [Controllers/ProductoController.php](Controllers/ProductoController.php)

Controla la lógica de negocio:

- `index()` - Muestra lista de productos
- `crear()` - Muestra formulario crear
- `guardar()` - Guarda nuevo producto
- `editar()` - Muestra formulario editar
- `actualizar()` - Actualiza producto
- `eliminar()` - Elimina producto
- `buscar()` - Busca productos

## 🐛 Solución de Problemas

### Error de conexión a la base de datos

1. Verifica que MySQL está corriendo en XAMPP
2. Asegúrate que la base de datos `inventarios` existe
3. Revisa usuario y contraseña en [Config/Database.php](Config/Database.php)

### Tabla no aparece

1. Abre [setup.php](setup.php) en el navegador
2. O importa manualmente el archivo [inventarios.sql](inventarios.sql)

### Errores de caracteres UTF-8

1. Verifica que la base de datos usa `utf8_unicode_ci`
2. La configuración está incluida en [inventarios.sql](inventarios.sql)

## 📝 Licencia

Este proyecto es de uso libre para propósitos educativos y comerciales.

## 👨‍💻 Autor

Sistema de Inventarios - MVC
Desarrollado en 2026

---

¡Disfruta tu sistema de inventarios! 🚀
