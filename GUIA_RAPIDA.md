# Guía Rápida - Sistema de Inventarios

## ⚡ Inicio Rápido (5 minutos)

### Paso 1: Crear la Base de Datos (30 segundos)

```bash
# Opción A: Abre tu navegador
http://localhost/Proyectos/1/setup.php

# Opción B: Línea de comandos
mysql -u root < c:\xampp\htdocs\Proyectos\1\inventarios.sql

# Opción C: phpMyAdmin
1. Abre http://localhost/phpmyadmin
2. Crea BD: inventarios
3. Importa: inventarios.sql
```

### Paso 2: Acceder a la Aplicación (10 segundos)

```
http://localhost/Proyectos/1/
```

### Paso 3: ¡Comienza a usar! (4 minutos)

- Crea tu primer producto
- Edita productos
- Busca productos
- Elimina productos

---

## 🎯 Operaciones Básicas

### Crear Producto

1. Haz clic en "Nuevo Producto"
2. Completa el formulario
3. Haz clic en "Guardar"

### Editar Producto

1. Busca el producto en la tabla
2. Haz clic en "Editar"
3. Modifica los datos
4. Haz clic en "Actualizar"

### Eliminar Producto

1. Busca el producto en la tabla
2. Haz clic en "Eliminar"
3. Confirma la acción

### Buscar Productos

1. Usa el cuadro de búsqueda
2. Escribe el término
3. Presiona Enter o haz clic en "Buscar"

---

## 📂 Archivos Importantes

```
c:\xampp\htdocs\Proyectos\1\
├── index.php              ← Punto de entrada
├── setup.php              ← Configurar BD (ejecutar primero)
├── inicio.html            ← Página de bienvenida
├── inventarios.sql        ← Script de BD (importar en phpMyAdmin)
├── README.md              ← Documentación completa
├── DOCUMENTACION_TECNICA.md
├── GUIA_RAPIDA.md         ← Este archivo
│
├── Config/
│   ├── Database.php       ← Conexión MySQL
│   └── config.php         ← Constantes
│
├── Models/
│   └── Producto.php       ← Operaciones BD
│
├── Controllers/
│   └── ProductoController.php ← Lógica negocio
│
└── Views/
    ├── layout.php         ← Plantilla HTML
    └── productos/
        ├── index.php      ← Lista productos
        ├── crear.php      ← Formulario crear
        ├── editar.php     ← Formulario editar
        └── buscar.php     ← Resultados búsqueda
```

---

## 🔧 Configuración Inicial

### Cambiar Usuario/Contraseña MySQL

Edita `Config/Database.php`:

```php
private $user = 'root';          // Cambiar aquí
private $password = '';          // Cambiar aquí
```

---

## 🎨 Personalización

### Cambiar Colores

En `Views/layout.php`, busca:

```css
.navbar {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
```

Reemplaza los códigos de color (#667eea, #764ba2).

### Agregar Categorías

En `Views/productos/crear.php` y `editar.php`:

```html
<option value="Mi Categoría">Mi Categoría</option>
```

---

## 🐛 Solucionar Problemas

### 1. "Error de conexión"

```
✗ Problema: MySQL no está corriendo
✓ Solución: Inicia XAMPP y asegúrate que MySQL esté ON
```

### 2. "Base de datos no existe"

```
✗ Problema: La BD inventarios no fue creada
✓ Solución: Ejecuta setup.php en el navegador
```

### 3. "Tabla no existe"

```
✗ Problema: El SQL no fue ejecutado
✓ Solución:
   - Abre phpMyAdmin
   - Importa inventarios.sql
```

### 4. "Caracteres especiales rotos (acentos, ñ)"

```
✗ Problema: Charset UTF-8 no configurado
✓ Solución: Ya está incluido en el script SQL
```

### 5. "La página muestra en blanco"

```
✗ Problema: Error PHP
✓ Solución: Abre la consola del navegador (F12)
         mira los errores en la pestaña Console
```

---

## 📊 Funcionalidades

✅ Crear productos con categoría, precio y stock
✅ Editar información completa del producto
✅ Eliminar productos con confirmación
✅ Buscar por nombre, descripción o categoría
✅ Ver stock en tiempo real
✅ Alertas visuales para stock bajo
✅ Interfaz responsive (mobile, tablet, desktop)
✅ Estilos modernos con Bootstrap
✅ Validación de datos
✅ Seguridad contra SQL Injection

---

## 🔒 Seguridad Incluida

✅ Prepared Statements (previene SQL Injection)
✅ htmlspecialchars() (previene XSS)
✅ Validación de tipos de datos
✅ Validación de campos requeridos
✅ Sesiones PHP

---

## 📱 Respuesta en Dispositivos

- ✅ Computadora de escritorio
- ✅ Tablet
- ✅ Teléfono móvil

Gracias a Bootstrap 4.

---

## 🚀 Próximos Pasos

1. **Explora** el sistema con los datos de ejemplo
2. **Personaliza** los estilos y colores
3. **Aprende** la estructura MVC
4. **Extiende** con nuevas funcionalidades

---

## 📞 Soporte

- **Documentación**: Ver README.md
- **Técnico**: Ver DOCUMENTACION_TECNICA.md
- **Código**: Ver archivos comentados

---

## ⭐ Tips Útiles

### Ver Todos los Productos de una Categoría

1. Usa el buscador
2. Escribe el nombre de la categoría
3. Ver resultados

### Exportar Datos

1. Abre phpMyAdmin
2. Selecciona tabla productos
3. Exporta como Excel o CSV

### Hacer Respaldo

1. Abre phpMyAdmin
2. BD: inventarios
3. Exportar base de datos completa

---

Versión: 1.0
Última actualización: 21 de enero de 2026

¡Disfruta tu sistema de inventarios! 🎉
