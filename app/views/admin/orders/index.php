<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
  <h2 class="text-xl font-bold text-gray-800 font-title">Gestión de Pedidos</h2>
  
  
  <form method="GET" action="<?= BASE_URL ?>/admin/pedidos" class="flex items-center gap-2">
    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider hidden sm:inline">Filtrar:</label>
    <select name="estado" onchange="this.form.submit()" class="bg-white border border-gray-200 rounded-xl px-4 py-2 text-xs font-bold focus:outline-none focus:border-willyRed cursor-pointer shadow-sm">
      <option value="">Todos los Estados</option>
      <?php foreach (['Pendiente', 'Confirmado', 'En Produccion', 'Listo', 'Entregado', 'Cancelado'] as $est): ?>
        <option value="<?= $est ?>" <?= $selectedEstado === $est ? 'selected' : '' ?>><?= $est ?></option>
      <?php endforeach; ?>
    </select>
  </form>
</div>


<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
      <thead>
        <tr class="border-b border-gray-200 text-gray-400 font-semibold bg-gray-50/50">
          <th class="py-3.5 px-6">Código</th>
          <th class="py-3.5 px-6">Cliente</th>
          <th class="py-3.5 px-6">Contacto</th>
          <th class="py-3.5 px-6">Fecha Entrega</th>
          <th class="py-3.5 px-6 text-right">Total</th>
          <th class="py-3.5 px-6 text-center">Estado</th>
          <th class="py-3.5 px-6 text-center">Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr>
            <td colspan="7" class="py-8 text-center text-gray-400 font-medium">No se encontraron pedidos con el criterio seleccionado.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($orders as $ord): ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
              
              
              <td class="py-3.5 px-6 font-bold text-willyRed font-mono text-xs"><?= htmlspecialchars($ord['codigo_pedido']) ?></td>

              
              <td class="py-3.5 px-6 font-bold text-gray-800"><?= htmlspecialchars($ord['nombre_cliente'] . ' ' . $ord['apellidos_cliente']) ?></td>

              
              <td class="py-3.5 px-6 text-xs text-gray-500">
                <p><i class="fa-solid fa-phone mr-1 text-[10px]"></i> <?= htmlspecialchars($ord['telefono']) ?></p>
                <p class="text-gray-400"><?= htmlspecialchars($ord['correo']) ?></p>
              </td>

              
              <td class="py-3.5 px-6 text-xs text-gray-700 font-semibold"><?= Utils::formatDate($ord['fecha_entrega']) ?></td>

              
              <td class="py-3.5 px-6 text-right font-black text-gray-900"><?= Utils::formatMoney($ord['total']) ?></td>

              
              <td class="py-3.5 px-6 text-center">
                <?php 
                  $color = 'bg-gray-50 text-gray-600 border-gray-200';
                  if ($ord['estado'] === 'Pendiente') $color = 'bg-yellow-50 text-yellow-600 border-yellow-100';
                  elseif ($ord['estado'] === 'Confirmado') $color = 'bg-blue-50 text-blue-600 border-blue-100';
                  elseif ($ord['estado'] === 'En Produccion') $color = 'bg-amber-50 text-amber-600 border-amber-100';
                  elseif ($ord['estado'] === 'Listo') $color = 'bg-emerald-50 text-emerald-500 border-emerald-100';
                  elseif ($ord['estado'] === 'Entregado') $color = 'bg-emerald-600 text-white border-transparent';
                  elseif ($ord['estado'] === 'Cancelado') $color = 'bg-rose-50 text-rose-600 border-rose-100';
                ?>
                <span class="inline-block px-3 py-0.5 text-[10px] font-bold rounded-full border <?= $color ?>">
                  <?= $ord['estado'] ?>
                </span>
              </td>

              
              <td class="py-3.5 px-6 text-center">
                <a href="<?= BASE_URL ?>/admin/pedidos/detalle/<?= $ord['id'] ?>" class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-3 py-1.5 rounded-lg text-xs transition" title="Ver Detalles">
                  <i class="fa-solid fa-eye text-xs"></i> Detalle
                </a>
              </td>

            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
