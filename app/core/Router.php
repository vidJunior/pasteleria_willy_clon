<?php
class Router {
    private $routes = [];

    // Registrar ruta
    public function add($method, $route, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'route' => $route,
            'controller' => $controller,
            'action' => $action
        ];
    }

    // Despachar petición
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

        if (($pos = strpos($requestUri, '?')) !== false) {
            $requestUri = substr($requestUri, 0, $pos);
        }

        $baseFolder = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $baseFolder = str_replace('\\', '/', $baseFolder);
        if ($baseFolder !== '/' && !empty($baseFolder)) {
            if (strpos($requestUri, $baseFolder) === 0) {
                $requestUri = substr($requestUri, strlen($baseFolder));
            }
        }

        $requestUri = '/' . trim($requestUri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                $pattern = '#^' . $route['route'] . '$#';
                if (preg_match($pattern, $requestUri, $matches)) {
                    array_shift($matches);

                    $controllerName = $route['controller'];
                    $actionName = $route['action'];

                    if (class_exists($controllerName)) {
                        $controller = new $controllerName();
                        if (method_exists($controller, $actionName)) {
                            call_user_func_array([$controller, $actionName], $matches);
                            return;
                        }
                    }
                }
            }
        }

        header("HTTP/1.0 404 Not Found");
        $this->render404();
    }

    // Renderizar página 404
    private function render404() {
        $title = "Página No Encontrada";
        require_once PATH_APP . '/views/layouts/header.php';
        echo '<div class="min-h-[60vh] flex flex-col items-center justify-center text-center px-4">
                <span class="text-9xl font-extrabold text-[#D62828] animate-bounce">404</span>
                <h1 class="text-3xl font-bold text-gray-800 mt-4">¡Ups! Página no encontrada</h1>
                <p class="text-gray-600 mt-2 max-w-md">Lo sentimos, la página que buscas no existe o ha sido movida temporalmente.</p>
                <a href="' . BASE_URL . '/" class="mt-6 inline-block bg-[#FFD600] hover:bg-yellow-500 text-gray-900 font-bold px-6 py-3 rounded-full shadow-md transition duration-300">Volver al Inicio</a>
              </div>';
        require_once PATH_APP . '/views/layouts/footer.php';
    }
}
