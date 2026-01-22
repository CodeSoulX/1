# Diagrama de Flujo - Sistema de Inventarios MVC

## 🔄 Flujo General del Sistema

```
┌─────────────────────────────────────────────────────────────────┐
│                    USUARIO (Navegador)                           │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                      index.php (Router)                          │
│                                                                   │
│  switch($_GET['accion']) {                                       │
│    case 'index'     → ProductoController::index()               │
│    case 'crear'     → ProductoController::crear()               │
│    case 'guardar'   → ProductoController::guardar()             │
│    case 'editar'    → ProductoController::editar()              │
│    case 'actualizar'→ ProductoController::actualizar()          │
│    case 'eliminar'  → ProductoController::eliminar()            │
│    case 'buscar'    → ProductoController::buscar()              │
│  }                                                                │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│              ProductoController (Controlador)                     │
│                                                                   │
│  - Procesa datos del usuario                                     │
│  - Valida información                                            │
│  - Llama métodos del Modelo                                      │
│  - Carga las vistas adecuadas                                    │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│              Producto (Modelo)                                    │
│                                                                   │
│  obtenerTodos()     → SELECT * FROM productos                   │
│  obtenerPorId()     → SELECT WHERE id = ?                       │
│  crear()            → INSERT INTO productos                      │
│  actualizar()       → UPDATE productos SET                       │
│  eliminar()         → DELETE FROM productos WHERE id = ?        │
│  buscar()           → SELECT WHERE LIKE                          │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│            Database (Conexión)                                    │
│                                                                   │
│  ✓ mysqli_connect()                                              │
│  ✓ Prepared Statements                                           │
│  ✓ Validación de conexión                                        │
│  ✓ Manejo de errores                                             │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│               MySQL - Base de Datos                              │
│                                                                   │
│  BD: inventarios                                                  │
│  Tabla: productos                                                 │
│  Registros: 10 ejemplos + tus productos                          │
└─────────────────────────────────────────────────────────────────┘
                              ↓
                    (Datos Regresados)
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                Views (Vistas - HTML+Bootstrap)                   │
│                                                                   │
│  ├── layout.php (Plantilla principal)                           │
│  │   ├── Navegación                                              │
│  │   ├── Alertas                                                 │
│  │   └── Footer                                                  │
│  │                                                                │
│  └── productos/                                                  │
│      ├── index.php (Lista de productos)                         │
│      ├── crear.php (Formulario crear)                           │
│      ├── editar.php (Formulario editar)                         │
│      └── buscar.php (Resultados búsqueda)                       │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                   NAVEGADOR (HTML Renderizado)                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 📊 Diagrama de Crear Producto

```
┌─────────────────────────┐
│ Usuario hace clic en    │
│ "Nuevo Producto"        │
└──────────────┬──────────┘
               ↓
┌──────────────────────────────────────┐
│ URL: index.php?accion=crear          │
└──────────────┬───────────────────────┘
               ↓
┌──────────────────────────────────────┐
│ ProductoController::crear()           │
│ → Carga Views/productos/crear.php    │
└──────────────┬───────────────────────┘
               ↓
┌──────────────────────────────────────┐
│ Usuario completa el formulario        │
│ - Nombre                              │
│ - Descripción                         │
│ - Precio                              │
│ - Cantidad                            │
│ - Categoría                           │
└──────────────┬───────────────────────┘
               ↓
┌──────────────────────────────────────┐
│ Usuario hace clic en "Guardar"        │
│ POST a index.php?accion=guardar      │
└──────────────┬───────────────────────┘
               ↓
┌──────────────────────────────────────┐
│ ProductoController::guardar()         │
│ ├─ Valida datos                       │
│ └─ Llama Producto::crear()            │
└──────────────┬───────────────────────┘
               ↓
┌──────────────────────────────────────┐
│ Producto::crear()                     │
│ └─ INSERT INTO productos              │
└──────────────┬───────────────────────┘
               ↓
         ¿Éxito?
         /      \
       SÍ        NO
       ↓          ↓
   ┌────────┐  ┌──────────────┐
   │ Mensaje│  │ Error Message│
   │ Éxito  │  │ en sesión    │
   └────┬───┘  └──────┬───────┘
        ↓             ↓
    Redirect      Redirect a
    a index.php   crear.php
```

---

## 🔍 Diagrama de Búsqueda

```
┌────────────────────────────────┐
│ Usuario ingresa en buscador:   │
│ "Laptop" (término de búsqueda) │
└────────────────┬───────────────┘
                 ↓
┌─────────────────────────────────────┐
│ POST a index.php?accion=buscar      │
│ ?busqueda=Laptop                    │
└────────────────┬────────────────────┘
                 ↓
┌────────────────────────────────────────┐
│ ProductoController::buscar()            │
│ ├─ Obtiene $termino = "Laptop"         │
│ └─ Llama Producto::buscar($termino)    │
└────────────────┬─────────────────────┘
                 ↓
┌──────────────────────────────────────┐
│ Producto::buscar($termino)            │
│ SELECT * FROM productos WHERE         │
│   nombre LIKE '%Laptop%' OR           │
│   descripcion LIKE '%Laptop%' OR      │
│   categoria LIKE '%Laptop%'           │
└────────────────┬─────────────────────┘
                 ↓
┌──────────────────────────────────────┐
│ Resultados:                           │
│ - Laptop Dell XPS 13                  │
│ - Mouse Logitech MX Master 3          │
│ - Teclado Mecánico RGB                │
│ ...                                   │
└────────────────┬─────────────────────┘
                 ↓
┌──────────────────────────────────────┐
│ Carga Views/productos/buscar.php      │
│ Muestra resultados en tabla           │
└──────────────────────────────────────┘
```

---

## 📝 Diagrama de Base de Datos

```
┌─────────────────────────────────────────────────────────────┐
│                   Base de Datos: inventarios                 │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│                   Tabla: productos                            │
├─────────────────────────────────────────────────────────────┤
│ id              INT PRIMARY KEY AUTO_INCREMENT              │
│ nombre          VARCHAR(100) NOT NULL                       │
│ descripcion     TEXT                                         │
│ precio          DECIMAL(10,2) NOT NULL                      │
│ cantidad        INT NOT NULL DEFAULT 0                      │
│ categoria       VARCHAR(50) NOT NULL                        │
│ fecha_creacion  TIMESTAMP DEFAULT CURRENT_TIMESTAMP         │
│ fecha_mod       TIMESTAMP DEFAULT CURRENT_TIMESTAMP         │
├─────────────────────────────────────────────────────────────┤
│ ÍNDICES:                                                     │
│ - PRIMARY KEY (id)                                          │
│ - INDEX idx_nombre (nombre)                                │
│ - INDEX idx_categoria (categoria)                          │
└─────────────────────────────────────────────────────────────┘
                              ↓
                   Ejemplo de datos:
┌─────────────────────────────────────────────────────────────┐
│ id | nombre             | precio | cantidad | categoria     │
├────┼────────────────────┼────────┼──────────┼──────────────┤
│ 1  │ Laptop Dell XPS 13 │ 1299.99│    15    │ Electrónica  │
│ 2  │ Mouse Logitech     │  99.99 │    32    │ Electrónica  │
│ 3  │ Teclado RGB        │ 149.99 │     8    │ Electrónica  │
│... │ ...                │  ...   │   ...    │ ...          │
└─────────────────────────────────────────────────────────────┘
```

---

## 🎨 Diagrama de Vistas

```
┌─────────────────────────────────────────────────┐
│        Views/layout.php (Plantilla Base)        │
│                                                  │
│  ┌───────────────────────────────────────────┐ │
│  │ DOCTYPE, Meta Tags, Bootstrap CSS, Style│ │
│  └───────────────────────────────────────────┘ │
│                                                  │
│  ┌───────────────────────────────────────────┐ │
│  │ <nav> Navegación - Logo - Menú           │ │
│  └───────────────────────────────────────────┘ │
│                                                  │
│  ┌───────────────────────────────────────────┐ │
│  │ <main>                                    │ │
│  │                                           │ │
│  │ $contenido ← Inyectado por cada vista    │ │
│  │                                           │ │
│  │ </main>                                   │ │
│  └───────────────────────────────────────────┘ │
│                                                  │
│  ┌───────────────────────────────────────────┐ │
│  │ <footer> Pie de página                  │ │
│  └───────────────────────────────────────────┘ │
│                                                  │
│  ┌───────────────────────────────────────────┐ │
│  │ Scripts - Bootstrap JS, JS personalizado │ │
│  └───────────────────────────────────────────┘ │
└─────────────────────────────────────────────────┘
          ↑              ↑              ↑
          │              │              │
    ┌─────┴────┐  ┌─────┴────┐  ┌─────┴────┐
    │ index.php│  │crear.php │  │editar.php│
    │ Tabla de │  │Formulario│  │Formulario│
    │productos │  │Crear    │  │Editar    │
    └──────────┘  └──────────┘  └──────────┘
```

---

## 🔐 Diagrama de Seguridad

```
┌─────────────────────────────────────────────────────────┐
│                  USUARIO (Input)                         │
└──────────────────────┬──────────────────────────────────┘
                       ↓
            ┌──────────────────────┐
            │ 1. htmlspecialchars()│  (Previene XSS)
            │    Convierte <>&"'   │
            └──────────┬───────────┘
                       ↓
            ┌──────────────────────┐
            │ 2. intval/floatval() │  (Conversión tipos)
            │    Fuerza tipo datos │
            └──────────┬───────────┘
                       ↓
            ┌──────────────────────┐
            │ 3. Validación campos │
            │    Requeridos = SÍ   │
            └──────────┬───────────┘
                       ↓
            ┌──────────────────────┐
            │ 4. Prepared Statements
            │    bind_param()      │  (Previene SQL Inj)
            │    $stmt->execute() │
            └──────────┬───────────┘
                       ↓
            ┌──────────────────────┐
            │  MySQL (Base de datos)
            │  Ejecuta consulta     │
            │  segura               │
            └──────────────────────┘
```

---

## 🔄 Ciclo de Vida de una Solicitud

```
1. SOLICITUD
   ├─ GET  → Mostrar formulario/lista
   └─ POST → Procesar datos

2. ENRUTAMIENTO
   └─ index.php detecta ?accion=X

3. CONTROLADOR
   ├─ Recibe datos
   ├─ Valida datos
   └─ Llama modelo

4. MODELO
   ├─ Prepara consulta SQL
   ├─ Ejecuta con prepared statements
   └─ Retorna resultados

5. VISTA
   ├─ Recibe datos
   ├─ Renderiza HTML
   └─ Usa Bootstrap para estilos

6. RESPUESTA
   └─ Navegador muestra HTML renderizado
```

---

## 📱 Flujo Responsivo

```
DESKTOP (1200px+)
┌───────────────────────────────────────┐
│              Logo | Menu              │
├───────────────────────────────────────┤
│        Tabla de 2 columnas (inline)   │
│  [Crear] [Editar] [Eliminar] [Buscar]│
└───────────────────────────────────────┘

TABLET (768px - 1199px)
┌────────────────────────┐
│      Logo / Menu       │
├────────────────────────┤
│   Tabla adaptada a    │
│   ancho de pantalla   │
│   [Botones en fila]   │
└────────────────────────┘

MOBILE (< 768px)
┌─────────────────┐
│  Logo / Menu    │
├─────────────────┤
│  Tabla scrollable
│  [Botones Stack]│
│  Verticales     │
└─────────────────┘
```

---

Este diagrama representa la arquitectura MVC del Sistema de Inventarios.
¡Para más detalles, consulta DOCUMENTACION_TECNICA.md!
