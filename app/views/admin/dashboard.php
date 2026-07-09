
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  
  
  <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
    <div class="space-y-1">
      <span class="text-xs font-semibold text-gray-400 uppercase">Ingresos Estimados</span>
      <h3 class="text-2xl font-black text-gray-900"><?= Utils::formatMoney($stats['ingresos']) ?></h3>
      <span class="text-[10px] text-emerald-500 font-medium"><i class="fa-solid fa-chart-line mr-1"></i> Ventas acumuladas</span>
    </div>
    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-xl">
      <i class="fa-solid fa-money-bill-trend-up"></i>
    </div>
  </div>

  
  <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
    <div class="space-y-1">
      <span class="text-xs font-semibold text-gray-400 uppercase">Pedidos Pendientes</span>
      <h3 class="text-2xl font-black text-gray-900"><?= $stats['pendientes'] ?></h3>
      <span class="text-[10px] text-amber-500 font-medium"><i class="fa-solid fa-clock mr-1"></i> Por revisar/atender</span>
    </div>
    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl">
      <i class="fa-solid fa-clipboard-list"></i>
    </div>
  </div>

  
  <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
    <div class="space-y-1">
      <span class="text-xs font-semibold text-gray-400 uppercase">Mensajes Nuevos</span>
      <h3 class="text-2xl font-black text-gray-900"><?= $stats['mensajes_nuevos'] ?></h3>
      <span class="text-[10px] text-indigo-500 font-medium"><i class="fa-solid fa-envelope-open mr-1"></i> En bandeja de entrada</span>
    </div>
    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-xl">
      <i class="fa-solid fa-envelope"></i>
    </div>
  </div>

  
  <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
    <div class="space-y-1">
      <span class="text-xs font-semibold text-gray-400 uppercase">Total Productos</span>
      <h3 class="text-2xl font-black text-gray-900"><?= $stats['total_productos'] ?></h3>
      <span class="text-[10px] text-blue-500 font-medium"><i class="fa-solid fa-boxes-stacked mr-1"></i> Registrados en catálogo</span>
    </div>
    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center text-xl">
      <i class="fa-solid fa-cookie-bite"></i>
    </div>
  </div>

</div>


<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
  
  
  <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm lg:col-span-2 flex flex-col justify-between">
    <div class="border-b border-gray-100 pb-3 mb-4 flex justify-between items-center">
      <h3 class="font-bold text-gray-800 font-title"><i class="fa-solid fa-chart-line mr-2 text-willyRed"></i>Tendencia de Ventas (<?= date('Y') ?>)</h3>
      <span class="text-xs text-gray-400">Total en Soles</span>
    </div>
    <div class="relative h-64 w-full">
      <canvas id="ventasChart" data-labels='<?= $salesLabels ?>' data-values='<?= $salesValues ?>'></canvas>
    </div>
  </div>

  
  <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between">
    <div class="border-b border-gray-100 pb-3 mb-4">
      <h3 class="font-bold text-gray-800 font-title"><i class="fa-solid fa-chart-pie mr-2 text-willyGold"></i>Pedidos por Estado</h3>
    </div>
    <div class="relative h-64 w-full flex items-center justify-center">
      <canvas id="estadosChart" data-labels='<?= $statusLabels ?>' data-values='<?= $statusValues ?>'></canvas>
    </div>
  </div>

</div>


<div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
  <div class="border-b border-gray-100 pb-3 mb-4 flex justify-between items-center">
    <h3 class="font-bold text-gray-800 font-title"><i class="fa-solid fa-fire mr-2 text-orange-500"></i>Productos Estrella (Más Vistos)</h3>
    <a href="<?= BASE_URL ?>/admin/productos" class="text-xs text-willyRed font-bold hover:underline">Gestionar Productos</a>
  </div>
  
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
      <thead>
        <tr class="border-b border-gray-100 text-gray-400 font-semibold">
          <th class="py-3">Producto</th>
          <th class="py-3">Categoría</th>
          <th class="py-3 text-right">Precio</th>
          <th class="py-3 text-center">Visitas</th>
          <th class="py-3 text-center">Disponibilidad</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($popularProducts as $prod): ?>
          <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
            <td class="py-3 font-semibold text-gray-800 flex items-center gap-2">
              <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 overflow-hidden flex-shrink-0">
                <?php if ($prod['imagen'] && file_exists(PATH_UPLOADS . '/' . $prod['imagen'])): ?>
                  <img src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($prod['imagen']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <i class="fa-solid fa-cake-candles text-base text-gray-300"></i>
                <?php endif; ?>
              </div>
              <?= htmlspecialchars($prod['nombre']) ?>
            </td>
            <td class="py-3 text-gray-500"><?= htmlspecialchars($prod['categoria_nombre']) ?></td>
            <td class="py-3 text-right font-bold text-gray-900"><?= Utils::formatMoney($prod['precio']) ?></td>
            <td class="py-3 text-center text-willyRed font-bold"><i class="fa-solid fa-eye mr-1 text-[10px]"></i> <?= $prod['visitas'] ?></td>
            <td class="py-3 text-center">
              <?php if ($prod['disponible'] == 1): ?>
                <span class="inline-block bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-emerald-100">Activo</span>
              <?php else: ?>
                <span class="inline-block bg-rose-50 text-rose-600 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-rose-100">Desactivado</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
