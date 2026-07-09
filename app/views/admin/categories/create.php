<div class="max-w-2xl mx-auto">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-gray-800 font-title">Registrar Nueva Categoría</h2>
    <a href="<?= BASE_URL ?>/admin/categorias" class="text-xs font-bold text-gray-500 hover:text-gray-700 transition">
      <i class="fa-solid fa-arrow-left mr-1"></i> Volver
    </a>
  </div>

  <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
    <form action="<?= BASE_URL ?>/admin/categorias/crear" method="POST" enctype="multipart/form-data" class="space-y-6">
      
      
      <div class="space-y-1.5">
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nombre de la Categoría <span class="text-willyRed">*</span></label>
        <input type="text" name="nombre" required placeholder="Ej. Bocaditos Dulces, Tortas de Chocolate..." class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
      </div>

      
      <div class="space-y-1.5">
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Descripción Breve</label>
        <textarea name="descripcion" rows="4" placeholder="Describe brevemente qué tipo de productos contendrá esta categoría..." class="w-full bg-white border border-gray-200 rounded-xl p-4 text-sm focus:outline-none focus:border-willyRed transition"></textarea>
      </div>

      
      <div class="space-y-1.5">
        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Imagen de Portada (Opcional)</label>
        <input type="file" name="imagen" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-willyCream file:text-willyRed hover:file:bg-yellow-100 cursor-pointer">
        <span class="text-[10px] text-gray-400 block"><i class="fa-solid fa-circle-info mr-1 text-willyGold"></i> Se redimensionará y convertirá automáticamente a formato optimizado WebP.</span>
      </div>

      
      <div class="flex gap-4 pt-4 border-t border-gray-100">
        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold px-6 py-3 rounded-xl text-xs shadow transition">
          <i class="fa-solid fa-circle-check mr-1.5 text-sm"></i> Guardar Categoría
        </button>
        <a href="<?= BASE_URL ?>/admin/categorias" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-6 py-3 rounded-xl text-xs transition text-center">
          Cancelar
        </a>
      </div>

    </form>
  </div>
</div>
