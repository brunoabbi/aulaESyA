<?php require_once __DIR__.'/functions.php'; require_login(); $settings = read_settings(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel - Aula Virtual</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0b0f1a 100%);
      min-height: 100vh;
      color: #f1f5f9;
    }

    .glass-nav {
      background: rgba(0, 0, 0, 0.35);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    }

    .btn-primary {
      background: #1a56db;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background: #0e2b5c;
      transform: translateY(-2px);
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      transition: all 0.3s ease;
      width: 100%;
      max-width: 500px;
      margin: 0 auto;
    }
    .glass-card:hover {
      transform: translateY(-6px) scale(1.02);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
      border-color: rgba(255, 255, 255, 0.35);
    }

    .glass-card img {
      width: 6rem;
      margin-bottom: 1rem;
      filter: drop-shadow(0 0 12px rgba(59, 130, 246, 0.6));
      transition: transform 0.3s ease, filter 0.3s ease;
    }
    .glass-card:hover img {
      transform: scale(1.05);
      filter: drop-shadow(0 0 18px rgba(96, 165, 250, 0.9));
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="glass-nav py-4 px-6 flex justify-between items-center sticky top-0 z-20">
    <div class="flex items-center space-x-3">
      <img src="assets/logo.png" alt="Logo" class="w-12 h-12">
      <span class="font-bold text-lg hidden sm:block"></span>
    </div>
    <!-- Botón hamburguesa -->
    <button id="menu-btn" class="text-white text-2xl focus:outline-none">
      <i class="fas fa-bars"></i>
    </button>
  </nav>

  <!-- Menú lateral desde la derecha -->
  <div id="mobile-menu" class="fixed inset-0 hidden z-30">
    <!-- Fondo oscuro -->
    <div id="menu-overlay" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
    <!-- Panel derecho -->
    <div class="absolute right-0 top-0 h-full w-64 bg-gray-900 p-6 flex flex-col transform translate-x-full transition-transform duration-300" id="menu-panel">
      <button id="close-menu" class="self-end text-white text-2xl mb-6">
        <i class="fas fa-times"></i>
      </button>
      <span class="mb-4 bg-gray-800 px-3 py-1 rounded-full text-sm text-center">
        <?= htmlspecialchars($_SESSION["user"]["name"]) ?> (<?= htmlspecialchars($_SESSION["user"]["role"]) ?>)
      </span>
      <?php if (is_admin()): ?>
        <a href="admin.php" class="btn-primary px-4 py-2 rounded-lg text-sm mb-3 text-center">Panel Admin</a>
      <?php endif; ?>
      <button id="logout-btn-mobile" class="px-4 py-2 rounded-lg text-sm border border-blue-500 text-blue-400 hover:bg-blue-500 hover:text-white text-center">
        <i class="fas fa-sign-out-alt mr-1"></i> Salir
      </button>
    </div>
  </div>

  <!-- Modal de confirmación -->
  <div id="logout-modal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-40 flex items-center justify-center">
    <div class="bg-gray-800 p-6 rounded-2xl shadow-lg w-80 text-center">
      <h2 class="text-xl font-bold mb-4">¿Seguro que quieres salir?</h2>
      <div class="flex justify-center space-x-4">
        <button id="cancel-logout" class="px-4 py-2 bg-gray-600 rounded-lg hover:bg-gray-500 transition">Cancelar</button>
        <a href="logout.php" class="px-4 py-2 bg-red-600 rounded-lg hover:bg-red-500 transition text-white">Salir</a>
      </div>
    </div>
  </div>

  <!-- Contenido -->
<main class="flex-1 container mx-auto px-4 py-10 mb-28">
  <div class="mb-10 text-center">
    <h1 class="text-3xl font-bold mb-2">Bienvenido/a</h1>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-blue-400 drop-shadow-md">
      Selecciona el módulo al que quieres acceder:
    </h2>
  </div>

  <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
    <!-- Módulo 1 -->
    <a href="modulo1.php" class="glass-card p-6 flex flex-col items-center text-center">
      <img src="assets/modulo1.png" alt="Modulo1">
      <h2 class="text-lg font-semibold text-white">Módulo 1</h2>
    </a>
    <!-- Módulo 2 -->
    <a href="modulo2.php" class="glass-card p-6 flex flex-col items-center text-center">
      <img src="assets/modulo2.png" alt="Modulo2">
      <h2 class="text-lg font-semibold text-white">Módulo 2</h2>
    </a>
  </div>
</main>


  <!-- Footer -->
  <footer class="bg-gray-900/90 border-t border-gray-700 py-6 mt-auto ">
    <div class="max-w-6xl mx-auto text-center text-gray-400 text-sm">
      © 2025 Sistema Web de Gestión — Escuela de Suboficiales y Agentes "Agente Juan José Vides"
    </div>
  </footer>

  <!-- Script -->
  <script>
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    const menuPanel = document.getElementById("menu-panel");
    const closeMenu = document.getElementById("close-menu");
    const overlay = document.getElementById("menu-overlay");

    // Abrir
    menuBtn.addEventListener("click", () => {
      mobileMenu.classList.remove("hidden");
      setTimeout(() => menuPanel.classList.remove("translate-x-full"), 10);
    });
    // Cerrar
    const closeMenuAction = () => {
      menuPanel.classList.add("translate-x-full");
      setTimeout(() => mobileMenu.classList.add("hidden"), 300);
    };
    closeMenu.addEventListener("click", closeMenuAction);
    overlay.addEventListener("click", closeMenuAction);

    // Modal logout
    const logoutBtnMobile = document.getElementById("logout-btn-mobile");
    const logoutModal = document.getElementById("logout-modal");
    const cancelLogout = document.getElementById("cancel-logout");

    logoutBtnMobile.addEventListener("click", () => {
      logoutModal.classList.remove("hidden");
      closeMenuAction();
    });
    cancelLogout.addEventListener("click", () => {
      logoutModal.classList.add("hidden");
    });
  </script>
</body>
</html>
