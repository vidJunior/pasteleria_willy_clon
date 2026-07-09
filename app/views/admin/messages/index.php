<div class="mb-6">
  <h2 class="text-xl font-bold text-gray-800 font-title">Bandeja de Mensajes de Clientes</h2>
</div>


<div class="space-y-6">
  <?php if (empty($messages)): ?>
    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm text-center text-gray-400 font-medium">
      No se han recibido mensajes en la bandeja de entrada.
    </div>
  <?php else: ?>
    <?php foreach ($messages as $msg): ?>
      <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4 transition <?= $msg['leido'] == 0 ? 'border-l-4 border-l-willyRed bg-red-50/5' : '' ?>">
        
        
        <div class="space-y-3 flex-grow">
          <div class="flex flex-wrap items-center gap-3">
            <h3 class="font-bold text-gray-800 text-sm sm:text-base"><?= htmlspecialchars($msg['nombre']) ?></h3>
            <span class="text-xs text-gray-400 font-medium"><i class="fa-solid fa-envelope mr-1"></i> <?= htmlspecialchars($msg['correo']) ?></span>
            <span class="text-[10px] text-gray-400 font-medium"><i class="fa-solid fa-clock mr-1"></i> <?= Utils::formatDate($msg['creado_en']) ?> <?= date('H:i', strtotime($msg['creado_en'])) ?></span>
          </div>
          
          <p class="text-gray-600 text-xs sm:text-sm bg-gray-50/80 p-3.5 rounded-xl border border-gray-100 leading-relaxed font-medium">
            <?= nl2br(htmlspecialchars($msg['mensaje'])) ?>
          </p>
        </div>

        
        <div class="flex-shrink-0">
          <?php if ($msg['leido'] == 0): ?>
            <form action="<?= BASE_URL ?>/admin/mensajes/leer/<?= $msg['id'] ?>" method="POST">
              <input type="hidden" name="csrf_token" value="<?= Session::get('csrf_token') ?>">
              <button type="submit" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-600 font-bold px-4 py-2 rounded-xl text-xs border border-emerald-100 flex items-center gap-1.5 transition">
                <i class="fa-solid fa-check"></i> Marcar como Leído
              </button>
            </form>
          <?php else: ?>
            <span class="bg-gray-100 text-gray-500 text-[10px] font-bold px-3 py-1 rounded-full border border-gray-200 flex items-center gap-1">
              <i class="fa-solid fa-circle-check text-emerald-500"></i> Leído
            </span>
          <?php endif; ?>
        </div>

      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
