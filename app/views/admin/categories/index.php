<div class="flex justify-between items-center mb-6">
  <h2 class="text-xl font-bold text-gray-800 font-title">Listado de Categorías</h2>
  <a href="<?= BASE_URL ?>/admin/categorias/crear" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-sm flex items-center gap-1.5 transition">
    <i class="fa-solid fa-plus text-sm"></i> Nueva Categoría
  </a>
</div>


<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
      <thead>
        <tr class="border-b border-gray-200 text-gray-400 font-semibold bg-gray-50/50">
          <th class="py-3.5 px-6">Miniatura</th>
          <th class="py-3.5 px-6">Nombre de Categoría</th>
          <th class="py-3.5 px-6">URL Limpia (Slug)</th>
          <th class="py-3.5 px-6">Descripción</th>
          <th class="py-3.5 px-6 text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($categories)): ?>
          <tr>
            <td colspan="5" class="py-8 text-center text-gray-400 font-medium">No hay categorías registradas en el sistema.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($categories as $cat): ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
              
              
              <td class="py-3.5 px-6">
                <div class="w-12 h-12 bg-willyCream rounded-xl border border-gray-100 flex items-center justify-center text-willyRed overflow-hidden shadow-sm">
                  <?php if ($cat['imagen'] && file_exists(PATH_UPLOADS . '/' . $cat['imagen'])): ?>
                    <img src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($cat['imagen']) ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <i class="fa-solid fa-tags text-lg"></i>
                  <?php endif; ?>
                </div>
              </td>

              
              <td class="py-3.5 px-6 font-bold text-gray-800"><?= htmlspecialchars($cat['nombre']) ?></td>

              
              <td class="py-3.5 px-6 text-xs text-gray-400 font-mono">/catalogo?categoria_id=<?= $cat['id'] ?></td>

              
              <td class="py-3.5 px-6 text-gray-500 max-w-xs truncate"><?= htmlspecialchars($cat['descripcion'] ?? 'Sin descripción.') ?></td>

              
              <td class="py-3.5 px-6 text-center">
                <div class="flex items-center justify-center gap-2">
                  <a href="<?= BASE_URL ?>/admin/categorias/editar/<?= $cat['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition" title="Editar">
                    <i class="fa-solid fa-pen text-xs"></i>
                  </a>
                  
                  <form action="<?= BASE_URL ?>/admin/categorias/eliminar/<?= $cat['id'] ?>" method="POST" class="delete-form inline-block">
                    <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition" title="Eliminar">
                      <i class="fa-solid fa-trash text-xs"></i>
                    </button>
                  </form>
                </div>
              </td>

            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
