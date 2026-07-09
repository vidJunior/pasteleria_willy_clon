
<section class="bg-willyCream py-6 border-b border-gray-100">
  <div class="max-w-4xl mx-auto px-4 text-center space-y-2">
    <span class="text-xs font-bold uppercase tracking-widest text-willyRed">Seguimiento de Pedido</span>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-950 font-title">Detalle del Pedido</h1>
    <div class="w-16 h-1 bg-willyGold mx-auto rounded-full mt-2"></div>
    <p class="text-gray-600 text-xs sm:text-sm pt-2">
      Información del pedido registrado en Pastelería Willy.
    </p>
  </div>
</section>


<section class="py-6 bg-white">
  <div class="max-w-3xl mx-auto px-4">

    <div class="bg-gray-50 border border-gray-100 p-6 rounded-3xl shadow-sm space-y-8">

      
      <div class="text-center bg-willyCream/60 border border-willyGold/30 rounded-2xl p-6">
        <span class="text-xs font-bold uppercase tracking-widest text-willyRed">Código de Pedido</span>
        <h2 class="text-3xl font-black text-gray-950 mt-1"><?= htmlspecialchars($order['codigo_pedido']) ?></h2>
        <span class="inline-block mt-2 px-4 py-1 bg-willyGold/20 text-willyBrown text-xs font-bold rounded-full uppercase">
          <?= htmlspecialchars($order['estado']) ?>
        </span>
      </div>

      
      <div class="space-y-4">
        <h3 class="text-lg font-bold text-gray-900 border-b border-gray-200 pb-2">
          <i class="fa-solid fa-user mr-2 text-willyRed"></i> Datos del Cliente
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
          <div>
            <span class="font-bold text-gray-700">Nombre:</span>
            <span class="text-gray-600"><?= htmlspecialchars($order['nombre_cliente'] . ' ' . $order['apellidos_cliente']) ?></span>
          </div>
          <div>
            <span class="font-bold text-gray-700">Correo:</span>
            <span class="text-gray-600"><?= htmlspecialchars($order['correo']) ?></span>
          </div>
          <div>
            <span class="font-bold text-gray-700">Teléfono:</span>
            <span class="text-gray-600"><?= htmlspecialchars($order['telefono']) ?></span>
          </div>
          <div>
            <span class="font-bold text-gray-700">Fecha de Entrega:</span>
            <span class="text-gray-600"><?= htmlspecialchars($order['fecha_entrega']) ?></span>
          </div>
        </div>
      </div>

      
      <div class="space-y-4">
        <h3 class="text-lg font-bold text-gray-900 border-b border-gray-200 pb-2">
          <i class="fa-solid fa-box-open mr-2 text-willyRed"></i> Productos
        </h3>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="bg-gray-100 text-gray-700 text-xs uppercase">
                <th class="p-3 text-left">Producto</th>
                <th class="p-3 text-center">Cantidad</th>
                <th class="p-3 text-right">P. Unitario</th>
                <th class="p-3 text-right">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr class="border-b border-gray-100">
                  <td class="p-3 font-medium text-gray-800"><?= htmlspecialchars($item['producto_nombre']) ?></td>
                  <td class="p-3 text-center"><?= (int)$item['cantidad'] ?></td>
                  <td class="p-3 text-right">S/ <?= number_format($item['precio_unitario'], 2) ?></td>
                  <td class="p-3 text-right font-bold">S/ <?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr class="bg-willyCream/60">
                <td colspan="3" class="p-3 text-right font-bold text-gray-900 uppercase text-xs">Total del Pedido:</td>
                <td class="p-3 text-right font-black text-lg text-willyRed">S/ <?= number_format($order['total'], 2) ?></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      
      <?php if (!empty($order['observaciones'])): ?>
        <div class="space-y-2">
          <h3 class="text-lg font-bold text-gray-900 border-b border-gray-200 pb-2">
            <i class="fa-solid fa-comment-dots mr-2 text-willyRed"></i> Observaciones
          </h3>
          <p class="text-sm text-gray-600 bg-white p-4 rounded-xl border border-gray-100">
            <?= htmlspecialchars($order['observaciones']) ?>
          </p>
        </div>
      <?php endif; ?>

    </div>

    
    <div class="text-center mt-8">
      <a href="<?= BASE_URL ?>/pedidos" class="inline-block bg-willyGold hover:bg-yellow-500 text-gray-900 font-bold px-6 py-3 rounded-full text-sm transition shadow-sm">
        <i class="fa-solid fa-arrow-left mr-2"></i> Volver a Pedidos
      </a>
    </div>

  </div>
</section>
