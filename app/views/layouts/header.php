<?php
// Obtener la ruta actual para el menú activo
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
$relativePath = '/' . ltrim(substr($currentPath, strlen($basePath)), '/');

function isActiveRoute($route, $relativePath) {
    if ($route === '/' && ($relativePath === '/' || $relativePath === '/index.php' || $relativePath === '')) {
        return true;
    }
    if ($route !== '/' && strpos($relativePath, $route) === 0) {
        return true;
    }
    return false;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Pastelería Fina Willy') ?></title>
  <link rel="icon" type="image/png" href="<?= BASE_URL ?>/public/assets/logo.png">

  
  <script src="https://cdn.tailwindcss.com"></script>
  
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            willyGold: '#FFD600',
            willyRed: '#D62828',
            willyCream: '#FFF8E7',
            willyBrown: '#8D6E63',
            willyPink: '#FCE4EC',
          }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex flex-col min-h-screen text-gray-800">

  
  <div class="bg-willyRed text-white text-xs py-2 px-4 flex justify-between items-center no-print">
    <div class="flex items-center gap-4">
      <span><i class="fa-solid fa-phone mr-1"></i> <?= COMPANY_PHONE ?></span>
      <span class="hidden md:inline"><i class="fa-solid fa-clock mr-1"></i> Lun a Sab: 8am - 9pm</span>
    </div>
    <div class="flex items-center gap-3">
      <span class="font-bold text-willyGold"><i class="fa-solid fa-truck-fast mr-1.5 animate-pulse"></i> Delivery en Lurigancho y Jicamarca</span>
    </div>
  </div>

  
  <header class="bg-white shadow-md sticky top-0 z-40 no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        
        
        <div class="flex-shrink-0">
          <a href="<?= BASE_URL ?>/" class="flex items-center gap-2.5 group">
            
            <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="Logo Pastelería Willy" class="w-12 h-12 rounded-full object-contain group-hover:scale-110 transition duration-300">
            <div class="flex flex-col">
              <span class="font-bold text-xl tracking-tight text-gray-900 font-title group-hover:text-willyRed transition">
                Pastelería <span class="text-willyRed font-extrabold">Willy</span>
              </span>
              <span class="text-[9px] uppercase tracking-widest text-willyBrown font-bold">Fina repostería artesanal</span>
            </div>
          </a>
        </div>

        
        <nav class="hidden md:flex space-x-8">
          <a href="<?= BASE_URL ?>/" class="font-semibold py-2 px-1 border-b-2 transition duration-300 <?= isActiveRoute('/', $relativePath) ? 'text-willyRed border-willyRed' : 'text-gray-700 border-transparent hover:text-willyRed hover:border-willyRed' ?>">Inicio</a>
          <a href="<?= BASE_URL ?>/nosotros" class="font-semibold py-2 px-1 border-b-2 transition duration-300 <?= isActiveRoute('/nosotros', $relativePath) ? 'text-willyRed border-willyRed' : 'text-gray-700 border-transparent hover:text-willyRed hover:border-willyRed' ?>">Nosotros</a>
          <a href="<?= BASE_URL ?>/catalogo" class="font-semibold py-2 px-1 border-b-2 transition duration-300 <?= isActiveRoute('/catalogo', $relativePath) ? 'text-willyRed border-willyRed' : 'text-gray-700 border-transparent hover:text-willyRed hover:border-willyRed' ?>">Catálogo</a>
          <a href="<?= BASE_URL ?>/contacto" class="font-semibold py-2 px-1 border-b-2 transition duration-300 <?= isActiveRoute('/contacto', $relativePath) ? 'text-willyRed border-willyRed' : 'text-gray-700 border-transparent hover:text-willyRed hover:border-willyRed' ?>">Contacto</a>
        </nav>

        
        <div class="hidden md:flex items-center gap-3">
          <a href="<?= BASE_URL ?>/pedidos" class="bg-willyGold hover:bg-yellow-500 text-gray-950 font-bold px-5 py-2.5 rounded-full shadow-sm hover:shadow transition duration-300 text-sm">
            <i class="fa-solid fa-shopping-basket mr-1.5"></i> Realizar Pedido
          </a>
        </div>

        
        <div class="md:hidden">
          <button id="menu-btn" class="text-gray-700 hover:text-willyRed focus:outline-none p-2 rounded-md transition">
            <i class="fa-solid fa-bars text-2xl"></i>
          </button>
        </div>

      </div>
    </div>

    
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg absolute w-full left-0">
      <div class="px-2 pt-3 pb-4 space-y-1 sm:px-3 text-center">
        <a href="<?= BASE_URL ?>/" class="block font-semibold py-3 px-4 rounded transition <?= isActiveRoute('/', $relativePath) ? 'bg-willyCream text-willyRed' : 'text-gray-700 hover:bg-willyCream hover:text-willyRed' ?>">Inicio</a>
        <a href="<?= BASE_URL ?>/nosotros" class="block font-semibold py-3 px-4 rounded transition <?= isActiveRoute('/nosotros', $relativePath) ? 'bg-willyCream text-willyRed' : 'text-gray-700 hover:bg-willyCream hover:text-willyRed' ?>">Nosotros</a>
        <a href="<?= BASE_URL ?>/catalogo" class="block font-semibold py-3 px-4 rounded transition <?= isActiveRoute('/catalogo', $relativePath) ? 'bg-willyCream text-willyRed' : 'text-gray-700 hover:bg-willyCream hover:text-willyRed' ?>">Catálogo</a>
        <a href="<?= BASE_URL ?>/contacto" class="block font-semibold py-3 px-4 rounded transition <?= isActiveRoute('/contacto', $relativePath) ? 'bg-willyCream text-willyRed' : 'text-gray-700 hover:bg-willyCream hover:text-willyRed' ?>">Contacto</a>
        <div class="pt-4 border-t border-gray-100 px-4">
          <a href="<?= BASE_URL ?>/pedidos" class="w-full bg-willyGold hover:bg-yellow-500 text-gray-950 font-bold py-3 rounded-full shadow block text-center transition">
            <i class="fa-solid fa-shopping-basket mr-1.5"></i> Realizar Pedido
          </a>
        </div>
      </div>
    </div>
  </header>

  
  <div class="fixed bottom-5 left-5 z-50 flex flex-col gap-2 max-w-sm w-full no-print">
    <?php if ($success = Session::getFlash('success')): ?>
      <div class="flash-message bg-emerald-500 text-white p-4 rounded-lg shadow-lg flex items-center justify-between border-l-4 border-emerald-700 animate-slide-in">
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-circle-check text-xl"></i>
          <span class="text-sm font-medium"><?= htmlspecialchars($success) ?></span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200 ml-4"><i class="fa-solid fa-times"></i></button>
      </div>
    <?php endif; ?>

    <?php if ($error = Session::getFlash('error')): ?>
      <div class="flash-message bg-rose-500 text-white p-4 rounded-lg shadow-lg flex items-center justify-between border-l-4 border-rose-700 animate-slide-in">
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-circle-exclamation text-xl"></i>
          <span class="text-sm font-medium"><?= htmlspecialchars($error) ?></span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200 ml-4"><i class="fa-solid fa-times"></i></button>
      </div>
    <?php endif; ?>
  </div>

  
  <main class="flex-grow">
