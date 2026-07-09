  </main> 

  
  <footer class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t-4 border-willyGold no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
      
      
      <div class="space-y-4">
        <div class="flex items-center gap-2.5">
          
          <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="Logo Pastelería Willy" class="w-10 h-10 rounded-full object-contain">
          <span class="font-bold text-lg text-white font-title">Pastelería Willy</span>
        </div>
        <p class="text-sm text-gray-400 leading-relaxed">
          Endulzamos tus momentos especiales desde 2015. Productos elaborados de forma artesanal con la máxima calidad y pasión.
        </p>
        <div class="text-xs text-gray-500 space-y-1">
          <p>Razón Social: <?= COMPANY_NAME ?></p>
          <p>RUC: <?= COMPANY_RUC ?></p>
        </div>
      </div>

      
      <div>
        <h3 class="text-white font-bold text-sm uppercase tracking-wider mb-5 font-title border-b border-gray-800 pb-2">Enlaces Rápidos</h3>
        <ul class="space-y-2 text-sm">
          <li><a href="<?= BASE_URL ?>/" class="hover:text-willyGold transition"><i class="fa-solid fa-chevron-right mr-1.5 text-xs text-willyGold"></i>Inicio</a></li>
          <li><a href="<?= BASE_URL ?>/nosotros" class="hover:text-willyGold transition"><i class="fa-solid fa-chevron-right mr-1.5 text-xs text-willyGold"></i>Nosotros</a></li>
          <li><a href="<?= BASE_URL ?>/catalogo" class="hover:text-willyGold transition"><i class="fa-solid fa-chevron-right mr-1.5 text-xs text-willyGold"></i>Catálogo de Productos</a></li>
          <li><a href="<?= BASE_URL ?>/contacto" class="hover:text-willyGold transition"><i class="fa-solid fa-chevron-right mr-1.5 text-xs text-willyGold"></i>Ubicación y Contacto</a></li>
        </ul>
      </div>

      
      <div>
        <h3 class="text-white font-bold text-sm uppercase tracking-wider mb-5 font-title border-b border-gray-800 pb-2">Atención al Cliente</h3>
        <ul class="space-y-3 text-sm">
          <li class="flex items-start gap-2.5">
            <i class="fa-solid fa-map-marker-alt text-willyGold mt-1"></i>
            <span class="text-gray-400 leading-snug"><?= COMPANY_ADDRESS ?></span>
          </li>
          <li class="flex items-center gap-2.5">
            <i class="fa-solid fa-phone text-willyGold"></i>
            <span><?= COMPANY_PHONE ?></span>
          </li>
          <li class="flex items-center gap-2.5">
            <i class="fa-solid fa-envelope text-willyGold"></i>
            <a href="mailto:<?= COMPANY_EMAIL ?>" class="hover:underline"><?= COMPANY_EMAIL ?></a>
          </li>
        </ul>
      </div>

      
      <div>
        <h3 class="text-white font-bold text-sm uppercase tracking-wider mb-5 font-title border-b border-gray-800 pb-2">Horario</h3>
        <p class="text-sm leading-relaxed mb-4 text-gray-400">
          <?= COMPANY_HOURS ?>
        </p>
        <div class="flex gap-3">
          <a href="https://www.facebook.com/PasteleriaWilly" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-willyRed hover:text-white transition duration-300" title="Síguenos en Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/pasteleria_willy" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-willyRed hover:text-white transition duration-300" title="Síguenos en Instagram"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>

    </div>

    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-6 border-t border-gray-800 text-center text-xs text-gray-500">
      <p>&copy; <?= date('Y') ?> <?= COMPANY_NAME ?>. Todos los derechos reservados. | Diseñado y Desarrollado con Pasión Artesanal.</p>
    </div>
  </footer>

  
  <?php
    $whatsappMsg = "¡Hola! Quisiera realizar una consulta sobre sus tortas y postres finos.";
    $whatsappLink = Utils::whatsappUrl(COMPANY_WHATSAPP, $whatsappMsg);
  ?>
  <a href="<?= $whatsappLink ?>" target="_blank" class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-16 h-16 bg-[#25D366] text-white rounded-full shadow-2xl hover:bg-[#128C7E] transition duration-300 whatsapp-float no-print" title="Contáctanos por WhatsApp">
    <div class="whatsapp-ring"></div>
    <i class="fa-brands fa-whatsapp text-3xl"></i>
  </a>

  
  <script src="<?= BASE_URL ?>/public/js/app.js"></script>
</body>
</html>
