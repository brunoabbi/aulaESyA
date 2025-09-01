<?php require_once __DIR__.'/functions.php'; 
if (isset($_SESSION["user"])) { header("Location: dashboard.php"); exit; }
$err = isset($_GET['error']) ? $_GET['error'] : ''; 
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aula Virtual - Escuela de Suboficiales y Agentes</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    
    :root {
      --primary: #1a56db;
      --secondary: #0e2b5c;
      --accent: #ff3a00;
      --light: #f8fafc;
      --dark: #1e293b;
    }
    
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0b0f1a 100%);
      min-height: 100vh;
      color: #f1f5f9;
      display: flex;
      flex-direction: column;
    }
    
    .glass-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 16px;
    }
    
    .btn-primary {
      background: var(--primary);
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background: var(--secondary);
      transform: translateY(-2px);
    }
    
    .form-input {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: white;
      transition: all 0.3s ease;
    }
    
    .form-input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.2);
    }
    
    .alert-error {
      background: rgba(220, 53, 69, 0.2);
      color: #f8d7da;
      border: 1px solid rgba(220, 53, 69, 0.3);
    }
    
    .alert-info {
      background: rgba(13, 110, 253, 0.2);
      color: #cfe2ff;
      border: 1px solid rgba(13, 110, 253, 0.3);
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- NAVBAR -->
  <nav class="fixed top-0 left-0 w-full bg-gray-900 bg-opacity-80 backdrop-blur-md shadow-md z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">
        <!-- Logo -->
        <div class="flex items-center space-x-3">
          <span class="text-lg font-semibold text-white"></span>
        </div>
        <!-- Dropdown Menu -->
        <div class="relative">
          <button id="menuButton" class="flex items-center text-white hover:text-blue-400 focus:outline-none">
            <span class="mr-2">Menú</span>
            <i class="fas fa-chevron-down"></i>
          </button>
          <div id="menuDropdown" class="hidden absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-lg py-2 z-50">
            <a href="index.php" class="block px-4 py-2 text-sm text-gray-200 hover:bg-gray-700"><i class="fas fa-arrow-left mr-2"></i> Volver</a>
            <a href="historia.php" class="block px-4 py-2 text-sm text-gray-200 hover:bg-gray-700"><i class="fas fa-landmark mr-2"></i> Nuestra Historia</a>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
<main class="flex-1 flex items-center justify-center p-4 mt-20">
  <div class="w-full max-w-4xl">
    <div class="glass-card p-6 md:p-8 shadow-2xl">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 items-center">

        <!-- Brand Section -->
        <div class="max-w-lg mx-auto bg-gray-900 rounded-2xl shadow-lg p-6 md:p-8 text-center">
          <div class="flex justify-center mb-4">
            <img src="assets/logo.png" alt="Escudo Policía de Tucumán" 
                 class="w-24 md:w-32 lg:w-40">
          </div>
          <h1 class="text-2xl md:text-3xl font-bold mb-2 text-white">
            Escuela de Suboficiales y Agentes
          </h1>
          <h2 class="text-lg md:text-xl text-blue-300 mb-4 md:mb-6">
            "Agente Juan José Vides"
          </h2>
          <p class="text-gray-300 mb-4 md:mb-6 text-sm md:text-base">
            Sistema de Aula Virtual para formación policial
          </p>

          <!-- Features -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="flex flex-col items-center p-3 bg-gray-800 rounded-lg">
              <div class="text-2xl md:text-3xl text-blue-400 mb-1 md:mb-2">
                <i class="fas fa-book-open"></i>
              </div>
              <h5 class="font-semibold text-white text-sm md:text-base">
                Material
              </h5>
            </div>
            <div class="flex flex-col items-center p-3 bg-gray-800 rounded-lg">
              <div class="text-2xl md:text-3xl text-blue-400 mb-1 md:mb-2">
                <i class="fas fa-chalkboard-teacher"></i>
              </div>
              <h5 class="font-semibold text-white text-sm md:text-base">
                Módulos
              </h5>
            </div>
            <div class="flex flex-col items-center p-3 bg-gray-800 rounded-lg">
              <div class="text-2xl md:text-3xl text-blue-400 mb-1 md:mb-2">
                <i class="fas fa-file-download"></i>
              </div>
              <h5 class="font-semibold text-white text-sm md:text-base">
                Descargas
              </h5>
            </div>
          </div>
        </div>

        <!-- Login Section -->
        <div class="bg-gray-900 rounded-2xl shadow-lg p-6 md:p-8">
          <div class="text-center mb-4 md:mb-6">
            <h2 class="text-xl md:text-2xl font-bold">Aula Virtual</h2>
            <p class="text-gray-300 text-sm md:text-base">
              Ingresa a tu cuenta para continuar
            </p>
          </div>

          <?php if ($err): ?>
            <div class="alert-error p-2 md:p-3 rounded-lg mb-3 md:mb-4 text-sm">
              <i class="fas fa-exclamation-circle mr-1"></i> <?= htmlspecialchars($err) ?>
            </div>
          <?php endif; ?>

          <?php if ($msg): ?>
            <div class="alert-info p-2 md:p-3 rounded-lg mb-3 md:mb-4 text-sm">
              <i class="fas fa-info-circle mr-1"></i> <?= htmlspecialchars($msg) ?>
            </div>
          <?php endif; ?>

          <form method="post" action="login.php" class="space-y-3 md:space-y-4">
            <div>
              <label for="username" class="block text-gray-200 mb-1">Usuario</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-user text-gray-400"></i>
                </div>
                <input type="text" id="username" name="username" required
                       class="form-input pl-10 pr-4 py-2 md:py-3 rounded-lg w-full"
                       placeholder="Ingresa tu usuario">
              </div>
            </div>

            <div>
              <label for="password" class="block text-gray-200 mb-1">Contraseña</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input type="password" id="password" name="password" required
                       class="form-input pl-10 pr-4 py-2 md:py-3 rounded-lg w-full"
                       placeholder="Ingresa tu contraseña">
              </div>
            </div>

            <button type="submit" class="btn-primary w-full py-2 md:py-3 rounded-lg font-semibold text-sm md:text-base">
              <i class="fas fa-sign-in-alt mr-2"></i> Ingresar
            </button>

            <div class="text-center pt-2 md:pt-4">
              <p class="text-gray-300 text-xs md:text-sm">¿No tienes cuenta?
                <a href="register.php" class="text-blue-400 hover:underline">Regístrate aquí</a>
              </p>
            </div>
          </form>

          <div class="mt-4 md:mt-6 pt-3 md:pt-4 border-t border-gray-700">
            <p class="text-center text-gray-400 text-xs md:text-sm mb-2">Usuarios de demostración:</p>
            <div class="flex justify-center gap-2 flex-wrap text-xs md:text-sm">
              <span class="bg-gray-800 px-2 py-1 rounded">admin / Admin1234</span>
              <span class="bg-gray-800 px-2 py-1 rounded">profesor / Prof1234</span>
              <span class="bg-gray-800 px-2 py-1 rounded">alumno / Alumno1234</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>


  <!-- FOOTER -->
  <footer class="bg-gray-900 bg-opacity-80 backdrop-blur-md mt-10">
    <div class="max-w-7xl mx-auto px-4 py-6 text-center text-gray-400 text-sm">
      <p>&copy; <?php echo date("Y"); ?> Escuela de Suboficiales y Agentes — Policía de Tucumán. 
      Todos los derechos reservados.</p>
    </div>
  </footer>

  <!-- Script para menú -->
  <script>
    const btn = document.getElementById('menuButton');
    const dropdown = document.getElementById('menuDropdown');
    btn.addEventListener('click', () => {
      dropdown.classList.toggle('hidden');
    });
    window.addEventListener('click', (e) => {
      if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.add('hidden');
      }
    });
  </script>

</body>
</html>
