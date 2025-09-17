<?php
$pageTitle = "Inicio | Nautiluss Gym El Salvador";
$pageDescription = "Bienvenido a Nautiluss Gym: sucursales, planes, beneficios y un ambiente ideal para transformar tu cuerpo y mente.";
$pageStructuredData = "index";
include('header.php');

function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>

<!-- ✅ Carrusel Promocional -->
<section class="relative pt-10 bg-black text-white" aria-label="Carrusel de promociones">
  <div class="max-w-7xl mx-auto px-4">

    <!-- Contenedor del carrusel -->
    <div class="relative h-[240px] md:h-[460px] overflow-hidden rounded-md shadow-md">
      <div id="carousel" class="w-full h-full flex transition-transform duration-700 ease-in-out" role="region" aria-roledescription="carrusel" aria-label="Promociones">

        <!-- Slide 1 -->
        <div class="w-full h-full flex-shrink-0" aria-label="Promoción 1">
          <figure class="w-full h-full">
            <img src="panolens/img/Carruselpromocional1.jpg"
                 class="w-full h-full object-contain"
                 alt="Banner 1 - Promo destacada Nautiluss"
                 loading="lazy" decoding="async">
          </figure>
        </div>

        <!-- Slide 2 -->
        <div class="w-full h-full flex-shrink-0" aria-label="Promoción 2">
          <figure class="w-full h-full">
            <img src="panolens/img/Carruselpromocional2.jpg"
                 class="w-full h-full object-contain"
                 alt="Banner 2 - Entrena con nosotros"
                 loading="lazy" decoding="async">
          </figure>
        </div>

        <!-- Slide 3 -->
        <div class="w-full h-full flex-shrink-0" aria-label="Promoción 3">
          <figure class="w-full h-full">
            <img src="panolens/img/Carruselpromocional3.jpg"
                 class="w-full h-full object-contain"
                 alt="Banner 3 - Vive la experiencia Nautiluss"
                 loading="lazy" decoding="async">
          </figure>
        </div>

      </div>

      <!-- Flechas -->
      <button onclick="moveSlide(-1)" aria-label="Anterior"
              class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 text-white p-2 rounded-full z-10 text-lg md:text-xl">&#8592;</button>
      <button onclick="moveSlide(1)" aria-label="Siguiente"
              class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 text-white p-2 rounded-full z-10 text-lg md:text-xl">&#8594;</button>
    </div>

    <!-- Texto dinámico -->
    <div id="carousel-texts" class="text-center mt-4" aria-live="polite">
      <div class="text-group">
        <p class="font-bold text-base sm:text-lg md:text-xl text-white">Ofertas Exclusivas</p>
        <p class="text-sm sm:text-base text-white opacity-80">Entrena más, paga menos</p>
      </div>
      <div class="text-group hidden">
        <p class="font-bold text-base sm:text-lg md:text-xl text-white">Pilates</p>
        <p class="text-sm sm:text-base text-white opacity-80">Clases de pilates Nautiluss Gym</p>
      </div>
      <div class="text-group hidden">
        <p class="font-bold text-base sm:text-lg md:text-xl text-white">Gimnasio sin contrato</p>
        <p class="text-sm sm:text-base text-white opacity-80">Entrena libre en Nautiluss Gym</p>
      </div>
    </div>

    <!-- Puntos indicadores -->
    <div id="carousel-dots" class="flex justify-center gap-2 mt-3">
      <span class="dot w-3 h-3 rounded-full bg-white opacity-40"></span>
      <span class="dot w-3 h-3 rounded-full bg-white opacity-40"></span>
      <span class="dot w-3 h-3 rounded-full bg-white opacity-40"></span>
    </div>

  </div>

  <!-- Script -->
  <script>
    const carousel = document.getElementById('carousel');
    const texts = document.querySelectorAll('#carousel-texts .text-group');
    const dots = document.querySelectorAll('#carousel-dots .dot');
    let index = 0;
    const totalSlides = carousel.children.length;

    function updateUI() {
      texts.forEach((t, i) => t.classList.toggle('hidden', i !== index));
      dots.forEach((d, i) => {
        d.classList.toggle('opacity-100', i === index);
        d.classList.toggle('opacity-40', i !== index);
      });
    }

    function moveSlide(step) {
      index = (index + step + totalSlides) % totalSlides;
      carousel.style.transform = `translateX(-${index * 100}%)`;
      updateUI();
    }

    // Reduce motion: respeta usuarios que prefieren menos animación
    const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (!mq.matches) {
      setInterval(() => moveSlide(1), 5000);
    }
    updateUI();
  </script>
</section>

<section class="text-center py-10">
  <h2 class="text-2xl font-bold text-purple-600 mb-4">Reserva tu clase de Pilates</h2>
  <a href="reserva_clases.php" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
    Reservar Ahora
  </a>
</section>

<!-- ✅ Botón de pago Wompi personalizado
<section class="py-6">
  <div class="mt-12 flex justify-center">
    <a href="https://s.wompi.sv/48647usX"
       target="_blank"
       rel="noopener noreferrer"
       class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition-all duration-300">
       💳 Pagar Gym
    </a>
  </div>
</section>
-->


<!-- ✅ SUCURSALES DESTACADAS (Carrusel con Swiper) -->
<section class="py-20 text-center bg-black">
  <h2 class="text-3xl font-bold text-purple-500 mb-6">Nuestras Sucursales</h2>
  
  <!-- Swiper -->
  <div class="swiper max-w-5xl mx-auto px-4">
    <div class="swiper-wrapper">
      <!-- Slide 1 -->
      <div class="swiper-slide bg-gray-900 p-6 rounded-xl shadow-md">
        <img src="panolens/img/nauti.jpg" alt="Sucursal Merliot" class="rounded-lg mb-4 w-full h-auto" loading="lazy" decoding="async">
        <h3 class="text-xl font-bold text-white mb-2">Merliot</h3>
        <a href="merliot.php" class="nav-button inline-block"><span>Ver más</span></a>
      </div>
      <!-- Slide 2 -->
      <div class="swiper-slide bg-gray-900 p-6 rounded-xl shadow-md">
        <img src="img/gyms/escalon.webp" alt="Sucursal Escalón" class="rounded-lg mb-4 w-full h-auto" loading="lazy" decoding="async">
        <h3 class="text-xl font-bold text-white mb-2">Escalón</h3>
        <a href="escalon.php" class="nav-button inline-block"><span>Ver más</span></a>
      </div>
      <!-- Slide 3 -->
      <div class="swiper-slide bg-gray-900 p-6 rounded-xl shadow-md">
        <img src="img/gyms/san-gabriel.webp" alt="Sucursal San Gabriel" class="rounded-lg mb-4 w-full h-auto" loading="lazy" decoding="async">
        <h3 class="text-xl font-bold text-white mb-2">San Gabriel</h3>
        <a href="san-gabriel.php" class="nav-button inline-block"><span>Ver más</span></a>
      </div>
    </div>

    <!-- Controles -->
    <div class="swiper-pagination mt-6"></div>
    <div class="swiper-button-prev text-white"></div>
    <div class="swiper-button-next text-white"></div>
  </div>
</section>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Init -->
<script>
  new Swiper('.swiper', {
    loop: true,
    spaceBetween: 30,
    slidesPerView: 1, // móvil
    breakpoints: {
      768: { slidesPerView: 2 } // tablet y desktop
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  });
</script>


<!-- ✅ PLANES DESTACADOS CON EFECTO -->
<section class="py-20 bg-gray-950 text-center">
  <h2 class="text-3xl font-bold text-purple-500 mb-10">Planes Destacados</h2>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-7xl mx-auto px-4">
    <?php
    $planes = [
      ["Escalón", "img/planes/escalon.jpg", "Desde $25", "planes.php"],
      ["La Cima", "img/planes/la-cima.jpg", "2x $45", "planes.php"],
      ["Paseo Venecia", "img/planes/paseo-venecia.jpg", "$25 mensual", "planes.php"]
    ];

    foreach ($planes as [$nombre, $img, $precio, $link]) {
      $nombreEsc = h($nombre);
      $imgEsc = h($img);
      $precioEsc = h($precio);
      $linkEsc = h($link);

      echo "
      <div class='group relative rounded-2xl overflow-hidden shadow-xl border border-purple-800 hover:border-purple-500 transition-all duration-500 bg-gray-900 hover:scale-105'>
        <img src='{$imgEsc}' alt='Plan {$nombreEsc}' class='absolute inset-0 w-full h-full object-cover opacity-30 group-hover:opacity-40 transition duration-300 blur-sm' loading='lazy' decoding='async'>
        
        <div class='relative z-10 p-8 flex flex-col justify-center items-center h-full'>
          <h3 class='text-2xl font-extrabold text-white drop-shadow mb-2'>{$nombreEsc}</h3>
          <p class='text-lg text-purple-300 mb-4'>{$precioEsc}</p>
          <a href='{$linkEsc}' class='nav-button inline-block'><span>Ver más</span></a>
        </div>
        
        <div class='absolute inset-0 rounded-2xl border-2 border-transparent group-hover:border-purple-500 transition duration-300'></div>
      </div>";
    }
    ?>
  </div>
</section>

<!-- ✅ BENEFICIOS -->
<section class="py-20 bg-black text-center">
  <h2 class="text-3xl font-bold text-purple-500 mb-6">¿Por qué elegir Nautiluss?</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto px-4">
    <div class="bg-gray-900 p-6 rounded-xl">
      <h3 class="text-xl font-bold mb-2">+7 Sucursales</h3>
      <p class="text-gray-300">Entrena donde te quede más cerca.</p>
    </div>
    <div class="bg-gray-900 p-6 rounded-xl">
      <h3 class="text-xl font-bold mb-2">Ambiente 100% Fitness</h3>
      <p class="text-gray-300">Comunidad positiva y motivadora.</p>
    </div>
    <div class="bg-gray-900 p-6 rounded-xl">
      <h3 class="text-xl font-bold mb-2">Planes Accesibles</h3>
      <p class="text-gray-300">Opciones desde $25 al mes.</p>
    </div>
  </div>
</section>

<!-- ✅ CTA FINAL -->
<section class="py-20 bg-gradient-to-br from-purple-600 to-indigo-700 text-center text-white">
  <h2 class="text-3xl font-bold mb-4">¿Listo para comenzar?</h2>
  <p class="mb-6 text-lg">Contáctanos y te ayudamos a elegir el mejor plan para ti.</p>
  <a href="contacto.php" class="nav-button inline-block"><span>Ir a Contacto</span></a>
</section>

<?php include('footer.php'); ?>
