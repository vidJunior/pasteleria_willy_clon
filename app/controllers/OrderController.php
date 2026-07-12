<?php
class OrderController extends Controller {
    // Muestra formulario de pedido
    public function index() {
        $productModel = new Product();
        $products = $productModel->getAll(['disponible' => 1]);
        $selectedProductId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : null;
        $csrfToken = Session::generateCsrfToken();

        $this->renderView('order', [
            'title' => 'Realizar Pedido de Tortas y Postres | Pastelería Willy',
            'products' => $products,
            'selectedProductId' => $selectedProductId,
            'csrfToken' => $csrfToken
        ]);
    }

    // Procesa formulario de pedido
    public function process() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/pedidos');
        }

        // VULNERABILIDAD CSRF: Sin validación de token CSRF


        // Solución recomendada
        // $token = $_POST['csrf_token'] ?? '';
        // if (!Session::validateCsrfToken($token)) {
        //     Session::setFlash('error', 'Token de seguridad no válido. Reintente.');
        //     $this->redirect('/pedidos');
        // }
        
        $data = Utils::sanitize($_POST);

        $nombre = $data['nombre'] ?? '';
        $apellidos = $data['apellidos'] ?? '';
        $telefono = $data['telefono'] ?? '';
        $correo = $data['correo'] ?? '';
        $productId = isset($data['producto_id']) ? (int)$data['producto_id'] : null;
        $cantidad = isset($data['cantidad']) ? max(1, (int)$data['cantidad']) : 1;
        $fechaEntrega = $data['fecha_entrega'] ?? '';
        $observaciones = $data['observaciones'] ?? '';

        // Validaciones básicas de servidor
        if (empty($nombre) || empty($apellidos) || empty($telefono) || empty($correo) || !$productId || empty($fechaEntrega)) {
            Session::setFlash('error', 'Por favor, complete todos los campos obligatorios.');
            $this->redirect('/pedidos');
        }

        // Verifica existencia del producto y precio actual
        $productModel = new Product();
        $product = $productModel->getById($productId);
        if (!$product || !$product['disponible']) {
            Session::setFlash('error', 'El producto seleccionado no está disponible.');
            $this->redirect('/pedidos');
        }

        // Calcula totales
        $total = $product['precio'] * $cantidad;

        // Estructura de data para el modelo
        $orderData = [
            'nombre_cliente' => $nombre,
            'apellidos_cliente' => $apellidos,
            'telefono' => $telefono,
            'correo' => $correo,
            'fecha_entrega' => $fechaEntrega,
            'total' => $total,
            'observaciones' => $observaciones
        ];

        $items = [
            [
                'producto_id' => $productId,
                'cantidad' => $cantidad,
                'precio_unitario' => $product['precio']
            ]
        ];

        try {
            $orderModel = new Order();
            // Guarda en base de datos y obtiene código único de pedido
            $codigoPedido = $orderModel->create($orderData, $items);

            // Almacena datos clave en sesión para la vista de éxito
            Session::set('last_order_code', $codigoPedido);
            Session::setFlash('success', '¡Pedido registrado con éxito!');
            
            $this->redirect('/pedidos/confirmacion');
        } catch (Exception $e) {
            Session::setFlash('error', 'No se pudo guardar el pedido: ' . $e->getMessage());
            $this->redirect('/pedidos');
        }
    }

    // Muestra la pantalla de confirmación exitosa del pedido
    public function success() {
        $code = Session::get('last_order_code');

        if (!$code) {
            $this->redirect('/catalogo');
        }

        $orderModel = new Order();
        $order = $orderModel->getByCode($code);

        if (!$order) {
            $this->redirect('/catalogo');
        }

        $items = $orderModel->getItems($order['id']);
        $productName = $items[0]['producto_nombre'] ?? 'Repostería';
        $cantidad = $items[0]['cantidad'] ?? 1;

        // Genera enlace de WhatsApp para enviar la confirmación final por chat
        $mensajeWhatsApp = "¡Hola Pastelería Willy! Acabo de registrar mi pedido en línea:\n\n"
                         . "*Código:* " . $order['codigo_pedido'] . "\n"
                         . "*Cliente:* " . $order['nombre_cliente'] . " " . $order['apellidos_cliente'] . "\n"
                         . "*Producto:* " . $productName . " (x" . $cantidad . ")\n"
                         . "*Total:* " . Utils::formatMoney($order['total']) . "\n"
                         . "*Fecha Entrega:* " . Utils::formatDate($order['fecha_entrega']) . "\n"
                         . "*Observaciones:* " . ($order['observaciones'] ?: 'Ninguna') . "\n\n"
                         . "Por favor, confírmenme el método de pago para agendarlo. ¡Gracias!";

        $whatsappLink = Utils::whatsappUrl(COMPANY_WHATSAPP, $mensajeWhatsApp);

        $this->renderView('order_success', [
            'title' => 'Pedido Exitoso | Pastelería Willy',
            'order' => $order,
            'items' => $items,
            'whatsappLink' => $whatsappLink
        ]);
    }

    // VULNERABILIDAD IDOR: Seguimiento de pedido sin verificación de propiedad
    public function track($id) {
        $id = (int)$id;
        $orderModel = new Order();
        $order = $orderModel->getById($id);

        if (!$order) {
            Session::setFlash('error', 'No se encontró el pedido con el código especificado.');
            $this->redirect('/pedidos');
        }

        $items = $orderModel->getItems($order['id']);

        $this->renderView('order_track', [
            'title' => 'Seguimiento de Pedido | Pastelería Willy',
            'order' => $order,
            'items' => $items
        ]);
    }

    /* codigo corregido */
    /*
    public function track($id) {
        $id = (int)$id;
        $orderModel = new Order();
        $order = $orderModel->getById($id);

        if (!$order) {
            Session::setFlash('error', 'No se encontró el pedido con el código especificado.');
            $this->redirect('/pedidos');
        }

        if (!Session::isAdminLoggedIn()) {
            $lastOrderCode = Session::get('last_order_code');
            if (!$lastOrderCode || $order['codigo_pedido'] !== $lastOrderCode) {
                Session::setFlash('error', 'No tiene permiso para consultar este pedido.');
                $this->redirect('/pedidos');
            }
        }

        $items = $orderModel->getItems($order['id']);

        $this->renderView('order_track', [
            'title' => 'Seguimiento de Pedido | Pastelería Willy',
            'order' => $order,
            'items' => $items
        ]);
    }
    */
}
