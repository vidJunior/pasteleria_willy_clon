<?php


// Reporte de errores (Cambiar a 0 en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Detección automática de la URL base para evitar configuraciones manuales en XAMPP
// Se añaden cabeceras de proxy inverso (X-Forwarded-Proto) para detectar HTTPS en servidores como Azure
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
           (($_SERVER['SERVER_PORT'] ?? 80) == 443) ||
           (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
           (!empty($_SERVER['HTTP_X_ARR_SSL']));

$protocol = $isHttps ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$dir = str_replace('\\', '/', dirname($scriptName));
$baseDir = ($dir === '/' || $dir === '\\') ? '' : $dir;
define('BASE_URL', $protocol . $host . $baseDir);

// Rutas de directorios
define('PATH_ROOT', __DIR__);
define('PATH_APP', __DIR__ . '/app');
define('PATH_PUBLIC', __DIR__ . '/public');
define('PATH_UPLOADS', PATH_PUBLIC . '/uploads');

// Configuración de la Base de Datos (Autodetecta Windows/Linux)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'pasteleria_willy');
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    define('DB_USER', 'willy_user');
    define('DB_PASS', 'WillyLocal2026!');
}
define('DB_SSL_CA', '');

// Información Corporativa de Pastelería Willy S.A.C.
define('COMPANY_NAME', 'Pastelería Fina Willy S.A.C.');
define('COMPANY_RUC', '20600767331');
define('COMPANY_PHONE', '+51 987 984 933'); // Formato visible
define('COMPANY_WHATSAPP', '51987984933');   // Formato link de WhatsApp (sin + ni espacios)
define('COMPANY_EMAIL', 'pasteleriafinawilly@gmail.com');
define('COMPANY_ADDRESS', 'Av. Unión Jicamarca Mza. H Lote 18, Anexo Jicamarca, Lurigancho, Lima');
define('COMPANY_HOURS', 'Lunes a Sábado: 8:00 AM - 9:00 PM | Domingos: 9:00 AM - 6:00 PM');
define('COMPANY_MAP_LINK', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3902.936087532356!2d-76.923450!3d-11.954560!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDU3JzE2LjQiUyA3NsKwNTUnMjQuNCJX!5e0!3m2!1ses!2spe!4v1700000000000!5m2!1ses!2spe');
