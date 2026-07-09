
<div class="bg-gray-50 border-b border-gray-100 py-4 no-print">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs font-semibold text-gray-500 flex items-center gap-2">
    <a href="<?= BASE_URL ?>/" class="hover:text-willyRed transition">Inicio</a>
    <i class="fa-solid fa-chevron-right text-[8px]"></i>
    <a href="<?= BASE_URL ?>/catalogo" class="hover:text-willyRed transition">Catálogo</a>
    <i class="fa-solid fa-chevron-right text-[8px]"></i>
    <span class="text-gray-800"><?= htmlspecialchars($product['nombre']) ?></span>
  </div>
</div>


<section class="py-12 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
      
      
      <div class="space-y-4">
        <div class="w-full h-[450px] bg-gray-50 rounded-3xl overflow-hidden border border-gray-100 flex items-center justify-center text-gray-300 relative shadow-sm">
          <?php 
            $imgPath = PATH_UPLOADS . '/' . $product['imagen'];
            if (file_exists($imgPath) && !empty($product['imagen'])): 
          ?>
            <img id="main-product-image" src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($product['imagen']) ?>" alt="<?= htmlspecialchars($product['nombre']) ?>" class="w-full h-full object-cover">
          <?php else: ?>
            <i class="fa-solid fa-cake-candles text-9xl text-willyBrown/20"></i>
          <?php endif; ?>
        </div>
        
        
        <div class="flex gap-3 justify-center">
          <?php if (file_exists($imgPath) && !empty($product['imagen'])): ?>
            <img src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($product['imagen']) ?>" class="gallery-thumb w-20 h-20 rounded-xl object-cover border-2 border-[#FFD600] ring-2 ring-yellow-400 cursor-pointer transition shadow-sm hover:scale-105" data-src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($product['imagen']) ?>">
            
            <div class="w-20 h-20 rounded-xl bg-willyCream border border-gray-100 flex items-center justify-center text-willyRed cursor-pointer hover:border-willyGold transition shadow-sm" onclick="alert('Detalle de preparación artesanal: Todo se decora con masa fina a mano.')">
              <i class="fa-solid fa-wand-magic-sparkles text-xl"></i>
            </div>
            <div class="w-20 h-20 rounded-xl bg-willyCream border border-gray-100 flex items-center justify-center text-willyBrown cursor-pointer hover:border-willyGold transition shadow-sm" onclick="alert('Ingredientes 100% frescos: Libre de preservantes artificiales.')">
              <i class="fa-solid fa-leaf text-xl"></i>
            </div>
          <?php endif; ?>
        </div>
      </div>

      
      <div class="space-y-6 lg:pl-6">
        
        
        <div class="flex items-center gap-3">
          <span class="bg-gray-100 text-gray-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full">
            <?= htmlspecialchars($product['categoria_nombre']) ?>
          </span>
          <?php if ($product['disponible'] == 1): ?>
            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Disponible
            </span>
          <?php else: ?>
            <span class="bg-rose-100 text-rose-800 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-rose-500"></span> Agotado Temporal
            </span>
          <?php endif; ?>
        </div>

        
        <div class="space-y-2">
          <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 font-title leading-tight"><?= htmlspecialchars($product['nombre']) ?></h1>
          <p class="text-xs text-gray-400"><i class="fa-solid fa-eye mr-1"></i> Visualizado <?= $product['visitas'] ?> veces recientemente</p>
        </div>

        
        <div class="bg-willyCream/40 border border-willyGold/20 rounded-2xl p-6">
          <span class="text-xs text-gray-500 font-bold uppercase tracking-wider">Precio Sugerido</span>
          <div class="text-3xl font-black text-gray-950 mt-1"><?= Utils::formatMoney($product['precio']) ?></div>
        </div>

        
        <div class="space-y-2">
          <h4 class="font-bold text-gray-900 text-sm uppercase tracking-wider border-b border-gray-100 pb-2">Descripción del Producto</h4>
          <p class="text-gray-600 text-sm leading-relaxed"><?= nl2br(htmlspecialchars($product['descripcion'] ?? 'Sin descripción disponible.')) ?></p>
        </div>

        
        <?php if (!empty($product['ingredientes'])): ?>
          <div class="space-y-2">
            <h4 class="font-bold text-gray-900 text-sm uppercase tracking-wider border-b border-gray-100 pb-2">Ingredientes & Alérgenos</h4>
            <p class="text-gray-500 text-xs leading-relaxed"><i class="fa-solid fa-circle-info mr-1 text-willyGold"></i> <?= htmlspecialchars($product['ingredientes']) ?></p>
          </div>
        <?php endif; ?>

        
        <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-gray-100 no-print">
          
          <a href="<?= $whatsappLink ?>" target="_blank" class="flex-1 bg-[#25D366] hover:bg-[#1ebd59] text-white font-extrabold px-6 py-4 rounded-full shadow-md hover:shadow-lg transition duration-300 text-center flex items-center justify-center gap-2">
            <i class="fa-brands fa-whatsapp text-2xl"></i> Solicitar por WhatsApp
          </a>
          
          <a href="<?= BASE_URL ?>/pedidos?product_id=<?= $product['id'] ?>" class="flex-1 bg-willyGold hover:bg-yellow-500 text-gray-950 font-extrabold px-6 py-4 rounded-full shadow-md hover:shadow-lg transition duration-300 text-center flex items-center justify-center gap-2">
            <i class="fa-solid fa-shopping-basket text-lg"></i> Reservar en Línea
          </a>
        </div>

      </div>
    </div>

    
    <?php if (!empty($related)): ?>
      <div class="mt-24 border-t border-gray-100 pt-16">
        <h2 class="text-2xl font-bold text-gray-950 font-title mb-8 text-center sm:text-left">Productos Similares Recomendados</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          <?php foreach ($related as $rel): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover flex flex-col justify-between">
              <div class="h-44 bg-gray-50 flex items-center justify-center overflow-hidden">
                <?php 
                  $relImg = PATH_UPLOADS . '/' . $rel['imagen'];
                  if (file_exists($relImg) && !empty($rel['imagen'])): 
                ?>
                  <img src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($rel['imagen']) ?>" alt="<?= htmlspecialchars($rel['nombre']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <i class="fa-solid fa-cake-candles text-4xl text-willyBrown/20"></i>
                <?php endif; ?>
              </div>
              <div class="p-5 space-y-3">
                <h3 class="font-bold text-gray-900 text-sm leading-tight line-clamp-1"><?= htmlspecialchars($rel['nombre']) ?></h3>
                <div class="flex justify-between items-center">
                  <span class="font-bold text-gray-950 text-sm"><?= Utils::formatMoney($rel['precio']) ?></span>
                  <a href="<?= BASE_URL ?>/catalogo/producto/<?= $rel['id'] ?>" class="text-willyRed font-bold text-xs hover:underline">Ver</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>
