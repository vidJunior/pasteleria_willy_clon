
<section class="bg-willyCream py-6 border-b border-gray-100">
  <div class="max-w-4xl mx-auto px-4 text-center space-y-2">
    <span class="text-xs font-bold uppercase tracking-widest text-willyRed">Estamos para escucharte</span>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-950 font-title">Contacto y Ubicación</h1>
    <div class="w-16 h-1 bg-willyGold mx-auto rounded-full mt-2"></div>
    <p class="text-gray-600 text-xs sm:text-sm pt-2">
      Visítanos en nuestro local en Jicamarca o envíanos tus dudas, consultas o cotizaciones especiales.
    </p>
  </div>
</section>


<section class="py-8 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
      
      
      <div class="space-y-8">
        
        
        <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 space-y-6 shadow-sm">
          <h2 class="text-2xl font-bold text-gray-900 font-title">Datos del Negocio</h2>
          <div class="w-12 h-1 bg-willyGold rounded-full"></div>
          
          <div class="space-y-4 text-sm leading-relaxed text-gray-600">
            <div class="flex items-start gap-3">
              <i class="fa-solid fa-map-location-dot text-willyRed text-lg mt-1 flex-shrink-0"></i>
              <p>
                <strong class="text-gray-800">Dirección:</strong><br>
                <?= COMPANY_ADDRESS ?><br>
                <span class="text-xs text-gray-400">Lurigancho, Lima - Perú</span>
              </p>
            </div>

            <div class="flex items-center gap-3">
              <i class="fa-solid fa-phone-volume text-willyRed text-lg flex-shrink-0"></i>
              <p><strong class="text-gray-800">Teléfono:</strong> <?= COMPANY_PHONE ?></p>
            </div>

            <div class="flex items-center gap-3">
              <i class="fa-solid fa-envelope-open-text text-willyRed text-lg flex-shrink-0"></i>
              <p><strong class="text-gray-800">Correo:</strong> <a href="mailto:<?= COMPANY_EMAIL ?>" class="hover:underline text-willyRed font-medium"><?= COMPANY_EMAIL ?></a></p>
            </div>

            <div class="flex items-start gap-3">
              <i class="fa-solid fa-business-time text-willyRed text-lg mt-1 flex-shrink-0"></i>
              <p>
                <strong class="text-gray-800">Horario de Atención:</strong><br>
                <?= COMPANY_HOURS ?>
              </p>
            </div>
          </div>
        </div>

        
        <div class="w-full h-[320px] rounded-3xl overflow-hidden border border-gray-100 shadow-sm relative">
          <iframe 
            src="<?= COMPANY_MAP_LINK ?>" 
            class="w-full h-full border-0" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>

      </div>

      
      <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 shadow-sm space-y-6">
        <div>
          <h2 class="text-2xl font-bold text-gray-900 font-title">Envíanos un mensaje</h2>
          <p class="text-xs text-gray-500 mt-1">Escríbenos y un asesor te responderá vía correo o teléfono.</p>
        </div>
        <div class="w-12 h-1 bg-willyGold rounded-full"></div>

        <form action="<?= BASE_URL ?>/contacto/enviar" method="POST" class="space-y-4">
          
          <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

          
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre Completo <span class="text-willyRed">*</span></label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($_GET['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required placeholder="Ingresa tu nombre" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
          </div>

          
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Correo Electrónico <span class="text-willyRed">*</span></label>
            <input type="email" name="correo" value="<?= htmlspecialchars($_GET['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required placeholder="correo@ejemplo.com" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
          </div>

          
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Mensaje / Consulta <span class="text-willyRed">*</span></label>
            <textarea name="mensaje" rows="5" required placeholder="Escribe aquí tu consulta en detalle (ej. cotizaciones de bocaditos para 50 personas, tortas temáticas infantiles, etc.)..." class="w-full bg-white border border-gray-200 rounded-xl p-4 text-sm focus:outline-none focus:border-willyRed transition"><?= $_GET['mensaje'] ?? '' ?></textarea>
          </div>
          
          <!-- Código corregido: -->
          <!-- <textarea name="mensaje" rows="5" required placeholder="Escribe aquí tu consulta..." class="w-full bg-white border border-gray-200 rounded-xl p-4 text-sm focus:outline-none focus:border-willyRed transition"><?= htmlspecialchars($_GET['mensaje'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea> -->

          
          <button type="submit" class="w-full bg-willyRed hover:bg-red-700 text-white font-extrabold py-3.5 rounded-xl shadow transition duration-300 transform hover:-translate-y-0.5">
            <i class="fa-solid fa-paper-plane mr-1.5"></i> Enviar Mensaje
          </button>
        </form>
      </div>

    </div>

  </div>
</section>
