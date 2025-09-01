<?php require_once __DIR__.'/functions.php'; require_login(); $subs = subjects_by_module(1); ?>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Módulo de Materias</title>
  <link rel="icon" type="image/png" href="/assets/logo.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0b0f1a 100%);
      min-height: 100vh;
      color: #f1f5f9;
    }
    .glass-nav {
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    .subject-card {
      position: relative;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 14px;
      padding: 1.2rem;
      text-decoration: none;
      color: #f1f5f9;
      transition: all 0.25s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
      min-height: 150px;
    }
    .subject-card:hover {
      background: rgba(255, 255, 255, 0.12);
      transform: translateY(-4px);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
      border-color: rgba(59, 130, 246, 0.4);
    }
    .subject-icon {
      font-size: 2rem;
      margin-bottom: 0.6rem;
      color: #7caeff;
      transition: transform 0.25s ease, color 0.25s ease;
    }
    .subject-card:hover .subject-icon {
      transform: scale(1.1);
      color: #60a5fa;
    }
    .subject-card h3 {
      font-weight: 600;
      font-size: 1rem;
      color: #e2e8f0;
    }
    .subject-badge {
      position: absolute;
      top: 8px;
      right: 8px;
      background: #3b83f63a;
      color: #fff;
      font-size: 0.7rem;
      font-weight: 500;
      padding: 2px 8px;
      border-radius: 9999px;
      opacity: 0.9;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="glass-nav py-3 px-6 flex justify-between items-center sticky top-0 z-20">
    <div class="flex items-center space-x-3">
      <img src="./assets/logo.png" alt="Logo" class="h-10 w-10 rounded-full">
      <span class="text-lg font-semibold"></span>
    </div>
    <button id="menu-btn" class="text-gray-300 text-2xl">
      <i class="fas fa-bars"></i>
    </button>
  </nav>

  <!-- Panel lateral derecho -->
  <div id="mobile-menu" class="fixed inset-0 hidden z-30">
    <div id="menu-overlay" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
    <div id="menu-panel" class="absolute right-0 top-0 h-full w-64 bg-gray-900 p-6 flex flex-col transform translate-x-full transition-transform duration-300">
      <button id="close-menu" class="self-end text-white text-2xl mb-6">
        <i class="fas fa-times"></i>
      </button>
      <span class="mb-6 bg-gray-800 px-3 py-1 rounded-full text-sm text-center">
        <?= htmlspecialchars($_SESSION["user"]["name"]) ?> (<?= htmlspecialchars($_SESSION["user"]["role"]) ?>)
      </span>
      <?php if (is_admin()): ?>
        <a href="admin.php" class="mb-3 px-4 py-2 rounded-lg text-sm bg-blue-600 hover:bg-blue-500 text-center text-white">
          <i class="fas fa-user-cog mr-1"></i> Perfil Admin
        </a>
      <?php endif; ?>
      <a href="dashboard.php" class="mb-3 px-4 py-2 rounded-lg text-sm border border-blue-500 text-blue-400 hover:bg-blue-500 hover:text-white text-center">
        <i class="fas fa-arrow-left mr-1"></i> Volver
      </a>
      <button id="logout-btn" class="px-4 py-2 rounded-lg text-sm bg-red-600 hover:bg-red-500 text-white text-center">
        <i class="fas fa-sign-out-alt mr-1"></i> Salir
      </button>
    </div>
  </div>

  <!-- Modal de confirmación logout -->
  <div id="logout-modal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-40 flex items-center justify-center">
    <div class="bg-gray-800 p-6 rounded-2xl shadow-lg w-80 text-center">
      <h2 class="text-xl font-bold mb-4">¿Seguro que quieres salir?</h2>
      <div class="flex justify-center space-x-4">
        <button id="cancel-logout" class="px-4 py-2 bg-gray-600 rounded-lg hover:bg-gray-500 transition">Cancelar</button>
        <a href="logout.php" class="px-4 py-2 bg-red-600 rounded-lg hover:bg-red-500 transition text-white">Salir</a>
      </div>
    </div>
  </div>

  <!-- Main -->
  <main class="flex-1 w-full px-6 py-10">
    <div id="subjects-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 w-full">
      <div class="col-span-1 sm:col-span-2 lg:col-span-3 xl:col-span-5 flex flex-col md:flex-row md:items-center md:justify-between mb-4">
        <div>
          <h1 class="text-3xl font-bold mb-2">Materias del Módulo 1</h1>
          <p class="text-gray-300">Selecciona una materia para acceder a sus contenidos</p>
        </div>
        <div class="mt-4 md:mt-0">
          <input type="text" id="search" placeholder="Buscar materia..." 
                 class="px-4 py-2 rounded-lg bg-gray-800/60 border border-gray-700 
                        focus:outline-none focus:ring-2 focus:ring-blue-500 w-72 text-sm">
        </div>
      </div>

      <!-- Cards -->
      <?php foreach($subs as $s): ?>
        <a href="subject.php?id=<?= urlencode($s['slug']) ?>&modulo=1" class="subject-card" data-name="<?= strtolower($s['name']) ?>">
          <span class="subject-badge">Acceder</span>
          <div class="subject-icon"><?= $s['icon'] ?></div>
          <h3 class="text-lg font-semibold"><?= htmlspecialchars($s['name']) ?></h3>
        </a>
      <?php endforeach; ?>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900/50 py-5 text-center text-gray-400 text-sm">
    <p>© 2025 — Escuela de Suboficiales y Agentes "Agente Juan José Vides"</p>
  </footer>

  <script>
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    const menuPanel = document.getElementById("menu-panel");
    const closeMenu = document.getElementById("close-menu");
    const overlay = document.getElementById("menu-overlay");

    // abrir menú
    menuBtn.addEventListener("click", () => {
      mobileMenu.classList.remove("hidden");
      setTimeout(() => menuPanel.classList.remove("translate-x-full"), 10);
    });
    // cerrar menú
    const closeMenuAction = () => {
      menuPanel.classList.add("translate-x-full");
      setTimeout(() => mobileMenu.classList.add("hidden"), 300);
    };
    closeMenu.addEventListener("click", closeMenuAction);
    overlay.addEventListener("click", closeMenuAction);

    // modal logout
    const logoutBtn = document.getElementById("logout-btn");
    const logoutModal = document.getElementById("logout-modal");
    const cancelLogout = document.getElementById("cancel-logout");

    logoutBtn.addEventListener("click", () => {
      logoutModal.classList.remove("hidden");
      closeMenuAction();
    });
    cancelLogout.addEventListener("click", () => {
      logoutModal.classList.add("hidden");
    });

    // búsqueda
    const search = document.getElementById('search');
    const cards = document.querySelectorAll('.subject-card');
    search.addEventListener('input', () => {
      const term = search.value.toLowerCase();
      cards.forEach(card => {
        const name = card.dataset.name;
        card.style.display = name.includes(term) ? '' : 'none';
      });
    });
  </script>
</body>
</html>
