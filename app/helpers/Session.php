<?php
class Session {
    // Inicializar sesión
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Guardar en sesión
    public static function set($key, $value) {
        self::init();
        $_SESSION[$key] = $value;
    }

    // Obtener de sesión
    public static function get($key, $default = null) {
        self::init();
        return $_SESSION[$key] ?? $default;
    }

    // Verificar si existe en sesión
    public static function has($key) {
        self::init();
        return isset($_SESSION[$key]);
    }

    // Eliminar de sesión
    public static function remove($key) {
        self::init();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    // Destruir sesión
    public static function destroy() {
        self::init();
        session_destroy();
        $_SESSION = [];
    }

    // Establecer mensaje flash
    public static function setFlash($key, $message) {
        self::set('flash_' . $key, $message);
    }

    // Obtener y borrar mensaje flash
    public static function getFlash($key) {
        $flashKey = 'flash_' . $key;
        if (self::has($flashKey)) {
            $msg = self::get($flashKey);
            self::remove($flashKey);
            return $msg;
        }
        return null;
    }

    // Verificar mensaje flash
    public static function hasFlash($key) {
        return self::has('flash_' . $key);
    }

    // Generar token CSRF
    public static function generateCsrfToken() {
        self::init();
        if (!self::has('csrf_token')) {
            $token = bin2hex(random_bytes(32));
            self::set('csrf_token', $token);
        }
        return self::get('csrf_token');
    }

    // Validar token CSRF
    public static function validateCsrfToken($token) {
        self::init();
        if (!self::has('csrf_token') || empty($token)) {
            return false;
        }
        return hash_equals(self::get('csrf_token'), $token);
    }

    // Login administrador
    public static function loginAdmin($user) {
        self::set('admin_logged', true);
        self::set('admin_id', $user['id']);
        self::set('admin_name', $user['nombre']);
        self::set('admin_email', $user['correo']);
    }

    // Logout administrador
    public static function logoutAdmin() {
        self::remove('admin_logged');
        self::remove('admin_id');
        self::remove('admin_name');
        self::remove('admin_email');
    }

    // Verificar si está logueado
    public static function isAdminLoggedIn() {
        return self::get('admin_logged', false) === true;
    }

    // Exigir autenticación de administrador
    public static function requireAdmin() {
        if (!self::isAdminLoggedIn()) {
            self::setFlash('error', 'Debes iniciar sesión para acceder al panel.');
            header("Location: " . BASE_URL . "/login");
            exit;
        }
    }
}
