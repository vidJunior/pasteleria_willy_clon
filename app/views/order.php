
<section class="bg-willyCream py-6 border-b border-gray-100">
  <div class="max-w-4xl mx-auto px-4 text-center space-y-2">
    <span class="text-xs font-bold uppercase tracking-widest text-willyRed">Reserva con anticipación</span>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-950 font-title">Formulario de Pedido</h1>
    <div class="w-16 h-1 bg-willyGold mx-auto rounded-full mt-2"></div>
    <p class="text-gray-600 text-xs sm:text-sm pt-2">
      Completa tus datos para pre-registrar tu pedido. Luego, confirma tu orden por WhatsApp para agendar el pago.
    </p>
  </div>
</section>


<section class="py-6 bg-white">
  <div class="max-w-3xl mx-auto px-4">
    
    <div class="bg-gray-50 border border-gray-100 p-6 rounded-3xl shadow-sm">
      
      <form action="<?= BASE_URL ?>/pedidos/procesar" method="POST" class="space-y-6">
        
        
        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nombres <span class="text-willyRed">*</span></label>
            <input type="text" name="nombre" required placeholder="Tu nombre" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
          </div>
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Apellidos <span class="text-willyRed">*</span></label>
            <input type="text" name="apellidos" required placeholder="Tus apellidos" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
          </div>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Teléfono / WhatsApp <span class="text-willyRed">*</span></label>
            <input type="tel" name="telefono" required placeholder="Ej. 999888777" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
          </div>
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Correo Electrónico <span class="text-willyRed">*</span></label>
            <input type="email" name="correo" required placeholder="correo@ejemplo.com" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
          </div>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          
          
          <div class="sm:col-span-2 space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Producto de la Casa <span class="text-willyRed">*</span></label>
            <select name="producto_id" id="order-product-select" required class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition cursor-pointer">
              <option value="" data-price="0">-- Seleccione un Producto --</option>
              <?php foreach ($products as $prod): ?>
                <option value="<?= $prod['id'] ?>" data-price="<?= $prod['precio'] ?>" <?= $selectedProductId == $prod['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($prod['nombre']) ?> (<?= Utils::formatMoney($prod['precio']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          
          <div class="space-y-1.5">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Cantidad <span class="text-willyRed">*</span></label>
            <input type="number" name="cantidad" id="order-qty-input" required min="1" max="100" value="1" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
          </div>

        </div>

        
        <div class="space-y-1.5">
          <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Fecha de Entrega Solicitada <span class="text-willyRed">*</span></label>
          <input type="date" name="fecha_entrega" required min="<?= date('Y-m-d') ?>" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-willyRed transition">
          <span class="text-[10px] text-gray-400 block"><i class="fa-solid fa-circle-info mr-1 text-willyGold"></i> Pedidos con mínimo 24 a 48 horas de anticipación según tamaño.</span>
        </div>

        
        <div class="space-y-1.5">
          <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider font-semibold">Observaciones / Dedicatoria / Detalles Especiales</label>
          <textarea name="observaciones" rows="3" placeholder="Escribe aquí dedicatorias para la torta, sabores especiales de bizcocho o detalles de entrega..." class="w-full bg-white border border-gray-200 rounded-xl p-4 text-sm focus:outline-none focus:border-willyRed transition"></textarea>
        </div>

        
        <div class="bg-willyCream/60 border border-willyGold/30 rounded-2xl p-5 flex justify-between items-center">
          <div>
            <h4 class="font-bold text-gray-900 text-sm">Resumen de Cotización</h4>
            <p class="text-xs text-gray-500">Estimado total de su reserva en línea</p>
          </div>
          <div class="text-right">
            <span id="order-summary-total" class="text-2xl font-black text-gray-950">S/ 0.00</span>
          </div>
        </div>

        
        <button type="submit" class="w-full bg-willyRed hover:bg-red-700 text-white font-extrabold py-4 rounded-xl shadow transition duration-300 transform hover:-translate-y-0.5">
          <i class="fa-solid fa-file-invoice-dollar mr-2"></i> Confirmar Pre-Pedido
        </button>

      </form>

    </div>

  </div>
</section>


<script>
  document.addEventListener('DOMContentLoaded', () => {
      const productSelect = document.getElementById('order-product-select');
      const qtyInput = document.getElementById('order-qty-input');
      const totalSummary = document.getElementById('order-summary-total');

      function calculateTotal() {
          const selectedOption = productSelect.options[productSelect.selectedIndex];
          const price = parseFloat(selectedOption.getAttribute('data-price') || 0);
          const qty = parseInt(qtyInput.value || 1);
          const total = price * qty;
          
          totalSummary.textContent = 'S/ ' + total.toFixed(2);
      }

      if (productSelect && qtyInput && totalSummary) {
          productSelect.addEventListener('change', calculateTotal);
          qtyInput.addEventListener('input', calculateTotal);
          calculateTotal(); // Ejecución inicial
      }
  });
</script>
