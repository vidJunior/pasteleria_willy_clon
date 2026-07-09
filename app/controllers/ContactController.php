<?php
class ContactController extends Controller {
    // Mostrar vista de contacto
    public function index() {
        $csrfToken = Session::generateCsrfToken();

        $this->renderView('contact', [
            'title' => 'Contacto y Ubicación | Pastelería Willy Lurigancho',
            'csrfToken' => $csrfToken
        ]);
    }

    // Procesar formulario
    public function send() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/contacto');
        }

        // Validación CSRF
        $token = $_POST['csrf_token'] ?? '';
        if (!Session::validateCsrfToken($token)) {
            Session::setFlash('error', 'Token de seguridad no válido. Reintente.');
            $this->redirect('/contacto');
        }

        // Captura e inicializa
        $data = Utils::sanitize($_POST);
        $nombre = $data['nombre'] ?? '';
        $correo = $data['correo'] ?? '';
        $mensaje = $data['mensaje'] ?? '';

        // Validaciones
        if (empty($nombre) || empty($correo) || empty($mensaje)) {
            Session::setFlash('error', 'Todos los campos son obligatorios para enviar su mensaje.');
            $this->redirect('/contacto');
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            Session::setFlash('error', 'Por favor, ingrese un correo electrónico válido.');
            $this->redirect('/contacto');
        }

        try {
            $contactModel = new Contact();
            $contactModel->create([
                'nombre' => $nombre,
                'correo' => $correo,
                'mensaje' => $mensaje
            ]);

            Session::setFlash('success', '¡Mensaje enviado con éxito! Nos comunicaremos a la brevedad.');
        } catch (Exception $e) {
            Session::setFlash('error', 'Hubo un error al enviar el mensaje: ' . $e->getMessage());
        }

        $this->redirect('/contacto');
    }
}
