<?php
// Comprobación de seguridad redundante
Session::requireAdmin();

// Obtiene notificaciones de mensajes pendientes
$contactModel = new Contact();
$unreadMessages = $contactModel->getUnreadCount();
?>
<!DOCTYPE html>
<html lang="es" class="h-full bg-gray-100">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Panel Administrativo | Pastelería Willy') ?></title>
  
  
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
          }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="h-full flex overflow-hidden">

  
  <aside id="admin-sidebar" class="fixed inset-y-0 z-30 flex flex-col w-64 bg-gray-900 text-gray-400 transition-transform duration-300 transform -translate-x-full md:translate-x-0 md:static md:inset-auto">
    
    
    <div class="flex items-center gap-2.5 px-6 h-20 border-b border-gray-800 bg-gray-950">
      
      <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="Logo Pastelería Willy" class="w-10 h-10 rounded-full object-contain">
      <div class="flex flex-col">
        <span class="font-bold text-white font-title text-base">Panel Willy</span>
        <span class="text-[9px] uppercase tracking-widest text-willyGold font-bold">Administrador</span>
      </div>
    </div>

    
    <nav class="flex-grow px-4 py-6 space-y-1.5 overflow-y-auto">
      <a href="<?= BASE_URL ?>/admin" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-gray-800 hover:text-white transition duration-200">
        <i class="fa-solid fa-chart-pie text-lg text-willyGold"></i> Dashboard
      </a>
      
      <a href="<?= BASE_URL ?>/admin/categorias" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-gray-800 hover:text-white transition duration-200">
        <i class="fa-solid fa-tags text-lg text-emerald-400"></i> Categorías
      </a>

      <a href="<?= BASE_URL ?>/admin/productos" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-gray-800 hover:text-white transition duration-200">
        <i class="fa-solid fa-cookie-bite text-lg text-orange-400"></i> Productos
      </a>

      <a href="<?= BASE_URL ?>/admin/pedidos" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-gray-800 hover:text-white transition duration-200 justify-between">
        <div class="flex items-center gap-3">
          <i class="fa-solid fa-truck-loading text-lg text-blue-400"></i> Pedidos
        </div>
      </a>

      <a href="<?= BASE_URL ?>/admin/mensajes" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-gray-800 hover:text-white transition duration-200 justify-between">
        <div class="flex items-center gap-3">
          <i class="fa-solid fa-envelope text-lg text-indigo-400"></i> Mensajes
        </div>
        <?php if ($unreadMessages > 0): ?>
          <span class="bg-willyRed text-white text-[10px] font-bold px-2 py-0.5 rounded-full"><?= $unreadMessages ?></span>
        <?php endif; ?>
      </a>

      <div class="border-t border-gray-800 my-4 pt-4"></div>

      <a href="<?= BASE_URL ?>/" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-gray-500 hover:bg-gray-800 hover:text-white transition duration-200">
        <i class="fa-solid fa-globe text-lg"></i> Ver Sitio Web
      </a>
    </nav>

    
    <div class="p-4 border-t border-gray-800 bg-gray-950">
      <div class="flex items-center justify-between">
        <div class="flex flex-col">
          <span class="text-xs font-bold text-white"><?= htmlspecialchars(Session::get('admin_name', 'Administrador')) ?></span>
          <span class="text-[10px] text-gray-500">Sesión Activa</span>
        </div>
        <a href="<?= BASE_URL ?>/logout" class="text-gray-400 hover:text-willyRed p-2 rounded-lg transition" title="Cerrar Sesión">
          <i class="fa-solid fa-power-off text-lg"></i>
        </a>
      </div>
    </div>
  </aside>

  
  <div class="flex-grow flex flex-col min-w-0 overflow-hidden">
    
    
    <header class="flex-shrink-0 bg-white shadow-sm flex items-center justify-between px-6 h-20 border-b border-gray-200 z-10">
      <div class="flex items-center gap-4">
        
        <button id="admin-sidebar-toggle" class="md:hidden text-gray-600 hover:text-gray-900 focus:outline-none p-2 rounded-md">
          <i class="fa-solid fa-bars text-xl"></i>
        </button>
        <h1 class="text-xl font-bold text-gray-800 font-title hidden md:block"><?= htmlspecialchars($headerTitle ?? 'Dashboard General') ?></h1>
      </div>

      <div class="flex items-center gap-4">
        
        <a href="<?= BASE_URL ?>/admin/mensajes" class="relative p-2 text-gray-400 hover:text-gray-600 transition" title="Bandeja de Entrada">
          <i class="fa-solid fa-bell text-xl"></i>
          <?php if ($unreadMessages > 0): ?>
            <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-willyRed rounded-full ring-2 ring-white"></span>
          <?php endif; ?>
        </a>
        <div class="h-6 w-px bg-gray-200"></div>
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-willyGold text-willyRed flex items-center justify-center font-bold text-sm">
            <?= strtoupper(substr(Session::get('admin_name', 'A'), 0, 1)) ?>
          </div>
          <span class="text-sm font-semibold text-gray-700 hidden sm:inline"><?= htmlspecialchars(Session::get('admin_name', 'Admin')) ?></span>
        </div>
      </div>
    </header>

    
    <main class="flex-grow p-6 overflow-y-auto bg-gray-50">
