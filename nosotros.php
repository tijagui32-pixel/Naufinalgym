<?php
$pageTitle = "Nosotros | Nautiluss Gym El Salvador";
$pageDescription = "Conoce la historia, misión, visión y valores que definen a Nautiluss Gym como líder del fitness en El Salvador.";
include('header.php');

/* Helpers */
function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function asset(string $path): string {
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
  return $base . '/' . ltrim($path, '/');
}
/* Prefiere .webp si existe un archivo homólogo (misma ruta, otra extensión) */
function prefer_webp(string $path): string {
  $noQuery = explode('?', $path, 2)[0];
  $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $noQuery);
  if ($webp === $noQuery) return $path; // no era jpg/png
  $abs = __DIR__ . '/' . ltrim($webp, '/');
  return file_exists($abs) ? $webp : $path;
}

/* 🔧 Tamaño objetivo para TODAS las imágenes cuadradas */
$IMG_SIZE = 400;  // 👈 cambia a 350, 500, etc. cuando quieras

/* Bases de imágenes (puedes cambiarlas fácil) */
$historyBase = 'panolens/img/Escalon_1.webp';
$historyWeb  = prefer_webp($historyBase);

/* (manteniendo tu formato) */
$misionBase = 'panolens/img/mision.png';
$visionBase = 'panolens/img/vision.png';
$misionWeb  = prefer_webp($misionBase);
$visionWeb  = prefer_webp($visionBase);
?>

<!-- ✅ Schema JSON-LD de organización -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Nautiluss Gym",
  "url": "https://TU-DOMINIO",
  "logo": "https://TU-DOMINIO/assets/img/logo.webp",
  "founder": "Gonzalo Sibrian",
  "foundingDate": "2005",
  "description": "Cadena de gimnasios en El Salvador con enfoque en salud, innovación y comunidad.",
  "address": {"@type":"PostalAddress","addressCountry":"SV","addressLocality":"San Salvador"},
  "sameAs": [
    "https://www.facebook.com/nautilussgymescalon",
    "https://www.instagram.com/nautilussgymsv/",
    "https://www.tiktok.com/@nautilussgymsv_"
  ]
}
</script>

<!-- 🔗 Breadcrumb -->
<nav class="text-sm text-gray-400 px-4 pt-24 pb-4" aria-label="breadcrumb">
  <ol class="list-reset flex space-x-2">
    <li><a href="<?= asset('index.php') ?>" class="hover:text-white">Inicio</a></li>
    <li aria-hidden="true">/</li>
    <li class="text-purple-400" aria-current="page">Nosotros</li>
  </ol>
</nav>

<!-- ✅ HERO -->
<section class="relative min-h-[32vh] md:min-h-[40vh] flex items-center justify-center text-center">
  <div class="px-4">
    <h1 class="text-4xl md:text-6xl font-extrabold text-purple-500 mb-4">Nosotros</h1>
    <p class="max-w-2xl mx-auto text-gray-300">
      Historia, misión, visión y valores que forman Nautiluss Gym: comunidad fitness líder en El Salvador.
    </p>
  </div>
</section>

<!-- ✅ HISTORIA (cuadrada 400×400, WebP + fallback) -->
<section class="py-16" data-section="historia">
  <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-[.9fr_1.1fr] gap-10 items-center">
    <div class="w-full max-w-[400px] mx-auto md:mx-0">
      <div class="rounded-xl overflow-hidden shadow-lg" style="aspect-ratio:1/1;">
        <picture>
          <source type="image/webp" srcset="<?= asset($historyWeb) ?>" sizes="400px">
          <img
            src="<?= asset($historyBase) ?>"
            alt="Persona levantando pesas en Nautiluss Gym"
            class="w-full h-full object-cover object-center"
            loading="lazy" decoding="async" referrerpolicy="no-referrer-when-downgrade"
            width="<?= $IMG_SIZE ?>" height="<?= $IMG_SIZE ?>">
        </picture>
      </div>
    </div>

    <div>
      <h2 class="text-3xl md:text-4xl font-extrabold text-purple-400 mb-4">Historia</h2>
      <p class="text-[15px] md:text-base lg:text-lg text-gray-300 leading-relaxed mb-4">
        Nautiluss Gym El Salvador es una cadena de gimnasios fundada a inicios de los años 2000 por Gonzalo Sibrian. Originalmente dueño de bares en San Salvador, detectó la falta de espacios de calidad para atletas y personas interesadas en fitness.
      </p>
      <p class="text-[15px] md:text-base lg:text-lg text-gray-300 leading-relaxed">
        En 2005 fundó el primer Nautiluss Gym para ofrecer instalaciones accesibles, equipos modernos y un ambiente motivador. Hoy, Nautiluss Gym es una de las cadenas más reconocidas de El Salvador.
      </p>
    </div>
  </div>
</section>

<!-- ✅ MISIÓN / VISIÓN (cuadradas 400×400, alineadas) -->
<section class="py-16" id="mision-vision">
  <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-10 items-stretch">

    <!-- Misión -->
    <article class="bg-[#0f0f12] rounded-2xl shadow-lg overflow-hidden flex flex-col h-full">
      <div class="w-full max-w-[400px] mx-auto" style="aspect-ratio:1/1;">
        <picture>
          <source type="image/webp" srcset="<?= asset($misionWeb) ?>" sizes="(min-width:1024px) 400px, 92vw">
          <img
            src="<?= asset($misionBase) ?>"
            alt="Mujer haciendo ejercicio dentro del gimnasio Nautiluss"
            class="w-full h-full object-cover object-center"
            loading="lazy" decoding="async" referrerpolicy="no-referrer-when-downgrade"
            width="<?= $IMG_SIZE ?>" height="<?= $IMG_SIZE ?>">
        </picture>
      </div>
      <div class="p-6 flex flex-col gap-2 grow">
        <h2 class="text-2xl md:text-3xl font-bold text-purple-400">Misión</h2>
        <p class="text-[15px] md:text-base lg:text-lg text-gray-300 leading-relaxed">
          Generar en cada miembro de la comunidad Nautiluss Gym hábitos saludables mediante rutinas eficientes que brinden satisfacción y motivación para alcanzar sus metas.
        </p>
      </div>
    </article>

    <!-- Visión -->
    <article class="bg-[#0f0f12] rounded-2xl shadow-lg overflow-hidden flex flex-col h-full">
      <div class="w-full max-w-[400px] mx-auto" style="aspect-ratio:1/1;">
        <picture>
          <source type="image/webp" srcset="<?= asset($visionWeb) ?>" sizes="(min-width:1024px) 400px, 92vw">
          <img
            src="<?= asset($visionBase) ?>"
            alt="Entrenador motivando a un cliente en Nautiluss Gym"
            class="w-full h-full object-cover object-center"
            loading="lazy" decoding="async" referrerpolicy="no-referrer-when-downgrade"
            width="<?= $IMG_SIZE ?>" height="<?= $IMG_SIZE ?>">
        </picture>
      </div>
      <div class="p-6 flex flex-col gap-2 grow">
        <h2 class="text-2xl md:text-3xl font-bold text-purple-400">Visión</h2>
        <p class="text-[15px] md:text-base lg:text-lg text-gray-300 leading-relaxed">
          Ser reconocidos como la cadena de gimnasios líder en El Salvador, con crecimiento sostenible,
          excelencia en servicio y espacios innovadores que generen valor y bienestar.
        </p>
      </div>
    </article>

  </div>
</section>

<!-- ✅ VALORES -->
<section class="py-16" data-section="valores">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <h2 class="text-xl font-bold text-purple-400 mb-2">Nuestros Valores</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
      <?php
      $valores = [
        "Compromiso" => "Comprometidos con la salud y bienestar, fomentando actividad física y alimentación balanceada.",
        "Excelencia" => "Buscamos excelencia en equipos, instalaciones, capacitación y atención al cliente.",
        "Honestidad" => "Practicamos honestidad y transparencia en políticas, precios y comunicación.",
        "Profesionalismo" => "Personal capacitado para brindar servicio de calidad y satisfacer a cada cliente.",
        "Responsabilidad" => "Administramos recursos con responsabilidad y promovemos hábitos saludables.",
        "Innovación & Respeto" => "A la vanguardia en tecnología fitness, promoviendo inclusión, diversidad y respeto."
      ];
      foreach ($valores as $titulo => $texto):
      ?>
        <div class="bg-gray-900 p-6 rounded-xl shadow-md">
          <h3 class="font-bold text-xl text-purple-400 mb-2"><?= h($titulo) ?></h3>
          <p class="text-gray-300 text-sm"><?= h($texto) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>
