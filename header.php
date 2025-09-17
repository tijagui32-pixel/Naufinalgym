<?php
  // Asegúrate de definir $title y $description antes de incluir este archivo
  $title = $title ?? 'Nautiluss Gym';
  $description = $description ?? 'Gimnasios modernos en El Salvador. Sucursales, planes, entrenadores certificados y comunidad activa.';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($description) ?>">

  <!-- Preload y Fuentes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

  <!-- Tailwind CSS y AlpineJS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

  <!-- Estilos globales -->
  <style>
    body { font-family: 'Poppins', sans-serif; background: #000; color: #fff; }
    .logo-text {
      font-weight: 800; font-size: 2rem;
      background: linear-gradient(90deg, #af40ff, #5b42f3 50%, #00ddeb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      color: transparent;
      text-shadow: 0 0 10px rgba(175, 64, 255, 0.7),
                   0 0 20px rgba(91, 66, 243, 0.5),
                   0 0 30px rgba(0, 221, 235, 0.3);
    }
    .nav-button {
      background-image: linear-gradient(144deg, #af40ff, #5b42f3 50%, #00ddeb);
      border: 0; border-radius: 8px;
      box-shadow: rgba(151, 65, 252, 0.2) 0 15px 30px -5px;
      color: #fff; font-size: 14px;
      line-height: 1em; padding: 3px;
      text-decoration: none; user-select: none;
      white-space: nowrap; cursor: pointer; transition: all 0.3s;
      display: flex; align-items: center; justify-content: center;
    }
    .nav-button span {
      background-color: rgb(5, 6, 45); padding: 10px 16px;
      border-radius: 6px; width: 100%; height: 100%; transition: 300ms;
    }
    .nav-button:hover span { background: none; }
    .nav-button:active { transform: scale(0.95); }
  </style>
</head>

<body class="overflow-x-hidden">

<script>
  document.addEventListener('contextmenu', e => e.preventDefault());
  document.addEventListener('dragstart', e => e.preventDefault());
</script>

<!-- ✅ Header -->
<header x-data="{ open: false }">
  <nav class="fixed w-full text-white shadow-md z-50" style="background-color:rgb(0, 0, 0);">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center h-16">

      <!-- Logo adaptativo -->
      <a href="index.php" class="flex items-center gap-2">
        <!-- Versión reducida solo en móvil -->
        <div class="block sm:hidden text-xl font-extrabold text-white tracking-wide">N+</div>
        <!-- Versión completa en escritorio -->
        <div class="hidden sm:block text-white text-sm font-semibold text-center leading-tight">
          <div class="text-xl sm:text-2xl font-extrabold tracking-wide">NAUTILUSS+</div>
          <div class="text-xs tracking-widest mt-1">FIT &nbsp; | &nbsp; POWER &nbsp; | &nbsp; STRENGTH</div>
        </div>
      </a>

      <!-- Navegación en escritorio -->
      <div class="hidden md:flex space-x-2">
        <a href="index.php" class="nav-button"><span>Inicio</span></a>
        <a href="nosotros.php" class="nav-button"><span>Nosotros</span></a>
        <a href="servicios.php" class="nav-button"><span>Servicios</span></a>
        <a href="clases-y-horarios.php" class="nav-button"><span>Clases y horarios</span></a>
        <a href="gyms.php" class="nav-button"><span>Sucursales</span></a>
        <a href="planes.php" class="nav-button"><span>Planes</span></a>
        <a href="contacto.php" class="nav-button"><span>Contacto</span></a>
      </div>

      <!-- Botón hamburguesa para móviles -->
      <button @click="open = !open" class="md:hidden focus:outline-none">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
          <path x-show="!open" d="M4 6h16M4 12h16M4 18h16" />
          <path x-show="open" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Menú móvil -->
    <div x-show="open" x-transition @click.away="open = false"
         class="md:hidden flex flex-col items-center bg-[#6601ff] space-y-2 px-6 py-4">
      <a href="index.php" class="nav-button w-full"><span>Inicio</span></a>
      <a href="nosotros.php" class="nav-button w-full"><span>Nosotros</span></a>
      <a href="servicios.php" class="nav-button w-full"><span>Servicios</span></a>
      <a href="clases-y-horarios.php" class="nav-button w-full"><span>Clases y horarios</span></a>
      <a href="gyms.php" class="nav-button w-full"><span>Sucursales</span></a>
      <a href="planes.php" class="nav-button w-full"><span>Planes</span></a>
      <a href="contacto.php" class="nav-button w-full"><span>Contacto</span></a>
    </div>
  </nav>
</header>
