<?php
$title = "Nautiluss Gym Merliot | Fuerza y Comunidad";
$description = "Explora Nautiluss Gym Merliot: horarios, ubicación, video tour, servicios completos y entrenadores certificados.";
include('header.php');
?>

<!-- ✅ SEO Local JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "HealthClub",
  "name": "Nautiluss Gym Merliot",
  "image": "https://www.tusitio.com/assets/img/logo.webp",
  "url": "https://www.tusitio.com/sucursal-merliot.php",
  "telephone": "+50360260941",
  "priceRange": "$$",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Av. 17 Norte, Polígono F1",
    "addressLocality": "Santa Tecla",
    "addressRegion": "La Libertad",
    "postalCode": "1501",
    "addressCountry": "SV"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 13.6736,
    "longitude": -89.2732
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"],
      "opens": "05:00",
      "closes": "21:00"
    },
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": "Saturday",
      "opens": "06:00",
      "closes": "18:00"
    }
  ],
  "sameAs": [
    "https://www.facebook.com/nautilussgymescalon",
    "https://www.instagram.com/nautilussgymsv/",
    "https://www.tiktok.com/@nautilussgymsv_"
  ]
}
</script>

<!-- ✅ HERO BANNER -->
<header class="pt-20 md:pt-24" data-section="hero">
  <div class="relative max-w-7xl mx-auto h-[220px] sm:h-[300px] md:h-[400px] rounded-lg overflow-hidden shadow-lg">
    <img src="panolens/img/nauti.jpg"
         alt="Banner Nautiluss Gym Merliot"
         class="absolute inset-0 w-full h-full object-cover object-center"
         loading="lazy">
  </div>
  <div class="text-center mt-6 px-4">
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-purple-500">
      Nautiluss Gym Merliot
    </h1>
    <p class="text-gray-400 mt-2 max-w-3xl mx-auto text-sm sm:text-base">
      Av. 17 Norte, Polígono F1, Santa Tecla, calle a Iglesia El Camino — L-V 5 am-9 pm, Sáb. 6 am-6 pm
    </p>
  </div>
</header>

<!-- ✅ SERVICIOS -->
<section class="py-20 max-w-7xl mx-auto px-4" data-section="servicios">
  <h2 class="text-3xl font-bold text-purple-500 mb-8 text-center">Servicios Destacados</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-gray-900 p-6 rounded-xl shadow" id="servicio-pesas">
      <h3 class="text-xl font-bold mb-2 text-purple-300">Pesas y Cardio</h3>
      <p class="text-gray-300 text-sm">Zona equipada con máquinas modernas y espacios amplios.</p>
    </div>
    <div class="bg-gray-900 p-6 rounded-xl shadow" id="servicio-clases">
      <h3 class="text-xl font-bold mb-2 text-purple-300">Spinning y Baile</h3>
      <p class="text-gray-300 text-sm">Clases dinámicas para todos los niveles.</p>
    </div>
    <div class="bg-gray-900 p-6 rounded-xl shadow" id="servicio-instructores">
      <h3 class="text-xl font-bold mb-2 text-purple-300">Entrenadores Certificados</h3>
      <p class="text-gray-300 text-sm">Asesoría personalizada para tus metas.</p>
    </div>
  </div>
</section>

<!-- ✅ UBICACIÓN & RECORRIDO VIRTUAL -->
<section class="py-20 bg-black text-white" data-section="ubicacion-video">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-purple-500 mb-6 text-center">Ubicación & Recorrido Virtual</h2>
    <p class="text-center text-gray-400 mb-10 max-w-2xl mx-auto">
      Descubre cada rincón de nuestras modernas instalaciones con este tour virtual en 360°. Explora áreas de entrenamiento, equipo de última generación y espacios diseñados para tu bienestar.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Mapa -->
      <div class="w-full h-[300px] md:h-[450px] rounded-xl overflow-hidden shadow-lg">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14760.106361112863!2d-89.27522585!3d13.6699535!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f632e52cadda93b%3A0xa73f6b1e2b4dbd14!2sGym%20Nautiluss%20Merliot!5e1!3m2!1sen!2ssv!4v1751217624975!5m2!1sen!2ssv" 
          class="w-full h-full border-0" 
          allowfullscreen 
          loading="lazy" 
          referrerpolicy="no-referrer-when-downgrade"
          title="Ubicación Nautiluss Merliot">
        </iframe>
      </div>

      <!-- Visor 360° -->
      <div class="flex flex-col w-full h-[300px] md:h-[450px] bg-gray-900 rounded-xl overflow-hidden shadow-lg">
        <!-- Menú de Navegación -->
        <div class="flex flex-wrap justify-center gap-2 p-3 bg-gray-800">
          <button onclick="viewer && viewer.setPanorama(entrada)" class="bg-purple-700 hover:bg-purple-500 px-3 py-1 text-sm rounded text-white">Entrada</button>
          <button onclick="viewer && viewer.setPanorama(pesas)" class="bg-purple-700 hover:bg-purple-500 px-3 py-1 text-sm rounded text-white">Pesas</button>
          <button onclick="viewer && viewer.setPanorama(cardio)" class="bg-purple-700 hover:bg-purple-500 px-3 py-1 text-sm rounded text-white">Cardio</button>
          <button onclick="viewer && viewer.setPanorama(piernas)" class="bg-purple-700 hover:bg-purple-500 px-3 py-1 text-sm rounded text-white">Piernas</button>
          <button onclick="viewer && viewer.setPanorama(pecho)" class="bg-purple-700 hover:bg-purple-500 px-3 py-1 text-sm rounded text-white">Pecho</button>
          <button onclick="viewer && viewer.setPanorama(baile)" class="bg-purple-700 hover:bg-purple-500 px-3 py-1 text-sm rounded text-white">Baile</button>
        </div>
        <!-- Contenedor del Visor -->
        <div id="panorama-container" class="flex-1 w-full h-full"></div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ NUESTRO EQUIPO -->
<section class="py-20 max-w-7xl mx-auto px-4" data-section="equipo">
  <h2 class="text-3xl font-bold text-purple-500 mb-8 text-center">Nuestro Equipo</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
    <?php
    $instructores = [
      ['src'=>'instructor1.jpg','alt'=>'Juan Pérez','nombre'=>'Juan Pérez','rol'=>'Entrenador de fuerza','exp'=>'5 años','horario'=>'L-V 6-12pm'],
      ['src'=>'instructor2.jpg','alt'=>'María Gómez','nombre'=>'María Gómez','rol'=>'Cardio y Zumba','exp'=>'8 años','horario'=>'L-S 7-2pm'],
      ['src'=>'instructor3.jpg','alt'=>'Carlos López','nombre'=>'Carlos López','rol'=>'CrossFit y funcional','exp'=>'6 años','horario'=>'L-V 4-9pm']
    ];
    foreach ($instructores as $i):
    ?>
    <div class="relative w-full aspect-square bg-gray-800 rounded-xl overflow-hidden shadow group">
      <img src="panolens/img/<?= $i['src']?>" alt="<?= $i['alt']?>" loading="lazy"
           class="w-full h-full object-cover group-hover:opacity-20 transition duration-300">
      <div class="absolute inset-0 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 text-white px-4 text-center bg-black/70">
        <h4 class="text-xl font-bold mb-1"><?= $i['nombre']?></h4>
        <p><?= $i['rol']?></p>
        <p><?= $i['exp']?> experiencia</p>
        <p><?= $i['horario']?></p>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</section>

<!-- Scripts PANOLENS -->
<script src="/panolens/js/three.min.js" defer></script>
<script src="/panolens/js/panolens.min.js" defer></script>

<!-- Inicialización con bandera de modo desarrollo -->
<script>
  const MODO_DEV = false; // 🔹 Cambia a true para activar depuración

  if (MODO_DEV) {
    const pre = document.createElement('pre');
    pre.id = 'debug-log';
    pre.style.cssText = 'position:fixed;left:0;bottom:0;max-height:40vh;width:100%;overflow:auto;margin:0;background:rgba(0,0,0,.7);color:#0f0;font:12px/1.4 monospace;padding:8px;z-index:9999;';
    document.body.appendChild(pre);
    window.log = (...args) => {
      console.log(...args);
      pre.textContent += args.join(' ') + '\n';
      pre.scrollTop = pre.scrollHeight;
    };
  } else {
    window.log = () => {};
  }

  window.addEventListener('load', function () {
    if (typeof THREE === 'undefined' || typeof PANOLENS === 'undefined') {
      log('❌ No cargaron three.min.js o panolens.min.js');
      return;
    }

    window.entrada = new PANOLENS.ImagePanorama('/panolens/img/entrada_1.jpg');
    window.pesas   = new PANOLENS.ImagePanorama('/panolens/img/pesas_1.jpg');
    window.cardio  = new PANOLENS.ImagePanorama('/panolens/img/cardio.jpg');
    window.piernas = new PANOLENS.ImagePanorama('/panolens/img/piernas.jpg');
    window.pecho   = new PANOLENS.ImagePanorama('/panolens/img/pecho.jpg');
    window.baile   = new PANOLENS.ImagePanorama('/panolens/img/baile.jpg');

    window.viewer = new PANOLENS.Viewer({
      container: document.getElementById('panorama-container'),
      autoRotate: true,
      autoRotateSpeed: 0.3,
      controlBar: true
    });

    viewer.add(entrada, pesas, cardio, piernas, pecho, baile);
    viewer.setPanorama(entrada);

    log('✅ Panolens iniciado correctamente');
  });
</script>

<?php include('footer.php'); ?>
