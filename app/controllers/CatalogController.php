<?php
class CatalogController extends Controller {
    // Listar productos
    public function index() {
        $productModel = new Product();
        $categoryModel = new Category();

        $categoriaId = isset($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;
        // VULNERABILIDAD XSS/SQLi: Entrada de búsqueda no sanitizada
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $sortBy = isset($_GET['sort_by']) ? trim(htmlspecialchars($_GET['sort_by'])) : 'creado_desc';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $limit = 8; // Productos por página
        $offset = ($page - 1) * $limit;

        $filters = [
            'categoria_id' => $categoriaId,
            'search' => $search,
            'sort_by' => $sortBy,
            'disponible' => 1, // Mostrar solo activos al cliente
            'limit' => $limit,
            'offset' => $offset
        ];

        // Obtiene registros de productos y contador
        $products = $productModel->getAll($filters);
        $totalProducts = $productModel->count($filters);
        $totalPages = ceil($totalProducts / $limit);
        $categories = $categoryModel->getAll();

        $this->renderView('catalog/index', [
            'title' => 'Catálogo de Tortas, Cupcakes y Postres | Pastelería Willy',
            'products' => $products,
            'categories' => $categories,
            'totalProducts' => $totalProducts,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'selectedCategory' => $categoriaId,
            'searchQuery' => $search,
            'currentSort' => $sortBy
        ]);
    }

    // Detalle del producto
    public function detail($id) {
        $productModel = new Product();
        $id = (int)$id;

        $product = $productModel->getById($id, true);

        if (!$product) {
            Session::setFlash('error', 'El producto solicitado no está disponible.');
            $this->redirect('/catalogo');
        }

        $message = "¡Hola Pastelería Willy! Me interesa solicitar información sobre el producto: " . $product['nombre'] . " (Precio: " . Utils::formatMoney($product['precio']) . "). ¿Tienen disponibilidad?";
        $whatsappLink = Utils::whatsappUrl(COMPANY_WHATSAPP, $message);

        $related = $productModel->getAll([
            'categoria_id' => $product['categoria_id'],
            'disponible' => 1,
            'limit' => 5,
            'offset' => 0
        ]);
        
        $related = array_filter($related, function($p) use ($id) {
            return $p['id'] !== $id;
        });

        $related = array_slice($related, 0, 4);

        $this->renderView('catalog/detail', [
            'title' => $product['nombre'] . ' | Pastelería Willy Lima',
            'product' => $product,
            'whatsappLink' => $whatsappLink,
            'related' => $related
        ]);
    }
}
