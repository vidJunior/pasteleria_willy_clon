<div class="max-w-3xl mx-auto">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-gray-800 font-title">Registrar Nuevo Producto</h2>
    <a href="<?= BASE_URL ?>/admin/productos" class="text-xs font-bold text-gray-500 hover:text-gray-700 transition">
      <i class="fa-solid fa-arrow-left mr-1"></i> Volver
    </a>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
    <form action="<?= BASE_URL ?>/admin/productos/crear" method="POST" enctype="multipart/form-data" class="space-y-6">
      
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="space-y-1.5">
          <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre del Producto <span class="text-willyRed">*</span></label>
          <input type="text" name="nombre" required placeholder="Ej. Torta de Vainilla, Pie..." class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
        </div>

        <div class="space-y-1.5">
          <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Categoría <span class="text-willyRed">*</span></label>
          <select name="categoria_id" required class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition cursor-pointer">
            <option value="">-- Seleccione una Categoría --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="space-y-1.5">
          <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Precio de Venta (S/) <span class="text-willyRed">*</span></label>
          <input type="number" name="precio" step="0.10" min="0.10" required placeholder="Ej. 75.00" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
        </div>

        <div class="flex items-center pt-8">
          <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" name="disponible" value="1" checked class="sr-only peer">
            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
            <span class="ms-3 text-sm font-semibold text-gray-700 select-none">Habilitar en Catálogo Público</span>
          </label>
        </div>
      </div>

      
      <div class="space-y-1.5">
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Descripción del Producto</label>
        <textarea name="descripcion" rows="4" placeholder="Ingresa detalles sobre el sabor, decoración, porciones sugeridas..." class="w-full bg-white border border-gray-200 rounded-xl p-4 text-sm focus:outline-none focus:border-willyRed transition"></textarea>
      </div>

      
      <div class="space-y-1.5">
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Ingredientes / Alérgenos</label>
        <input type="text" name="ingredientes" placeholder="Ej. Harina de trigo, nueces, leche condensada, canela, etc..." class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
      </div>

      
      <div class="space-y-1.5">
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Imagen del Producto <span class="text-willyRed">*</span></label>
        <input type="file" name="imagen" accept="image/*" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-willyCream file:text-willyRed hover:file:bg-yellow-100 cursor-pointer">
        <span class="text-[10px] text-gray-400 block"><i class="fa-solid fa-circle-info mr-1 text-willyGold"></i> La imagen será convertida a formato WebP optimizado y redimensionada automáticamente.</span>
      </div>

      
      <div class="flex gap-4 pt-4 border-t border-gray-100">
        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold px-6 py-3 rounded-xl text-xs shadow transition">
          <i class="fa-solid fa-circle-check mr-1.5 text-sm"></i> Guardar Producto
        </button>
        <a href="<?= BASE_URL ?>/admin/productos" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-6 py-3 rounded-xl text-xs transition text-center">
          Cancelar
        </a>
      </div>

    </form>
  </div>
</div>
