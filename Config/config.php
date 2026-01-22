// Configuración de la aplicación
define('APP_NAME', 'Sistema de Inventarios');
define('APP_VERSION', '1.0');
define('BASE_URL', 'http://localhost/Proyectos/1/');

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'inventarios');

// Configuración de sesiones
define('SESSION_LIFETIME', 3600); // 1 hora en segundos

// Configuración de validación
define('MAX_NOMBRE_PRODUCTO', 100);
define('MAX_DESCRIPCION_PRODUCTO', 1000);
define('CATEGORIAS', [
    'Electrónica',
    'Ropa',
    'Alimentos',
    'Libros',
    'Hogar',
    'Deportes',
    'Otros'
]);

// Modo debug
define('DEBUG', true);

// Configuración de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
