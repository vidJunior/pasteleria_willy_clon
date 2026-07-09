<div class="flex justify-between items-center mb-6">
  <h2 class="text-xl font-bold text-gray-800 font-title">Listado de Productos</h2>
  <a href="<?= BASE_URL ?>/admin/productos/crear" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-sm flex items-center gap-1.5 transition">
    <i class="fa-solid fa-plus text-sm"></i> Agregar Producto
  </a>
</div>


<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
      <thead>
        <tr class="border-b border-gray-200 text-gray-400 font-semibold bg-gray-50/50">
          <th class="py-3.5 px-6">Imagen</th>
          <th class="py-3.5 px-6">Nombre de Producto</th>
          <th class="py-3.5 px-6">Categoría</th>
          <th class="py-3.5 px-6 text-right">Precio</th>
          <th class="py-3.5 px-6 text-center">Visitas</th>
          <th class="py-3.5 px-6 text-center">Estado</th>
          <th class="py-3.5 px-6 text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
          <tr>
            <td colspan="7" class="py-8 text-center text-gray-400 font-medium">No hay productos registrados en el catálogo.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($products as $prod): ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
              
              
              <td class="py-3.5 px-6">
                <div class="w-12 h-12 bg-willyCream rounded-xl border border-gray-100 flex items-center justify-center text-willyRed overflow-hidden shadow-sm">
                  <?php if ($prod['imagen'] && file_exists(PATH_UPLOADS . '/' . $prod['imagen'])): ?>
                    <img src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($prod['imagen']) ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <i class="fa-solid fa-cake-candles text-lg text-gray-300"></i>
                  <?php endif; ?>
                </div>
              </td>

              
              <td class="py-3.5 px-6 font-bold text-gray-800">
                <?= htmlspecialchars($prod['nombre']) ?>
              </td>

              
              <td class="py-3.5 px-6 text-gray-500">
                <?= htmlspecialchars($prod['categoria_nombre']) ?>
              </td>

              
              <td class="py-3.5 px-6 text-right font-extrabold text-gray-900">
                <?= Utils::formatMoney($prod['precio']) ?>
              </td>

              
              <td class="py-3.5 px-6 text-center font-bold text-willyRed">
                <i class="fa-solid fa-eye mr-1 text-[10px]"></i> <?= $prod['visitas'] ?>
              </td>

              
              <td class="py-3.5 px-6 text-center">
                <?php if ($prod['disponible'] == 1): ?>
                  <span class="inline-block bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-emerald-100">Disponible</span>
                <?php else: ?>
                  <span class="inline-block bg-rose-50 text-rose-600 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-rose-100">Desactivado</span>
                <?php endif; ?>
              </td>

              
              <td class="py-3.5 px-6 text-center">
                <div class="flex items-center justify-center gap-2">
                  <a href="<?= BASE_URL ?>/admin/productos/editar/<?= $prod['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition" title="Editar">
                    <i class="fa-solid fa-pen text-xs"></i>
                  </a>
                  
                  <form action="<?= BASE_URL ?>/admin/productos/eliminar/<?= $prod['id'] ?>" method="POST" class="delete-form inline-block">
                    <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition" title="Eliminar/Desactivar">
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
