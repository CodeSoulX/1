#!/bin/bash
# Script de verificación del Sistema de Inventarios

echo "════════════════════════════════════════════════════════════"
echo "  VERIFICACIÓN DEL SISTEMA DE INVENTARIOS"
echo "════════════════════════════════════════════════════════════"
echo ""

# Directorio base
BASE_DIR="c:\xampp\htdocs\Proyectos\1"
echo "📂 Directorio base: $BASE_DIR"
echo ""

# Función para verificar archivo
verificar_archivo() {
    if [ -f "$1" ]; then
        echo "✅ $2"
    else
        echo "❌ FALTA: $2"
    fi
}

# Función para verificar carpeta
verificar_carpeta() {
    if [ -d "$1" ]; then
        echo "✅ 📂 $2"
    else
        echo "❌ FALTA: 📂 $2"
    fi
}

echo "🔍 VERIFICANDO ESTRUCTURA..."
echo ""

# Archivos principales
echo "📄 Archivos Principales:"
verificar_archivo "$BASE_DIR/index.php" "index.php (punto de entrada)"
verificar_archivo "$BASE_DIR/setup.php" "setup.php (configurar BD)"
verificar_archivo "$BASE_DIR/inventarios.sql" "inventarios.sql (script BD)"
echo ""

# Vistas
echo "🎨 Vistas (Views):"
verificar_carpeta "$BASE_DIR/Views" "Views (carpeta)"
verificar_archivo "$BASE_DIR/Views/layout.php" "layout.php (plantilla principal)"
verificar_archivo "$BASE_DIR/Views/productos/index.php" "productos/index.php (listar)"
verificar_archivo "$BASE_DIR/Views/productos/crear.php" "productos/crear.php (crear)"
verificar_archivo "$BASE_DIR/Views/productos/editar.php" "productos/editar.php (editar)"
verificar_archivo "$BASE_DIR/Views/productos/buscar.php" "productos/buscar.php (buscar)"
echo ""

# Controladores
echo "🎮 Controladores (Controllers):"
verificar_carpeta "$BASE_DIR/Controllers" "Controllers (carpeta)"
verificar_archivo "$BASE_DIR/Controllers/ProductoController.php" "ProductoController.php"
echo ""

# Modelos
echo "📊 Modelos (Models):"
verificar_carpeta "$BASE_DIR/Models" "Models (carpeta)"
verificar_archivo "$BASE_DIR/Models/Producto.php" "Producto.php"
echo ""

# Configuración
echo "⚙️ Configuración (Config):"
verificar_carpeta "$BASE_DIR/Config" "Config (carpeta)"
verificar_archivo "$BASE_DIR/Config/Database.php" "Database.php"
verificar_archivo "$BASE_DIR/Config/config.php" "config.php"
echo ""

# Documentación
echo "📚 Documentación:"
verificar_archivo "$BASE_DIR/README.md" "README.md"
verificar_archivo "$BASE_DIR/GUIA_RAPIDA.md" "GUIA_RAPIDA.md"
verificar_archivo "$BASE_DIR/DOCUMENTACION_TECNICA.md" "DOCUMENTACION_TECNICA.md"
verificar_archivo "$BASE_DIR/INSTALACION.html" "INSTALACION.html"
verificar_archivo "$BASE_DIR/DIAGRAMAS.md" "DIAGRAMAS.md"
echo ""

# Archivos HTML
echo "🌐 Archivos HTML:"
verificar_archivo "$BASE_DIR/bienvenida.html" "bienvenida.html"
verificar_archivo "$BASE_DIR/inicio.html" "inicio.html"
echo ""

# Configuración
echo "🛠️ Configuración:"
verificar_archivo "$BASE_DIR/.htaccess" ".htaccess"
echo ""

# Resumen
echo "════════════════════════════════════════════════════════════"
echo "✅ VERIFICACIÓN COMPLETADA"
echo "════════════════════════════════════════════════════════════"
echo ""
echo "📝 PRÓXIMOS PASOS:"
echo "1. Ejecuta: http://localhost/Proyectos/1/setup.php"
echo "2. Accede a: http://localhost/Proyectos/1/"
echo "3. ¡Comienza a usar el sistema!"
echo ""
