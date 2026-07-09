
<section class="py-16 bg-white flex items-center justify-center min-h-[70vh]">
  <div class="max-w-xl w-full px-4 text-center space-y-8">
    
    
    <div class="inline-flex items-center justify-center w-24 h-24 bg-emerald-100 text-emerald-600 rounded-full animate-bounce shadow-sm">
      <i class="fa-solid fa-circle-check text-5xl"></i>
    </div>

    
    <div class="space-y-2">
      <h1 class="text-3xl font-extrabold text-gray-900 font-title">¡Pedido Registrado Exitosamente!</h1>
      <p class="text-gray-500 text-sm">Tu pre-pedido ha sido guardado en nuestro sistema.</p>
    </div>

    
    <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 text-left space-y-4 shadow-sm print-area">
      <div class="flex justify-between items-center border-b border-gray-200 pb-3">
        <span class="text-xs text-gray-400 font-bold uppercase">Código de Pedido</span>
        <span class="font-extrabold text-willyRed text-sm"><?= htmlspecialchars($order['codigo_pedido']) ?></span>
      </div>

      <div class="space-y-2 text-sm">
        <p><strong class="text-willyBrown">Cliente:</strong> <?= htmlspecialchars($order['nombre_cliente'] . ' ' . $order['apellidos_cliente']) ?></p>
        <p><strong class="text-willyBrown">Contacto:</strong> Tel: <?= htmlspecialchars($order['telefono']) ?> | <?= htmlspecialchars($order['correo']) ?></p>
        <p><strong class="text-willyBrown">Fecha de Entrega:</strong> <?= Utils::formatDate($order['fecha_entrega']) ?></p>
        
        
        <div class="border-t border-gray-200 pt-3 mt-3">
          <table class="w-full text-left">
            <thead>
              <tr class="text-xs uppercase text-gray-400 font-bold">
                <th>Producto</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr class="text-sm">
                  <td class="py-2 font-medium text-gray-800"><?= htmlspecialchars($item['producto_nombre']) ?></td>
                  <td class="py-2 text-center text-gray-600"><?= $item['cantidad'] ?></td>
                  <td class="py-2 text-right font-bold text-gray-950"><?= Utils::formatMoney($item['precio_unitario'] * $item['cantidad']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        
        <?php if (!empty($order['observaciones'])): ?>
          <p class="text-xs text-gray-500 bg-white p-3 rounded-lg border border-gray-100 mt-2">
            <strong>Notas:</strong> <?= htmlspecialchars($order['observaciones']) ?>
          </p>
        <?php endif; ?>
      </div>

      <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
        <span class="font-bold text-gray-900 text-sm">Total Estimado</span>
        <span class="text-xl font-black text-gray-950"><?= Utils::formatMoney($order['total']) ?></span>
      </div>
    </div>

    
    <div class="space-y-4 pt-4 no-print">
      <div class="p-4 bg-willyCream rounded-2xl border border-willyGold/30 text-xs text-willyBrown leading-relaxed font-medium">
        <i class="fa-solid fa-triangle-exclamation mr-1 text-willyRed"></i> 
        <strong>IMPORTANTE:</strong> Para concretar la preparación y coordinar la entrega y el pago (Yape, Plin o Transferencia), debes presionar el botón de abajo para enviar este resumen a nuestro WhatsApp.
      </div>
      
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="<?= $whatsappLink ?>" target="_blank" class="bg-[#25D366] hover:bg-[#1ebd59] text-white font-extrabold px-8 py-4 rounded-xl shadow-lg transition duration-300 flex items-center justify-center gap-2">
          <i class="fa-brands fa-whatsapp text-2xl"></i> Enviar a WhatsApp
        </a>
        <button onclick="window.print()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-extrabold px-6 py-4 rounded-xl transition flex items-center justify-center gap-2">
          <i class="fa-solid fa-print"></i> Imprimir Ticket
        </button>
      </div>

      <a href="<?= BASE_URL ?>/catalogo" class="block text-sm font-semibold text-willyRed hover:underline pt-2">
        Volver al Catálogo
      </a>
    </div>

  </div>
</section>
