<?php
// Asegurar codificación UTF-8 en las cabeceras HTTP de respuesta
header('Content-Type: text/html; charset=utf-8');

// Carga de configuración
require_once __DIR__ . '/config.php';


// Autoload simple de clases
spl_autoload_register(function ($class) {
    $paths = [
        PATH_APP . '/core/',
        PATH_APP . '/controllers/',
        PATH_APP . '/models/',
        PATH_APP . '/helpers/'
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Inicialización de la sesión
Session::init();

// Inicialización del Enrutador
$router = new Router();

// ==========================================
// RUTA PÚBLICAS
// ==========================================
$router->add('GET', '/', 'HomeController', 'index');
$router->add('GET', '/nosotros', 'HomeController', 'about');

$router->add('GET', '/catalogo', 'CatalogController', 'index');
$router->add('GET', '/catalogo/producto/([0-9]+)', 'CatalogController', 'detail');

$router->add('GET', '/pedidos', 'OrderController', 'index');
$router->add('POST', '/pedidos/procesar', 'OrderController', 'process');
$router->add('GET', '/pedidos/confirmacion', 'OrderController', 'success');
// VULNERABILIDAD IDOR: Ruta pública para ver pedidos por ID sin autenticación
$router->add('GET', '/pedidos/seguimiento/([0-9]+)', 'OrderController', 'track');

$router->add('GET', '/contacto', 'ContactController', 'index');
$router->add('POST', '/contacto/enviar', 'ContactController', 'send');

// ==========================================
// RUTA DE AUTENTICACIÓN
// ==========================================
$router->add('GET', '/login', 'AuthController', 'showLogin');
$router->add('POST', '/login', 'AuthController', 'login');
$router->add('GET', '/logout', 'AuthController', 'logout');

// ==========================================
// RUTA DEL PANEL ADMINISTRATIVO
// ==========================================
$router->add('GET', '/admin', 'AdminController', 'dashboard');

// CRUD Productos
$router->add('GET', '/admin/productos', 'AdminController', 'productsIndex');
$router->add('GET', '/admin/productos/crear', 'AdminController', 'productsCreate');
$router->add('POST', '/admin/productos/crear', 'AdminController', 'productsStore');
$router->add('GET', '/admin/productos/editar/([0-9]+)', 'AdminController', 'productsEdit');
$router->add('POST', '/admin/productos/editar/([0-9]+)', 'AdminController', 'productsUpdate');
$router->add('POST', '/admin/productos/eliminar/([0-9]+)', 'AdminController', 'productsDelete');

// CRUD Categorías
$router->add('GET', '/admin/categorias', 'AdminController', 'categoriesIndex');
$router->add('GET', '/admin/categorias/crear', 'AdminController', 'categoriesCreate');
$router->add('POST', '/admin/categorias/crear', 'AdminController', 'categoriesStore');
$router->add('GET', '/admin/categorias/editar/([0-9]+)', 'AdminController', 'categoriesEdit');
$router->add('POST', '/admin/categorias/editar/([0-9]+)', 'AdminController', 'categoriesUpdate');
$router->add('POST', '/admin/categorias/eliminar/([0-9]+)', 'AdminController', 'categoriesDelete');

// Gestión de Pedidos
$router->add('GET', '/admin/pedidos', 'AdminController', 'ordersIndex');
$router->add('GET', '/admin/pedidos/detalle/([0-9]+)', 'AdminController', 'ordersDetail');
$router->add('POST', '/admin/pedidos/actualizar-estado', 'AdminController', 'ordersUpdateStatus');

// Gestión de Mensajes
$router->add('GET', '/admin/mensajes', 'AdminController', 'messagesIndex');
$router->add('POST', '/admin/mensajes/leer/([0-9]+)', 'AdminController', 'messagesMarkRead');

// Ejecución de la ruta coincidente
$router->dispatch();
