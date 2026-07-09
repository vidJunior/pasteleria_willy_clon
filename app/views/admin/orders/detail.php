<div class="flex justify-between items-center mb-6">
  <h2 class="text-xl font-bold text-gray-800 font-title">Detalle del Pedido #<?= htmlspecialchars($order['codigo_pedido']) ?></h2>
  <a href="<?= BASE_URL ?>/admin/pedidos" class="text-xs font-bold text-gray-500 hover:text-gray-700 transition">
    <i class="fa-solid fa-arrow-left mr-1"></i> Volver al listado
  </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
  
  
  <div class="space-y-6 lg:col-span-1">
    
    
    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm space-y-4">
      <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-2">Información del Cliente</h3>
      <div class="text-sm space-y-2.5">
        <p><strong class="text-willyBrown">Nombres:</strong> <?= htmlspecialchars($order['nombre_cliente']) ?></p>
        <p><strong class="text-willyBrown">Apellidos:</strong> <?= htmlspecialchars($order['apellidos_cliente']) ?></p>
        <p><strong class="text-willyBrown">Teléfono:</strong> <a href="tel:<?= $order['telefono'] ?>" class="text-willyRed hover:underline font-semibold"><?= htmlspecialchars($order['telefono']) ?></a></p>
        <p><strong class="text-willyBrown">Correo:</strong> <a href="mailto:<?= $order['correo'] ?>" class="text-willyRed hover:underline"><?= htmlspecialchars($order['correo']) ?></a></p>
      </div>
    </div>

    
    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm space-y-4">
      <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-2">Seguimiento y Logística</h3>
      <div class="text-sm space-y-2.5">
        <p><strong class="text-willyBrown">Fecha Solicitada:</strong> <span class="font-bold"><?= Utils::formatDate($order['fecha_entrega']) ?></span></p>
        <p><strong class="text-willyBrown">Registrado:</strong> <?= Utils::formatDate($order['creado_en']) ?> <?= date('H:i', strtotime($order['creado_en'])) ?></p>
        <p><strong class="text-willyBrown">Estado Actual:</strong> 
          <?php 
            $color = 'bg-gray-50 text-gray-600 border-gray-200';
            if ($order['estado'] === 'Pendiente') $color = 'bg-yellow-50 text-yellow-600 border-yellow-100';
            elseif ($order['estado'] === 'Confirmado') $color = 'bg-blue-50 text-blue-600 border-blue-100';
            elseif ($order['estado'] === 'En Produccion') $color = 'bg-amber-50 text-amber-600 border-amber-100';
            elseif ($order['estado'] === 'Listo') $color = 'bg-emerald-50 text-emerald-500 border-emerald-100';
            elseif ($order['estado'] === 'Entregado') $color = 'bg-emerald-600 text-white border-transparent';
            elseif ($order['estado'] === 'Cancelado') $color = 'bg-rose-50 text-rose-600 border-rose-100';
          ?>
          <span class="inline-block px-3 py-0.5 text-[10px] font-bold rounded-full border <?= $color ?>">
            <?= $order['estado'] ?>
          </span>
        </p>
      </div>

      
      <form action="<?= BASE_URL ?>/admin/pedidos/actualizar-estado" method="POST" class="pt-4 border-t border-gray-100 space-y-3">
        <input type="hidden" name="csrf_token" value="<?= Session::get('csrf_token') ?>">
        <input type="hidden" name="pedido_id" value="<?= $order['id'] ?>">
        
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Cambiar Estado:</label>
        <select name="estado" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold focus:outline-none focus:border-willyRed cursor-pointer shadow-sm">
          <?php foreach (['Pendiente', 'Confirmado', 'En Produccion', 'Listo', 'Entregado', 'Cancelado'] as $st): ?>
            <option value="<?= $st ?>" <?= $order['estado'] === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>

        <button type="submit" class="w-full bg-willyRed hover:bg-red-700 text-white font-extrabold py-2.5 rounded-xl text-xs transition">
          Actualizar Estado
        </button>
      </form>
    </div>

  </div>

  
  <div class="space-y-6 lg:col-span-2">
    
    
    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm space-y-4">
      <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-2">Productos en el Pedido</h3>
      
      <table class="w-full text-left text-sm border-collapse">
        <thead>
          <tr class="border-b border-gray-200 text-gray-400 font-semibold bg-gray-50/50">
            <th class="py-2.5 px-4">Producto</th>
            <th class="py-2.5 px-4 text-center">Cantidad</th>
            <th class="py-2.5 px-4 text-right">Precio Unit.</th>
            <th class="py-2.5 px-4 text-right">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
              <td class="py-3 px-4 font-semibold text-gray-800 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden border border-gray-100">
                  <?php if ($item['producto_imagen'] && file_exists(PATH_UPLOADS . '/' . $item['producto_imagen'])): ?>
                    <img src="<?= BASE_URL ?>/public/uploads/<?= htmlspecialchars($item['producto_imagen']) ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <i class="fa-solid fa-cake-candles text-gray-300"></i>
                  <?php endif; ?>
                </div>
                <?= htmlspecialchars($item['producto_nombre']) ?>
              </td>
              <td class="py-3 px-4 text-center text-gray-600 font-semibold"><?= $item['cantidad'] ?></td>
              <td class="py-3 px-4 text-right text-gray-500"><?= Utils::formatMoney($item['precio_unitario']) ?></td>
              <td class="py-3 px-4 text-right font-bold text-gray-900"><?= Utils::formatMoney($item['precio_unitario'] * $item['cantidad']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="flex justify-between items-center pt-4 border-t border-gray-100">
        <span class="font-bold text-gray-800">Total Pedido</span>
        <span class="text-xl font-black text-gray-950"><?= Utils::formatMoney($order['total']) ?></span>
      </div>
    </div>

    
    <?php if (!empty($order['observaciones'])): ?>
      <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm space-y-2">
        <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-2">Instrucciones del Pedido</h3>
        <p class="text-sm text-gray-600 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100 italic">
          "<?= nl2br(htmlspecialchars($order['observaciones'])) ?>"
        </p>
      </div>
    <?php endif; ?>

  </div>

</div>
