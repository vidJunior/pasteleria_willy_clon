<!DOCTYPE html>
<html lang="es" class="h-full bg-gray-900">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?></title>
  
  
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            willyGold: '#FFD600',
            willyRed: '#D62828',
            willyCream: '#FFF8E7',
            willyBrown: '#8D6E63',
          }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="h-full flex items-center justify-center relative overflow-hidden bg-[radial-gradient(circle_at_center,rgba(214,40,40,0.15),transparent_60%)]">

  
  <div class="absolute -top-16 -left-16 w-64 h-64 bg-willyGold/10 rounded-full filter blur-2xl"></div>
  <div class="absolute -bottom-16 -right-16 w-80 h-80 bg-willyRed/10 rounded-full filter blur-2xl"></div>

  <div class="max-w-md w-full px-6 z-10">
    
    
    <?php if ($error = Session::getFlash('error')): ?>
      <div class="bg-rose-500 text-white text-xs p-4 rounded-xl shadow-lg flex items-center gap-2 mb-6 border-l-4 border-rose-700 animate-slide-in">
        <i class="fa-solid fa-triangle-exclamation text-base"></i>
        <span><?= htmlspecialchars($error) ?></span>
      </div>
    <?php endif; ?>
    <?php if ($success = Session::getFlash('success')): ?>
      <div class="bg-emerald-500 text-white text-xs p-4 rounded-xl shadow-lg flex items-center gap-2 mb-6 border-l-4 border-emerald-700 animate-slide-in">
        <i class="fa-solid fa-circle-check text-base"></i>
        <span><?= htmlspecialchars($success) ?></span>
      </div>
    <?php endif; ?>

    
    <div class="bg-gray-950/70 border border-gray-800 rounded-3xl p-8 shadow-2xl glassmorphism-dark space-y-8">
      
      
      <div class="text-center space-y-2">
        <div class="w-16 h-16 bg-willyGold rounded-full flex items-center justify-center text-willyRed text-3xl mx-auto shadow-md">
          <i class="fa-solid fa-lock"></i>
        </div>
        <h2 class="text-2xl font-bold text-white font-title">Panel Administrativo</h2>
        <p class="text-xs text-gray-500">Pastelería Fina Willy S.A.C.</p>
      </div>

      
      <form action="<?= BASE_URL ?>/login" method="POST" class="space-y-6">
        
        
        <div class="space-y-1.5">
          <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Correo Electrónico</label>
          <div class="relative">
            <input type="email" name="correo" required placeholder="ejemplo@correo.com" class="w-full bg-gray-900 border border-gray-800 text-gray-200 rounded-xl px-4 py-3 pl-11 text-sm focus:outline-none focus:border-willyGold transition">
            <i class="fa-solid fa-envelope absolute left-4 top-3.5 text-gray-600 text-sm"></i>
          </div>
        </div>

        
        <div class="space-y-1.5">
          <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Contraseña</label>
          <div class="relative">
            <input type="password" name="contrasena" required placeholder="••••••••••••" class="w-full bg-gray-900 border border-gray-800 text-gray-200 rounded-xl px-4 py-3 pl-11 text-sm focus:outline-none focus:border-willyGold transition">
            <i class="fa-solid fa-key absolute left-4 top-3.5 text-gray-600 text-sm"></i>
          </div>
        </div>

        
        <button type="submit" class="w-full bg-willyGold hover:bg-yellow-500 text-gray-950 font-extrabold py-3.5 rounded-xl shadow-lg transition duration-300">
          Iniciar Sesión
        </button>

      </form>

      
      <div class="text-center pt-2">
        <a href="<?= BASE_URL ?>/" class="text-xs text-gray-500 hover:text-willyGold transition">
          <i class="fa-solid fa-arrow-left-long mr-1"></i> Volver a la página web
        </a>
      </div>

    </div>

  </div>

</body>
</html>
