<?php
class AdminController extends Controller {
    
    // Fuerza a que toda petición en este controlador requiera inicio de sesión
    public function __construct() {
        Session::requireAdmin();
    }

    // DASHBOARD PRINCIPAL
    public function dashboard() {
        $orderModel = new Order();
        $productModel = new Product();
        $contactModel = new Contact();

        // Contadores e Indicadores
        $stats = $orderModel->getStats();
        $stats['total_productos'] = $productModel->count();
        $stats['mensajes_nuevos'] = $contactModel->getUnreadCount();

        // Listado de productos estrella (Más vistos)
        $popularProducts = $productModel->getAll([
            'sort_by' => 'visitas_desc',
            'limit' => 5,
            'offset' => 0
        ]);

        // Preparación de datos para Gráfico de Ventas Mensuales (Líneas)
        $ventasRaw = $orderModel->getVentasMensuales();
        $mesesNombres = [1=>'Ene', 2=>'Feb', 3=>'Mar', 4=>'Abr', 5=>'May', 6=>'Jun', 7=>'Jul', 8=>'Ago', 9=>'Sep', 10=>'Oct', 11=>'Nov', 12=>'Dic'];
        
        $chartSalesLabels = [];
        $chartSalesValues = [];
        foreach ($ventasRaw as $v) {
            $chartSalesLabels[] = $mesesNombres[$v['mes']] ?? 'Mes ' . $v['mes'];
            $chartSalesValues[] = (float)$v['total'];
        }

        // Preparación de datos para Gráfico de Pedidos por Estado (Dona)
        $pedidosTodos = $orderModel->getAll();
        $estadosCount = [
            'Pendiente' => 0, 'Confirmado' => 0, 'En Produccion' => 0, 
            'Listo' => 0, 'Entregado' => 0, 'Cancelado' => 0
        ];
        foreach ($pedidosTodos as $p) {
            if (isset($estadosCount[$p['estado']])) {
                $estadosCount[$p['estado']]++;
            }
        }

        $this->renderView('admin/dashboard', [
            'title' => 'Dashboard | Pastelería Willy',
            'headerTitle' => 'Resumen Operativo',
            'stats' => $stats,
            'popularProducts' => $popularProducts,
            'salesLabels' => json_encode($chartSalesLabels),
            'salesValues' => json_encode($chartSalesValues),
            'statusLabels' => json_encode(array_keys($estadosCount)),
            'statusValues' => json_encode(array_values($estadosCount))
        ], 'admin');
    }

    // CRUD: CATEGORÍAS
    
    // Lista todas las categorías
    public function categoriesIndex() {
        $model = new Category();
        $categories = $model->getAll();
        $this->renderView('admin/categories/index', [
            'title' => 'Categorías | Admin',
            'headerTitle' => 'Gestión de Categorías',
            'categories' => $categories
        ], 'admin');
    }

    // Formulario de creación de categoría
    public function categoriesCreate() {
        $this->renderView('admin/categories/create', [
            'title' => 'Nueva Categoría | Admin',
            'headerTitle' => 'Crear Categoría'
        ], 'admin');
    }

    // Guarda categoría en DB
    public function categoriesStore() {
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');

        if (empty($nombre)) {
            Session::setFlash('error', 'El nombre de la categoría es obligatorio.');
            $this->redirect('/admin/categorias/crear');
        }

        // Subida opcional de imagen
        $imagen = null;
        try {
            $imagen = Upload::image('imagen');
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
            $this->redirect('/admin/categorias/crear');
        }

        $model = new Category();
        $data = [
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'slug' => Utils::slug($nombre),
            'imagen' => $imagen
        ];

        if ($model->create($data)) {
            Session::setFlash('success', 'Categoría creada correctamente.');
            $this->redirect('/admin/categorias');
        } else {
            Session::setFlash('error', 'Error al guardar la categoría.');
            $this->redirect('/admin/categorias/crear');
        }
    }

    // Formulario de edición de categoría
    public function categoriesEdit($id) {
        $model = new Category();
        $category = $model->getById((int)$id);

        if (!$category) {
            Session::setFlash('error', 'La categoría no existe.');
            $this->redirect('/admin/categorias');
        }

        $this->renderView('admin/categories/edit', [
            'title' => 'Editar Categoría | Admin',
            'headerTitle' => 'Modificar Categoría',
            'category' => $category
        ], 'admin');
    }

    // Procesa edición de categoría
    public function categoriesUpdate($id) {
        $id = (int)$id;
        $model = new Category();
        $category = $model->getById($id);

        if (!$category) {
            Session::setFlash('error', 'La categoría no existe.');
            $this->redirect('/admin/categorias');
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');

        if (empty($nombre)) {
            Session::setFlash('error', 'El nombre es obligatorio.');
            $this->redirect('/admin/categories/editar/' . $id);
        }

        // Subida de imagen (reemplaza si se subió una nueva)
        $imagen = $category['imagen'];
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $imagen = Upload::image('imagen');
                // Borra la imagen antigua del disco si existiera y fuera diferente
                if ($category['imagen'] && file_exists(PATH_UPLOADS . '/' . $category['imagen'])) {
                    @unlink(PATH_UPLOADS . '/' . $category['imagen']);
                }
            } catch (Exception $e) {
                Session::setFlash('error', $e->getMessage());
                $this->redirect('/admin/categorias/editar/' . $id);
            }
        }

        $data = [
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'slug' => Utils::slug($nombre),
            'imagen' => $imagen
        ];

        if ($model->update($id, $data)) {
            Session::setFlash('success', 'Categoría actualizada correctamente.');
            $this->redirect('/admin/categorias');
        } else {
            Session::setFlash('error', 'Error al guardar modificaciones.');
            $this->redirect('/admin/categorias/editar/' . $id);
        }
    }

    // Elimina categoría
    public function categoriesDelete($id) {
        $id = (int)$id;
        $model = new Category();
        
        try {
            $category = $model->getById($id);
            if ($category) {
                $model->delete($id);
                // Borra imagen del almacenamiento
                if ($category['imagen'] && file_exists(PATH_UPLOADS . '/' . $category['imagen'])) {
                    @unlink(PATH_UPLOADS . '/' . $category['imagen']);
                }
                Session::setFlash('success', 'Categoría eliminada con éxito.');
            }
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
        }

        $this->redirect('/admin/categorias');
    }

    // CRUD: PRODUCTOS
    
    // Lista productos registrados
    public function productsIndex() {
        $model = new Product();
        $products = $model->getAll(); // Sin límites para el listado administrativo simple

        $this->renderView('admin/products/index', [
            'title' => 'Productos | Admin',
            'headerTitle' => 'Gestión de Productos',
            'products' => $products
        ], 'admin');
    }

    // Formulario de creación de producto
    public function productsCreate() {
        $catModel = new Category();
        $categories = $catModel->getAll();

        $this->renderView('admin/products/create', [
            'title' => 'Nuevo Producto | Admin',
            'headerTitle' => 'Agregar Producto',
            'categories' => $categories
        ], 'admin');
    }

    // Almacena producto en DB
    public function productsStore() {
        $nombre = trim($_POST['nombre'] ?? '');
        $categoriaId = isset($_POST['categoria_id']) ? (int)$_POST['categoria_id'] : null;
        $precio = isset($_POST['precio']) ? (float)$_POST['precio'] : 0;
        $descripcion = trim($_POST['descripcion'] ?? '');
        $ingredientes = trim($_POST['ingredientes'] ?? '');
        $disponible = isset($_POST['disponible']) ? 1 : 0;

        if (empty($nombre) || !$categoriaId || $precio <= 0) {
            Session::setFlash('error', 'Campos obligatorios incompletos o precio no válido.');
            $this->redirect('/admin/productos/crear');
        }

        // Procesa imagen obligatoria o recomendada
        $imagen = null;
        try {
            $imagen = Upload::image('imagen');
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
            $this->redirect('/admin/productos/crear');
        }

        $model = new Product();
        $data = [
            'nombre' => $nombre,
            'categoria_id' => $categoriaId,
            'precio' => $precio,
            'descripcion' => $descripcion,
            'ingredientes' => $ingredientes,
            'imagen' => $imagen,
            'disponible' => $disponible
        ];

        if ($model->create($data)) {
            Session::setFlash('success', 'Producto registrado correctamente.');
            $this->redirect('/admin/productos');
        } else {
            Session::setFlash('error', 'No se pudo registrar el producto.');
            $this->redirect('/admin/productos/crear');
        }
    }

    // Formulario de edición de producto
    public function productsEdit($id) {
        $id = (int)$id;
        $prodModel = new Product();
        $catModel = new Category();

        $product = $prodModel->getById($id);
        $categories = $catModel->getAll();

        if (!$product) {
            Session::setFlash('error', 'El producto no existe.');
            $this->redirect('/admin/productos');
        }

        $this->renderView('admin/products/edit', [
            'title' => 'Editar Producto | Admin',
            'headerTitle' => 'Modificar Producto',
            'product' => $product,
            'categories' => $categories
        ], 'admin');
    }

    // Actualiza datos de producto
    public function productsUpdate($id) {
        $id = (int)$id;
        $model = new Product();
        $product = $model->getById($id);

        if (!$product) {
            Session::setFlash('error', 'El producto no existe.');
            $this->redirect('/admin/productos');
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $categoriaId = isset($_POST['categoria_id']) ? (int)$_POST['categoria_id'] : null;
        $precio = isset($_POST['precio']) ? (float)$_POST['precio'] : 0;
        $descripcion = trim($_POST['descripcion'] ?? '');
        $ingredientes = trim($_POST['ingredientes'] ?? '');
        $disponible = isset($_POST['disponible']) ? 1 : 0;

        if (empty($nombre) || !$categoriaId || $precio <= 0) {
            Session::setFlash('error', 'Complete los datos obligatorios correctamente.');
            $this->redirect('/admin/productos/editar/' . $id);
        }

        // Subida de imagen de reemplazo
        $imagen = $product['imagen'];
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $imagen = Upload::image('imagen');
                if ($product['imagen'] && file_exists(PATH_UPLOADS . '/' . $product['imagen'])) {
                    @unlink(PATH_UPLOADS . '/' . $product['imagen']);
                }
            } catch (Exception $e) {
                Session::setFlash('error', $e->getMessage());
                $this->redirect('/admin/productos/editar/' . $id);
            }
        }

        $data = [
            'nombre' => $nombre,
            'categoria_id' => $categoriaId,
            'precio' => $precio,
            'descripcion' => $descripcion,
            'ingredientes' => $ingredientes,
            'imagen' => $imagen,
            'disponible' => $disponible
        ];

        if ($model->update($id, $data)) {
            Session::setFlash('success', 'Producto actualizado correctamente.');
            $this->redirect('/admin/productos');
        } else {
            Session::setFlash('error', 'Error al guardar los cambios.');
            $this->redirect('/admin/productos/editar/' . $id);
        }
    }

    // Elimina producto
    public function productsDelete($id) {
        $id = (int)$id;
        $model = new Product();
        
        try {
            $product = $model->getById($id);
            if ($product) {
                $result = $model->delete($id);
                if ($result && !empty($product['imagen'])) {
                    $check = $this->db->prepare("SELECT COUNT(*) FROM productos WHERE id = :id");
                    $check->execute(['id' => $id]);
                    if ($check->fetchColumn() === 0) {
                        @unlink(PATH_UPLOADS . '/' . $product['imagen']);
                    }
                }
                Session::setFlash('success', 'Producto eliminado o desactivado correctamente.');
            }
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
        }

        $this->redirect('/admin/productos');
    }

    // GESTIÓN DE PEDIDOS
    
    // Lista pedidos registrados
    public function ordersIndex() {
        $model = new Order();
        
        $estadoFilter = isset($_GET['estado']) ? trim($_GET['estado']) : '';
        $orders = $model->getAll(['estado' => $estadoFilter]);

        $this->renderView('admin/orders/index', [
            'title' => 'Pedidos | Admin',
            'headerTitle' => 'Gestión de Pedidos',
            'orders' => $orders,
            'selectedEstado' => $estadoFilter
        ], 'admin');
    }

    // Ver detalle completo de un pedido específico
    public function ordersDetail($id) {
        $id = (int)$id;
        $model = new Order();

        $order = $model->getById($id);
        if (!$order) {
            Session::setFlash('error', 'El pedido solicitado no existe.');
            $this->redirect('/admin/pedidos');
        }

        $items = $model->getItems($id);

        $this->renderView('admin/orders/detail', [
            'title' => 'Detalle de Pedido | Admin',
            'headerTitle' => 'Seguimiento de Pedido',
            'order' => $order,
            'items' => $items
        ], 'admin');
    }

    // Actualiza el estado de un pedido
    public function ordersUpdateStatus() {
        $orderId = isset($_POST['pedido_id']) ? (int)$POST['pedido_id'] : null;
        $estado = $_POST['estado'] ?? '';

        if (!$orderId || empty($estado)) {
            Session::setFlash('error', 'Datos de actualización incompletos.');
            $this->redirect('/admin/pedidos');
        }

        try {
            $model = new Order();
            $model->updateStatus($orderId, $estado);
            Session::setFlash('success', 'Estado del pedido actualizado correctamente.');
            $this->redirect('/admin/pedidos/detalle/' . $orderId);
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
            $this->redirect('/admin/pedidos');
        }
    }

    // GESTIÓN DE MENSAJES DE CONTACTO
    
    // Lista la bandeja de entrada
    public function messagesIndex() {
        $model = new Contact();
        $messages = $model->getAll();

        $this->renderView('admin/messages/index', [
            'title' => 'Bandeja Mensajes | Admin',
            'headerTitle' => 'Mensajes Recibidos',
            'messages' => $messages
        ], 'admin');
    }

    // Marca un mensaje como leído
    public function messagesMarkRead($id) {
        $id = (int)$id;
        $model = new Contact();

        if ($model->markAsRead($id)) {
            Session::setFlash('success', 'Mensaje marcado como leído.');
        } else {
            Session::setFlash('error', 'No se pudo actualizar el mensaje.');
        }

        $this->redirect('/admin/mensajes');
    }
}
