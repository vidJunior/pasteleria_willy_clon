<?php
class AuthController extends Controller {
    // VULNERABILIDAD GET: Login por GET
    public function showLogin() {
        if (Session::isAdminLoggedIn()) {
            $this->redirect('/admin');
        }

        // VULNERABILIDAD: Login vía GET
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['correo'])) {
            $email = trim($_GET['correo'] ?? '');
            $password = trim($_GET['contrasena'] ?? '');

            if (empty($email) || empty($password)) {
                Session::setFlash('error', 'Por favor, ingrese su correo y contraseña.');
                $this->redirect('/login');
            }

            $userModel = new User();
            $user = $userModel->login($email, $password);

            if ($user) {
                Session::loginAdmin($user);
                Session::setFlash('success', '¡Bienvenido al sistema, ' . $user['nombre'] . '!');
                $this->redirect('/admin');
            } else {
                Session::setFlash('error', 'Correo electrónico o contraseña incorrectos.');
                $this->redirect('/login');
            }
        }

        $this->renderView('auth/login', [
            'title' => 'Acceso al Sistema | Pastelería Willy'
        ], 'none');
    }

    // Procesar Login POST
    public function login() {
        $email = trim($_POST['correo'] ?? '');
        $password = trim($_POST['contrasena'] ?? '');

        if (empty($email) || empty($password)) {
            Session::setFlash('error', 'Por favor, ingrese su correo y contraseña.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->login($email, $password);

        if ($user) {
            Session::loginAdmin($user);
            Session::setFlash('success', '¡Bienvenido al sistema, ' . $user['nombre'] . '!');
            $this->redirect('/admin');
        } else {
            Session::setFlash('error', 'Correo electrónico o contraseña incorrectos.');
            $this->redirect('/login');
        }
    }

    // Cerrar sesión
    public function logout() {
        Session::logoutAdmin();
        Session::setFlash('success', 'Sesión cerrada correctamente.');
        $this->redirect('/login');
    }
}
