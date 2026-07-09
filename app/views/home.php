<?php
$whatsappLink = "https://api.whatsapp.com/send?phone=" . COMPANY_WHATSAPP . "&text=" . urlencode("Hola Pastelería Willy, me gustaría cotizar un pedido para un evento.");
?>

<section class="relative bg-willyCream overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10 flex flex-col lg:flex-row items-center gap-8">
    
    
    <div class="flex-1 text-center lg:text-left space-y-4 z-10">
      <span class="inline-block bg-willyRed/10 text-willyRed font-bold px-4 py-1.5 rounded-full text-xs sm:text-sm">
        <i class="fa-solid fa-star mr-1 text-willyGold"></i> 10 Años de Pasión y Calidad
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-gray-950 leading-tight">
        Endulzamos tus momentos especiales <span class="text-willyRed">desde 2015</span>
      </h1>
      <p class="text-gray-600 text-sm sm:text-base md:text-lg max-w-xl mx-auto lg:mx-0 leading-relaxed">
        Tortas personalizadas, postres finos y bocaditos artesanales elaborados con ingredientes de primera y la calidez familiar que nos caracteriza.
      </p>
      
      <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
        <a href="<?= BASE_URL ?>/catalogo" class="bg-willyRed hover:bg-red-700 text-white font-bold px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5 text-center text-sm sm:text-base">
          <i class="fa-solid fa-cookie-bite mr-2"></i> Ver Catálogo
        </a>
        <a href="<?= BASE_URL ?>/pedidos" class="bg-willyGold hover:bg-yellow-500 text-gray-950 font-bold px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5 text-center text-sm sm:text-base">
          <i class="fa-solid fa-paper-plane mr-2"></i> Realizar Pedido
        </a>
      </div>
    </div>

    
    <div class="flex-1 relative flex justify-center items-center">
      
      <div class="absolute w-72 h-72 sm:w-80 sm:h-80 bg-willyGold rounded-full filter blur-3xl opacity-20 -z-10"></div>
      
      <div class="relative w-full max-w-sm">
        
        <div class="bg-white p-3.5 rounded-2xl shadow-2xl rotate-3 hover:rotate-0 transition duration-500 border border-gray-100">
          
          <img src="<?= BASE_URL ?>/public/uploads/torta-selva-negra.webp" alt="Nuestra Famosa Selva Negra" class="w-full h-64 sm:h-72 rounded-xl object-cover shadow-inner">
          <div class="mt-3 flex justify-between items-center">
            <div>
              <h3 class="font-bold text-gray-800 font-title text-base">Tortas Finas</h3>
              <p class="text-xs text-gray-500">Decorado 100% artesanal</p>
            </div>
            <span class="text-willyRed font-bold text-base">Desde S/ 65.00</span>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>


<section class="py-10 bg-white border-y border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    
    
    <div class="flex gap-4 items-start p-4">
      <div class="w-12 h-12 rounded-xl bg-willyGold/20 text-willyRed flex items-center justify-center flex-shrink-0 text-xl font-bold">
        <i class="fa-solid fa-seedling"></i>
      </div>
      <div>
        <h4 class="font-bold text-gray-900 text-base">Insumos de Calidad</h4>
        <p class="text-sm text-gray-600 mt-1">Garantizamos frescura e ingredientes naturales en cada receta.</p>
      </div>
    </div>

    
    <div class="flex gap-4 items-start p-4">
      <div class="w-12 h-12 rounded-xl bg-willyGold/20 text-willyRed flex items-center justify-center flex-shrink-0 text-xl font-bold">
        <i class="fa-solid fa-heart"></i>
      </div>
      <div>
        <h4 class="font-bold text-gray-900 text-base">Producción Artesanal</h4>
        <p class="text-sm text-gray-600 mt-1">Elaboración tradicional hecha con amor y cuidado minucioso.</p>
      </div>
    </div>

    
    <div class="flex gap-4 items-start p-4">
      <div class="w-12 h-12 rounded-xl bg-willyGold/20 text-willyRed flex items-center justify-center flex-shrink-0 text-xl font-bold">
        <i class="fa-solid fa-wand-magic-sparkles"></i>
      </div>
      <div>
        <h4 class="font-bold text-gray-900 text-base">Diseño Personalizado</h4>
        <p class="text-sm text-gray-600 mt-1">Plasmamos tus ideas temáticas en pasteles espectaculares.</p>
      </div>
    </div>

    
    <div class="flex gap-4 items-start p-4">
      <div class="w-12 h-12 rounded-xl bg-willyGold/20 text-willyRed flex items-center justify-center flex-shrink-0 text-xl font-bold">
        <i class="fa-solid fa-truck-fast"></i>
      </div>
      <div>
        <h4 class="font-bold text-gray-900 text-base">Pedidos Programados</h4>
        <p class="text-sm text-gray-600 mt-1">Entregas puntuales en Lurigancho y zonas aledañas de Lima.</p>
      </div>
    </div>

  </div>
</section>


<section class="py-12 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
    <span class="text-xs font-bold uppercase tracking-widest text-willyRed">Nuestras Especialidades</span>
    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-950">Explora por Categoría</h2>
    <div class="w-16 h-1 bg-willyGold mx-auto rounded-full"></div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 pt-12">
      <?php foreach ($categories as $cat): ?>
        <a href="<?= BASE_URL ?>/catalogo?categoria_id=<?= $cat['id'] ?>" class="group bg-white p-6 rounded-2xl shadow-sm hover:shadow-md border border-gray-100 transition duration-300 text-center flex flex-col items-center">
          <div class="w-16 h-16 rounded-full bg-willyPink text-willyRed flex items-center justify-center text-2xl group-hover:bg-willyGold group-hover:text-gray-900 transition duration-300 mb-4">
            <?php 
              // Iconos dinámicos según categoría
              $icon = 'fa-birthday-cake';
              if (strpos($cat['slug'], 'personalizada') !== false) $icon = 'fa-wand-magic-sparkles';
              elseif (strpos($cat['slug'], 'cupcake') !== false) $icon = 'fa-cookie';
              elseif (strpos($cat['slug'], 'bocadito') !== false) $icon = 'fa-bowl-food';
              elseif (strpos($cat['slug'], 'empanada') !== false) $icon = 'fa-bread-slice';
              elseif (strpos($cat['slug'], 'postre') !== false) $icon = 'fa-ice-cream';
              elseif (strpos($cat['slug'], 'promo') !== false) $icon = 'fa-tags';
            ?>
            <i class="fa-solid <?= $icon ?>"></i>
          </div>
          <h3 class="font-bold text-gray-800 group-hover:text-willyRed transition text-sm sm:text-base"><?= htmlspecialchars($cat['nombre']) ?></h3>
          <p class="text-xs text-gray-500 mt-1 line-clamp-2"><?= htmlspecialchars($cat['descripcion'] ?? '') ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
    <div class="text-center">
      <span class="text-xs font-bold uppercase tracking-widest text-willyRed">Los más pedidos</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-950">Favoritos de la Casa</h2>
      <div class="w-16 h-1 bg-willyGold mx-auto rounded-full mt-2"></div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pt-12">
      <?php foreach ($featuredProducts as $prod): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover flex flex-col">
          
          <div class="h-56 bg-gray-100 relative flex items-center justify-center text-gray-400 overflow-hidden">
            <?php 
              $imgPath = PATH_UPLOADS . '/' . $prod['imagen'];
              if (file_exists($imgPath) && !empty($prod['imagen'])): 
            ?>
              <img src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($prod['imagen']) ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition" loading="lazy">
            <?php else: ?>
              <i class="fa-solid fa-cake-candles text-5xl text-willyBrown/20"></i>
            <?php endif; ?>
            <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm text-willyRed font-bold text-xs px-3 py-1 rounded-full shadow-sm">
              <i class="fa-solid fa-fire mr-1 text-willyGold animate-pulse"></i> Destacado
            </span>
          </div>

          
          <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
            <div>
              <span class="text-[10px] uppercase font-bold tracking-wider text-willyBrown">Postre Artesanal</span>
              <h3 class="font-bold text-gray-900 text-lg leading-tight mt-1 line-clamp-1"><?= htmlspecialchars($prod['nombre']) ?></h3>
              <p class="text-gray-500 text-xs mt-1.5 line-clamp-2"><?= htmlspecialchars($prod['descripcion'] ?? '') ?></p>
            </div>
            
            <div class="flex items-center justify-between pt-2">
              <span class="font-extrabold text-gray-950 text-lg"><?= Utils::formatMoney($prod['precio']) ?></span>
              <a href="<?= BASE_URL ?>/catalogo/producto/<?= $prod['id'] ?>" class="w-9 h-9 rounded-full bg-willyCream text-willyRed hover:bg-willyRed hover:text-white flex items-center justify-center transition duration-300" title="Ver Detalles">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    
    <div class="text-center pt-8">
      <a href="<?= BASE_URL ?>/catalogo" class="inline-flex items-center gap-2 text-willyRed font-bold hover:text-red-700 transition">
        Ver catálogo completo <i class="fa-solid fa-chevron-right text-xs"></i>
      </a>
    </div>
  </div>
</section>


<section class="py-20 bg-willyCream/50 border-t border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
    <span class="text-xs font-bold uppercase tracking-widest text-willyRed">Testimonios de Clientes</span>
    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-950">¿Qué dicen de nosotros?</h2>
    <div class="w-16 h-1 bg-willyGold mx-auto rounded-full"></div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-12">
      
      
      <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-left flex flex-col justify-between">
        <div class="space-y-4">
          <div class="flex text-willyGold gap-1">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-gray-600 text-sm italic leading-relaxed">
            "Pedí la Torta Selva Negra para el cumpleaños de mi papá y a todos los invitados les encantó. Estaba súper esponjosa y muy bien humedecida. ¡100% recomendados!"
          </p>
        </div>
        <div class="flex items-center gap-3 pt-6">
          <div class="w-10 h-10 rounded-full bg-willyRed text-white flex items-center justify-center font-bold text-xs">SM</div>
          <div>
            <h4 class="font-bold text-gray-900 text-sm">Sandro Mendoza</h4>
            <span class="text-[10px] text-gray-500">Cliente de Lurigancho</span>
          </div>
        </div>
      </div>

      
      <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-left flex flex-col justify-between">
        <div class="space-y-4">
          <div class="flex text-willyGold gap-1">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-gray-600 text-sm italic leading-relaxed">
            "Hicieron la torta temática de Unicornio para mi hijita y quedó exactamente como la foto que les envié por WhatsApp. La masa elástica estaba riquísima y los colores hermosos."
          </p>
        </div>
        <div class="flex items-center gap-3 pt-6">
          <div class="w-10 h-10 rounded-full bg-willyRed text-white flex items-center justify-center font-bold text-xs">AV</div>
          <div>
            <h4 class="font-bold text-gray-900 text-sm">Ana Valenzuela</h4>
            <span class="text-[10px] text-gray-500">Cliente de Jicamarca</span>
          </div>
        </div>
      </div>

      
      <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-left flex flex-col justify-between">
        <div class="space-y-4">
          <div class="flex text-willyGold gap-1">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-gray-600 text-sm italic leading-relaxed">
            "Excelente atención para mis eventos corporativos. Compramos empanadas de carne y bocaditos salados. La puntualidad de la entrega en Jicamarca fue excelente."
          </p>
        </div>
        <div class="flex items-center gap-3 pt-6">
          <div class="w-10 h-10 rounded-full bg-willyRed text-white flex items-center justify-center font-bold text-xs">JR</div>
          <div>
            <h4 class="font-bold text-gray-900 text-sm">Julio Rivas</h4>
            <span class="text-[10px] text-gray-500">Administrador de Eventos</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="py-16 bg-gray-950 text-white relative overflow-hidden">
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(214,40,40,0.15),transparent)]"></div>
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-6">
    <h2 class="text-3xl sm:text-4xl font-extrabold font-title">¿Tienes un evento especial o antojo de algo dulce?</h2>
    <p class="text-gray-400 max-w-xl mx-auto text-base sm:text-lg">
      Escríbenos directamente por WhatsApp y te asesoramos de forma personalizada para cotizar tortas temáticas, combos especiales o bocaditos por mayor.
    </p>
    <div class="pt-4 flex flex-col sm:flex-row justify-center gap-4">
      <a href="<?= $whatsappLink ?>" target="_blank" class="bg-[#25D366] hover:bg-[#1ebd59] text-white font-extrabold px-8 py-4 rounded-full shadow-lg transition duration-300 flex items-center justify-center gap-2">
        <i class="fa-brands fa-whatsapp text-2xl"></i> Conversar por WhatsApp
      </a>
      <a href="<?= BASE_URL ?>/pedidos" class="bg-willyGold hover:bg-yellow-500 text-gray-950 font-extrabold px-8 py-4 rounded-full shadow-lg transition duration-300 flex items-center justify-center gap-2">
        <i class="fa-solid fa-shopping-basket text-lg"></i> Formulario de Pedido
      </a>
    </div>
  </div>
</section>
