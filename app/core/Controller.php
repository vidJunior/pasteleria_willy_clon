<?php
class Controller {
    // Renderiza una vista
    protected function renderView($view, $data = [], $layout = 'default') {
        extract($data);

        if ($layout === 'admin') {
            $header = PATH_APP . '/views/layouts/admin_header.php';
            $footer = PATH_APP . '/views/layouts/admin_footer.php';
        } elseif ($layout === 'none') {
            $header = null;
            $footer = null;
        } else {
            $header = PATH_APP . '/views/layouts/header.php';
            $footer = PATH_APP . '/views/layouts/footer.php';
        }

        if ($header && file_exists($header)) {
            require_once $header;
        }

        $viewPath = PATH_APP . '/views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "Error: La vista '{$view}' no existe.";
        }

        if ($footer && file_exists($footer)) {
            require_once $footer;
        }
    }

    // Redirección
    protected function redirect($path) {
        header("Location: " . BASE_URL . $path);
        exit;
    }

    // Retorna una respuesta JSON
    protected function json($data, $statusCode = 200) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
