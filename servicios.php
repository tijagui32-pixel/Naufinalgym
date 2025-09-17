<?php
$pageTitle = "Servicios | Nautiluss Gym El Salvador";
$pageDescription = "Explora los servicios de Nautiluss Gym: pesas, cardio, spinning, funcional, Pilates, nutrición y más.";
include('header.php');

/* =========================
   Helpers (rutas e imágenes)
   ========================= */
function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

function base_path(): string {
  return rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
}
function asset(string $path): string {
  return base_path() . '/' . ltrim($path, '/');
}
function abs_fs(string $path): string {
  return __DIR__ . '/' . ltrim($path, '/');
}

/**
 * Resuelve una imagen a partir de una RUTA CONCRETA (p.ej. panolens/img/spinning.png)
 * Preferirá un .webp homólogo si existe, sin cambiar tu estructura de carpetas.
 * Retorna ['src' => url, 'fallback' => url]
 */
function resolve_image_from_path(string $path): array {
  $noQuery = explode('?', $path, 2)[0];
  $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $noQuery);

  $src = asset($path);      // por defecto, la que tú pusiste
  $fallback = $src;

  if ($webp !== $noQuery && file_exists(abs_fs($webp))) {
    $src = asset($webp);    // usa webp si existe al lado
  }

  // Si no existe ni el png/jpg original, usa un pixel para no romper layout
  if (!file_exists(abs_fs($noQuery)) && !file_exists(abs_fs($webp))) {
    $src = "data:image/gif;base64,R0lGODlhAQABAAAAACw=";
    $fallback = $src;
  }

  return ['src' => $src, 'fallback' => $fallback];
}

/* ======================================
   Config de servicios (con tus rutas)
   ====================================== */
/* Nota: Aquí listé solo las imágenes que nos pasaste.
   Si más adelante agregas “pesas-cardio” o “clases-grupales”,
   simplemente añádelos al array con su ruta y listo. */
$servicios = [
  [
    "slug"  => "entrenador-personal",
    "img"   => "panolens/img/entrenador-personal.png",
    "title" => "Entrenamiento Personal",
    "desc"  => "Sesiones 1 a 1 con entrenadores certificados y objetivos personalizados."
  ],
  [
    "slug"  => "estiramiento",
    "img"   => "panolens/img/estiramiento.png",
    "title" => "Área de Estiramiento",
    "desc"  => "Mejora tu flexibilidad y reduce el riesgo de lesiones."
  ],
  [
    "slug"  => "funcional",
    "img"   => "panolens/img/funcional.png",
    "title" => "Entrenamiento Funcional",
    "desc"  => "Ejercicios que imitan movimientos del día a día para mejorar tu rendimiento."
  ],
  [
    "slug"  => "Pilates",
    "img"   => "panolens/img/pilates.png",
    "title" => "Pilates",
    "desc"  => "Ejercicios de Pilates para fortalecer el cuerpo y mejorar la flexibilidad."  ],
  [
    "slug"  => "nutricion",
    "img"   => "panolens/img/nutricion.png",
    "title" => "Asesoría Nutricional",
    "desc"  => "Planes alimenticios personalizados para maximizar tus resultados."
  ],
  [
    "slug"  => "spinning",
    "img"   => "panolens/img/spinning.png",
    "title" => "Spinning",
    "desc"  => "Ciclismo indoor de alta intensidad para quemar calorías y tonificar piernas."
  ],
  [
    "slug"  => "lockers",
    "img"   => "panolens/img/lockers.png",
    "title" => "Lockers y Duchas",
    "desc"  => "Comodidad y seguridad antes y después de cada sesión."
  ],
];

/* Canonical (por si tu header lo admite) */
$SCHEME = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$HOST   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$__CANONICAL__ = $SCHEME . '://' . $HOST . base_path() . '/servicios.php';
?>

<!-- Fallback canonical en caso de que header.php no lo inyecte -->
<link rel="canonical" href="<?= h($__CANONICAL__) ?>" />

<!-- ✅ Schema JSON-LD: OfferCatalog + ItemList -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Servicios de Nautiluss Gym",
  "url": "<?= h($__CANONICAL__) ?>",
  "mainEntity": {
    "@type": "OfferCatalog",
    "name": "Catálogo de servicios",
    "itemListElement": [
      <?php
        $offers = [];
        foreach ($servicios as $s) {
          $offers[] = [
            "@type" => "Offer",
            "url"   => $__CANONICAL__ . "#".$s["slug"],
            "itemOffered" => [
              "@type" => "Service",
              "name"  => $s["title"]
            ]
          ];
        }
        echo json_encode($offers, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
      ?>
    ]
  },
  "breadcrumb": {
    "@type": "BreadcrumbList",
    "itemListElement": [
      {"@type":"ListItem","position":1,"name":"Inicio","item":"<?= h($SCHEME . '://' . $HOST . base_path() . '/'); ?>"},
      {"@type":"ListItem","position":2,"name":"Servicios","item":"<?= h($__CANONICAL__) ?>"}
    ]
  }
}
</script>

<main class="pt-24">
  <!-- 🔗 Breadcrumb SEO -->
  <nav class="text-sm text-gray-400 mb-8 px-4" aria-label="breadcrumb">
    <ol class="list-reset flex space-x-2">
      <li><a href="<?= asset('index.php') ?>" class="hover:text-white">Inicio</a></li>
      <li aria-hidden="true">/</li>
      <li class="text-purple-400" aria-current="page">Servicios</li>
    </ol>
  </nav>

  <!-- 🏋️‍♂️ Encabezado -->
  <section class="text-center px-4">
    <h1 class="text-4xl md:text-5xl font-extrabold text-purple-500 mb-4">Nuestros Servicios</h1>
    <p class="max-w-2xl mx-auto text-gray-300">
      Conoce todos los servicios Nautiluss Gym: funcional, Pilates, spinning, nutrición, estiramiento, entrenamiento personal y más.
    </p>
  </section>

  <!-- 📦 Tarjetas de servicios (responsive + SEO) -->
  <section class="py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-12">
      <?php foreach ($servicios as $s): 
        $img = resolve_image_from_path($s['img']);
        // sizes: 33vw en desktop, 50vw en tablet, 100vw en mobile
        $sizes = '(min-width:1024px) 33vw, (min-width:768px) 50vw, 100vw';
      ?>
        <article id="<?= h($s['slug']) ?>"
                 class="bg-gray-900 rounded-xl shadow-md overflow-hidden service-card"
                 itemscope itemtype="https://schema.org/Service">
          <meta itemprop="name" content="<?= h($s['title']) ?>">
          <figure class="w-full" style="aspect-ratio:1/1;">
            <picture>
              <!-- Si existe .webp homólogo, resolve_image_from_path ya lo devolvió como src -->
              <img
                src="<?= h($img['src']) ?>"
                alt="<?= h($s['title']) ?> en Nautiluss Gym"
                class="w-full h-full object-cover object-center"
                loading="lazy" decoding="async"
                width="400" height="400"
                sizes="<?= h($sizes) ?>">
            </picture>
          </figure>
          <div class="p-5">
            <h2 class="text-lg md:text-xl font-bold mb-2 text-purple-400" itemprop="name"><?= h($s['title']) ?></h2>
            <p class="text-gray-300 text-sm md:text-base" itemprop="description"><?= h($s['desc']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php include('footer.php'); ?>
