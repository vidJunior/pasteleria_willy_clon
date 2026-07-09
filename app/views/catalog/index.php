
<section class="bg-willyCream py-6 border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
    <span class="text-xs font-bold uppercase tracking-widest text-willyRed">Dulces antojos a un clic</span>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-950 font-title">Nuestro Catálogo Fino</h1>
    <div class="w-16 h-1 bg-willyGold mx-auto rounded-full mt-2"></div>
  </div>
</section>


<section class="py-6 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    
    <form id="filter-form" method="GET" action="<?= BASE_URL ?>/catalogo" class="bg-gray-50 p-4 rounded-2xl border border-gray-100 mb-6 shadow-sm flex flex-col lg:flex-row gap-4 items-center justify-between">
      
      
      <div class="flex w-full lg:max-w-md items-center gap-2">
        <div class="relative flex-1">
          <input type="text" name="search" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Buscar torta, empanada..." class="w-full bg-white border border-gray-200 rounded-full px-5 py-3 pl-12 text-sm focus:outline-none focus:border-willyRed focus:ring-1 focus:ring-willyRed transition duration-200">
          <i class="fa-solid fa-search absolute left-4 top-3.5 text-gray-400"></i>
        </div>
        <button type="submit" class="bg-willyRed hover:bg-red-700 text-white font-bold px-5 py-3 rounded-full text-sm shadow-sm transition duration-200 flex items-center gap-1.5 flex-shrink-0">
          <i class="fa-solid fa-magnifying-glass"></i> Buscar
        </button>
      </div>

      
      <div class="w-full lg:max-w-xs">
        <select name="categoria_id" class="auto-submit w-full bg-white border border-gray-200 rounded-full px-5 py-3 text-sm focus:outline-none focus:border-willyRed transition duration-200 cursor-pointer">
          <option value="">Todas las Categorías</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $selectedCategory == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      
      <div class="w-full lg:max-w-xs">
        <select name="sort_by" class="auto-submit w-full bg-white border border-gray-200 rounded-full px-5 py-3 text-sm focus:outline-none focus:border-willyRed transition duration-200 cursor-pointer">
          <option value="creado_desc" <?= $currentSort === 'creado_desc' ? 'selected' : '' ?>>Más recientes</option>
          <option value="precio_asc" <?= $currentSort === 'precio_asc' ? 'selected' : '' ?>>Precio: Menor a Mayor</option>
          <option value="precio_desc" <?= $currentSort === 'precio_desc' ? 'selected' : '' ?>>Precio: Mayor a Menor</option>
          <option value="nombre_asc" <?= $currentSort === 'nombre_asc' ? 'selected' : '' ?>>Nombre: A - Z</option>
          <option value="nombre_desc" <?= $currentSort === 'nombre_desc' ? 'selected' : '' ?>>Nombre: Z - A</option>
          <option value="visitas_desc" <?= $currentSort === 'visitas_desc' ? 'selected' : '' ?>>Más populares</option>
        </select>
      </div>

      
      <?php if (!empty($searchQuery) || $selectedCategory || $currentSort !== 'creado_desc'): ?>
        <a href="<?= BASE_URL ?>/catalogo" class="text-xs font-bold text-willyRed hover:underline flex items-center gap-1">
          <i class="fa-solid fa-rotate-left"></i> Limpiar Filtros
        </a>
      <?php endif; ?>

    </form>

    
    <?php if (!empty($searchQuery)): ?>
      <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-sm">
        <p class="text-blue-800">Mostrando resultados para: <strong class="text-blue-900"><?= htmlspecialchars($searchQuery) ?></strong></p>
      </div>
    <?php endif; ?>

    
    <?php if (empty($products)): ?>
      <div class="text-center py-20 bg-gray-50 rounded-2xl border border-dashed border-gray-200 space-y-4">
        <i class="fa-solid fa-cookie-bite text-willyBrown/25 text-7xl"></i>
        <h3 class="text-lg font-bold text-gray-700">No encontramos productos coincidentes</h3>
        <p class="text-sm text-gray-500 max-w-sm mx-auto">Prueba cambiando tu búsqueda o seleccionando otra categoría en los filtros.</p>
        <a href="<?= BASE_URL ?>/catalogo" class="mt-2 inline-block bg-willyGold hover:bg-yellow-500 text-gray-900 font-bold px-6 py-2.5 rounded-full text-xs transition shadow-sm">Ver Todo</a>
      </div>
    <?php else: ?>
      
      
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($products as $prod): ?>
          <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover flex flex-col justify-between">
            
            
            <div class="h-56 bg-gray-50 relative flex items-center justify-center text-gray-400 overflow-hidden">
              <?php 
                $imgPath = PATH_UPLOADS . '/' . $prod['imagen'];
                if (file_exists($imgPath) && !empty($prod['imagen'])): 
              ?>
                <img src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($prod['imagen']) ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition" loading="lazy">
              <?php else: ?>
                <i class="fa-solid fa-cake-candles text-5xl text-willyBrown/20"></i>
              <?php endif; ?>
              
              
              <span class="absolute bottom-3 left-3 bg-gray-900/70 backdrop-blur-sm text-white font-medium text-[10px] px-2.5 py-1 rounded-full uppercase tracking-wider">
                <?= htmlspecialchars($prod['categoria_nombre']) ?>
              </span>
            </div>

            
            <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
              <div>
                <h3 class="font-bold text-gray-900 text-base leading-tight line-clamp-1"><?= htmlspecialchars($prod['nombre']) ?></h3>
                <p class="text-gray-500 text-xs mt-1.5 line-clamp-2"><?= htmlspecialchars($prod['descripcion'] ?? 'Sin descripción.') ?></p>
              </div>
              
              <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                <div class="flex flex-col">
                  <span class="text-[9px] uppercase tracking-wider text-gray-400 font-bold">Precio</span>
                  <span class="font-extrabold text-gray-950 text-base"><?= Utils::formatMoney($prod['precio']) ?></span>
                </div>
                <a href="<?= BASE_URL ?>/catalogo/producto/<?= $prod['id'] ?>" class="bg-willyRed hover:bg-red-700 text-white font-bold px-4 py-2 rounded-full text-xs transition duration-200 shadow-sm">
                  Ver Detalles
                </a>
              </div>
            </div>

          </div>
        <?php endforeach; ?>
      </div>

      
      <?php if ($totalPages > 1): ?>
        <nav class="flex justify-center items-center gap-2 mt-16 no-print">
          
          
          <?php if ($currentPage > 1): ?>
            <a href="<?= buildUrl($currentPage - 1, $selectedCategory, $searchQuery, $currentSort) ?>" class="w-10 h-10 rounded-full border border-gray-200 hover:border-willyRed hover:text-willyRed flex items-center justify-center transition"><i class="fa-solid fa-chevron-left text-sm"></i></a>
          <?php endif; ?>

          
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="<?= buildUrl($i, $selectedCategory, $searchQuery, $currentSort) ?>" class="w-10 h-10 rounded-full border flex items-center justify-center font-bold text-sm transition <?= $currentPage == $i ? 'bg-willyGold border-willyGold text-gray-950' : 'border-gray-200 hover:border-willyRed hover:text-willyRed' ?>">
              <?= $i ?>
            </a>
          <?php endfor; ?>

          
          <?php if ($currentPage < $totalPages): ?>
            <a href="<?= buildUrl($currentPage + 1, $selectedCategory, $searchQuery, $currentSort) ?>" class="w-10 h-10 rounded-full border border-gray-200 hover:border-willyRed hover:text-willyRed flex items-center justify-center transition"><i class="fa-solid fa-chevron-right text-sm"></i></a>
          <?php endif; ?>

        </nav>
      <?php endif; ?>

    <?php endif; ?>

  </div>
</section>

<?php
// Función auxiliar interna para armar la URL de la página reteniendo los filtros
function buildUrl($page, $category, $search, $sort) {
    $params = ['page' => $page];
    if ($category) $params['categoria_id'] = $category;
    if (!empty($search)) $params['search'] = $search;
    if ($sort !== 'creado_desc') $params['sort_by'] = $sort;
    return BASE_URL . '/catalogo?' . http_build_query($params);
}
?>
