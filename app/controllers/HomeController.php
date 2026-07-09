<?php
class HomeController extends Controller {
    // Renderiza la página principal
    public function index() {
        $productModel = new Product();
        $categoryModel = new Category();

        // Obtiene productos populares más visitados y todas las categorías
        $featuredProducts = $productModel->getFeatured(4);
        $categories = $categoryModel->getAll();

        $this->renderView('home', [
            'title' => 'Pastelería Fina Willy | Tortas y Postres Artesanales en Lima',
            'featuredProducts' => $featuredProducts,
            'categories' => $categories
        ]);
    }

    // Renderiza la sección "Nosotros"
    public function about() {
        $this->renderView('about', [
            'title' => 'Sobre Nosotros | Pastelería Fina Willy S.A.C.'
        ]);
    }
}
