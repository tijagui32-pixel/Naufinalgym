<?php
// =====================================
// Canonical: /sucursal.php?s=slug -> /sucursal/slug (301)
// =====================================
$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
if (basename($uri) === 'sucursal.php'
    && isset($_GET['s'])
    && preg_match('/^[a-z0-9-]+$/i', $_GET['s'])) {
  $BASE = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\'); // p.ej. /naut/Nautilus_gym_pendiente
  $to   = ($BASE ?: '') . '/sucursal/' . strtolower($_GET['s']);
  header('Location: ' . $to, true, 301);
  exit;
}

// ==========================
// Plantilla única de sucursal
// ==========================
$slug = isset($_GET['s']) ? strtolower(trim($_GET['s'])) : 'merliot'; // <- default como en tu código
$all  = require __DIR__ . '/sucursales.php';

if (!isset($all[$slug])) {
  http_response_code(404);
  echo 'Sucursal no encontrada';
  exit;
}

$d = $all[$slug];

// ---------- Meta base ----------
$title       = $d['meta']['title']        ?? ($d['nombre'] . ' | Nautiluss Gyms');
$description = $d['meta']['description']  ?? 'Conoce horarios, ubicación, tour 360°, servicios y entrenadores.';

// ---------- Base paths y helper de assets (soporta subcarpeta) ----------
$SCHEME = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$HOST   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$BASE   = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\'); // p.ej. /naut/Nautilus_gym_pendiente

function asset(string $path) {
  global $BASE;
  if ($path === '') return '';
  if (preg_match('~^https?://~', $path)) return $path;  // URL absoluta
  $path = ltrim($path, '/');                             // quita "/" inicial
  return ($BASE ? $BASE : '') . '/' . $path;             // arma /subcarpeta/...
}

// ---------- Canonical preferida /sucursal/slug ----------
$prettyPath = ($BASE ? $BASE : '') . '/sucursal/' . $slug;
$canonical  = $SCHEME . '://' . $HOST . $prettyPath;

// ---------- Redes globales (para TODAS las sucursales) ----------
$DEFAULT_REDES = [
  'facebook'  => 'https://www.facebook.com/nautilussgymescalon',
  'instagram' => 'https://www.instagram.com/nautilussgymsv/',
  'tiktok'    => 'https://www.tiktok.com/@nautilussgymsv_'
];
$redes_final = array_filter(array_merge($DEFAULT_REDES, $d['redes'] ?? []));

// ---------- WhatsApp según teléfono ----------
$tel_digits = preg_replace('/\D+/', '', $d['telefono'] ?? '');
if ($tel_digits && strpos($tel_digits, '503') !== 0) { $tel_digits = '503' . $tel_digits; }
if (strlen($tel_digits) < 11) { $tel_digits = ''; } // evita links inválidos
$wa_link = $tel_digits ? ('https://wa.me/' . $tel_digits . '?text=' . rawurlencode('Hola Nautiluss Gym, vengo desde la web (' . $d['nombre'] . ')')) : null;

// ---------- JSON-LD principal (HealthClub) ----------
$heroAbs = (preg_match('~^https?://|^/~', $d['hero'])) ? $d['hero'] : ($SCHEME.'://'.$HOST.asset($d['hero']));
$jsonld = [
  '@context' => 'https://schema.org',
  '@type'    => 'HealthClub',
  '@id'      => $canonical . '#location',
  'name'     => $d['nombre'],
  'image'    => $heroAbs,
  'url'      => $canonical,
  'telephone'=> $d['telefono'] ?? '',
  'priceRange' => $d['precio'] ?? '',
  'address' => [
    '@type'           => 'PostalAddress',
    'streetAddress'   => $d['direccion_detalle'] ?? '',
    'addressLocality' => $d['locality'] ?? '',
    'addressRegion'   => $d['region'] ?? '',
    'postalCode'      => $d['postalCode'] ?? '',
    'addressCountry'  => $d['country'] ?? ''
  ],
  'geo' => [
    '@type'    => 'GeoCoordinates',
    'latitude' => $d['geo']['lat'] ?? null,
    'longitude'=> $d['geo']['lng'] ?? null
  ],
  'hasMap' => $d['map_iframe'] ?? '',
  'openingHoursSpecification' => (function(array $horarios) {
    $map = ['Mon'=>'Monday','Tue'=>'Tuesday','Wed'=>'Wednesday','Thu'=>'Thursday','Fri'=>'Friday','Sat'=>'Saturday','Sun'=>'Sunday'];
    $spec = [];
    foreach ($horarios as $abbr => $range) {
      if (!$range) continue;
      $spec[] = [
        '@type'    => 'OpeningHoursSpecification',
        'dayOfWeek'=> $map[$abbr] ?? $abbr,
        'opens'    => $range[0],
        'closes'   => $range[1],
      ];
    }
    return $spec;
  })($d['horarios'] ?? []),
  'sameAs' => array_values($redes_final),
];

// ---------- BreadcrumbList (Home → Sucursales → Sede) ----------
$listRel = file_exists(__DIR__.'/gyms.php') ? (($BASE ? $BASE : '') . '/gyms.php') : (($BASE ? $BASE : '') . '/');
$breadcrumbs = [
  '@context' => 'https://schema.org',
  '@type'    => 'BreadcrumbList',
  'itemListElement' => [
    [
      '@type'    => 'ListItem',
      'position' => 1,
      'name'     => 'Inicio',
      'item'     => $SCHEME.'://'.$HOST.($BASE ? $BASE : '/')
    ],
    [
      '@type'    => 'ListItem',
      'position' => 2,
      'name'     => 'Sucursales',
      'item'     => $SCHEME.'://'.$HOST.$listRel
    ],
    [
      '@type'    => 'ListItem',
      'position' => 3,
      'name'     => $d['nombre'],
      'item'     => $canonical
    ],
  ]
];

// ---------- FAQPage (opcional por sede si defines $d['faqs']) ----------
$faqLd = null;
if (!empty($d['faqs']) && is_array($d['faqs'])) {
  $faqLd = [
    '@context' => 'https://schema.org',
    '@type'    => 'FAQPage',
    'mainEntity' => array_map(function($qa) {
      return [
        '@type' => 'Question',
        'name'  => $qa['q'],
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text'  => $qa['a']
        ]
      ];
    }, $d['faqs'])
  ];
}

// Si tu header.php soporta $canonical, pásalo así:
$__CANONICAL__  = $canonical;
$__PAGE_TITLE__ = $title;
$__PAGE_DESC__  = $description;

include 'header.php';
?>
<link rel="canonical" href="<?= htmlspecialchars($__CANONICAL__) ?>" />

<!-- SEO Local JSON-LD -->
<script type="application/ld+json">
<?= json_encode($jsonld, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>
</script>

<!-- Breadcrumbs JSON-LD -->
<script type="application/ld+json">
<?= json_encode($breadcrumbs, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>
</script>

<?php if ($faqLd): ?>
<!-- FAQ JSON-LD -->
<script type="application/ld+json">
<?= json_encode($faqLd, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>
</script>
<?php endif; ?>

<!-- ✅ HERO BANNER -->
<header class="pt-20 md:pt-24" data-section="hero">
  <div class="relative max-w-7xl mx-auto h-[220px] sm:h-[300px] md:h-[400px] rounded-lg overflow-hidden shadow-lg">
    <img src="<?= asset($d['hero']) ?>"
         alt="Banner <?= htmlspecialchars($d['nombre']) ?>"
         class="absolute inset-0 w-full h-full object-cover object-center"
         loading="lazy" decoding="async" fetchpriority="high">
  </div>
  <div class="text-center mt-6 px-4">
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-purple-500">
      <?= htmlspecialchars($d['nombre']) ?>
    </h1>
    <p class="text-gray-400 mt-2 max-w-3xl mx-auto text-sm sm:text-base">
      <?= htmlspecialchars($d['direccion_detalle'] ?? '') ?> —
      <?php
        $lv  = $d['horarios']['Mon'] ?? null;
        $sat = $d['horarios']['Sat'] ?? null;
        $sun = $d['horarios']['Sun'] ?? null;
        $parts = [];
        if ($lv)  $parts[] = 'L-V ' . $lv[0] . '-' . $lv[1];
        if ($sat) $parts[] = 'Sáb. ' . $sat[0] . '-' . $sat[1];
        $parts[] = $sun ? ('Dom. ' . $sun[0] . '-' . $sun[1]) : 'Domingo cerrado';
        echo implode(', ', $parts);
      ?>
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

<?php
// Cargar planes por sucursal
$PLANES_POR_SEDE = require __DIR__ . '/planes_por_sucursal.php';
$planesSede = $PLANES_POR_SEDE[$slug] ?? null;
?>

<?php if ($planesSede): ?>
  <!-- Alpine solo si hay planes -->
  <script defer src="https://unpkg.com/alpinejs@3.13.10/dist/cdn.min.js"></script>
  <style>[x-cloak]{display:none!important}</style>
  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('planesSucursal', () => ({
        modalOpen:false, planName:'', infoOpen:false, infoTitle:'', infoText:'',
        openInfo(t,txt){ this.infoTitle=t; this.infoText=txt; this.infoOpen=true; },
        openInscribe(n){ this.planName=n; this.modalOpen=true; }
      }))
    })
  </script>

  <!-- JSON-LD OfferCatalog por sede -->
  <script type="application/ld+json">
    <?= json_encode([
      '@context' => 'https://schema.org',
      '@type'    => 'OfferCatalog',
      'name'     => 'Planes - ' . ($planesSede['title'] ?? $d['nombre']),
      'url'      => $canonical,
      'itemListElement' => array_map(function($t) use ($planesSede){
        return [
          '@type' => 'Offer',
          'itemOffered' => [
            '@type' => 'Service',
            'name'  => ($planesSede['title'] ?? 'Sucursal') . ' — ' . ($t['titulo'] ?? ''),
            'description' => $t['detalle'] ?? ''
          ],
          'price' => $t['precio'] ?? ''
        ];
      }, $planesSede['tarifas'] ?? [])
    ], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>
  </script>

  <!-- ✅ PLANES DE LA SEDE -->
  <section class="py-16 max-w-7xl mx-auto px-4" data-section="planes">
    <div x-data="planesSucursal()">
      <h2 class="text-3xl font-bold text-purple-500 mb-8 text-center">
        Planes en <?= htmlspecialchars($planesSede['title'] ?? $d['nombre']) ?>
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Tarjeta única (con beneficios y lista de tarifas) -->
        <div class="relative bg-gradient-to-br from-purple-600 to-indigo-700 rounded-3xl shadow-xl overflow-hidden">
          <div class="relative z-10 p-6 sm:p-8 text-white backdrop-blur-sm">
            <h3 class="text-2xl sm:text-3xl font-extrabold mb-3">
              <?= htmlspecialchars($planesSede['title'] ?? $d['nombre']) ?>
            </h3>

            <?php if (!empty($planesSede['tarifas'])): ?>
              <ul class="space-y-2 mb-4">
                <?php foreach ($planesSede['tarifas'] as $t): ?>
                  <li class="flex items-center gap-2 bg-white/10 rounded-lg px-3 py-2">
                    <div class="flex-1">
                      <span class="font-semibold"><?= htmlspecialchars($t['titulo']) ?>:</span>
                      <span class="opacity-90"><?= htmlspecialchars($t['precio']) ?></span>
                    </div>
                    <?php if (!empty($t['detalle'])): ?>
                      <button type="button"
                        class="inline-flex items-center justify-center w-6 h-6 rounded-full border border-white/70 text-white/90 text-xs hover:bg-white/20"
                        aria-label="Más info"
                        @click='openInfo(<?= json_encode(($planesSede['title'] ?? $d["nombre"])." — ".($t["titulo"] ?? "")) ?>, <?= json_encode($t["detalle"]) ?>)'>
                        i
                      </button>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>

            <?php if (!empty($planesSede['beneficios'])): ?>
              <ul class="space-y-2 mb-6 text-white/90 text-sm">
                <?php foreach ($planesSede['beneficios'] as $b): ?>
                  <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-white/80 mt-1 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span><?= htmlspecialchars($b) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>

            <button
              @click='openInscribe(<?= json_encode($planesSede["title"] ?? $d["nombre"]) ?>)'
              class="nav-button w-full sm:w-auto text-center mt-2">
              <span>Inscribirme</span>
            </button>
          </div>
        </div>

   

      <!-- MODAL: Inscribirme -->
      <div x-cloak x-show="modalOpen" x-transition.opacity @click.self="modalOpen=false"
          class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center px-4" aria-modal="true" role="dialog">
        <div class="bg-white rounded-xl p-6 w-[90%] sm:max-w-md shadow-lg text-gray-900 relative">
          <button @click="modalOpen = false" class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-lg" aria-label="Cerrar">✕</button>
          <h2 class="text-2xl font-bold mb-4">Inscribirme al plan:</h2>
          <p class="text-lg font-semibold mb-6 text-purple-700" x-text="planName"></p>
          <a :href="'<?= htmlspecialchars(($BASE?:'').'/contacto.php?sucursal=') ?>' + encodeURIComponent(planName)" class="nav-button w-full justify-center">
            <span>Ir al formulario</span>
          </a>
        </div>
      </div>

      <!-- MODAL: Información de la tarifa -->
      <div x-cloak x-show="infoOpen" x-transition.opacity @click.self="infoOpen=false"
          class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center px-4" aria-modal="true" role="dialog">
        <div class="bg-white rounded-xl p-6 w-[90%] sm:max-w-md shadow-lg text-gray-900 relative">
          <button @click="infoOpen=false" class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-lg" aria-label="Cerrar">✕</button>
          <h3 class="text-xl font-bold mb-3 text-purple-700" x-text="infoTitle"></h3>
          <p class="text-gray-800 whitespace-pre-line" x-text="infoText"></p>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>


<!-- ✅ UBICACIÓN & RECORRIDO VIRTUAL -->
<section class="py-20 bg-black text-white" data-section="ubicacion-video">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-purple-500 mb-6 text-center">Ubicación & Recorrido Virtual</h2>
    <p class="text-center text-gray-400 mb-10 max-w-2xl mx-auto">
      Descubre cada rincón de nuestras modernas instalaciones con este tour virtual en 360°.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Mapa (Google Maps embebido) -->
      <div class="w-full h-[300px] md:h-[450px] rounded-xl overflow-hidden shadow-lg">
        <iframe
          src="<?= htmlspecialchars($d['map_iframe'] ?? '') ?>"
          class="w-full h-full border-0"
          allowfullscreen
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          title="Ubicación <?= htmlspecialchars($d['nombre']) ?>">
        </iframe>
      </div>

      <!-- Visor 360° (tour con flechas) -->
      <div class="w-full h-[300px] md:h-[450px] bg-gray-900 rounded-xl overflow-hidden shadow-lg">
        <div id="panorama-container" class="w-full h-full"></div>
      </div>
    </div>

    <!-- 🔗 Botones Waze y Google Maps -->
    <?php
      $lat = $d['geo']['lat'] ?? 0;
      $lng = $d['geo']['lng'] ?? 0;
      $waze_link = "https://waze.com/ul?ll={$lat},{$lng}&navigate=yes&zoom=17";
      $gmap_link = "https://www.google.com/maps/search/?api=1&query=" . urlencode($d['nombre'].' '.$d['direccion_detalle']);
    ?>
    <div class="flex flex-wrap justify-center gap-4 mt-8">
      <a href="<?= htmlspecialchars($waze_link) ?>"
         target="_blank" rel="noopener"
         class="bg-[#33CCFF] hover:bg-[#22b8e6] text-black font-semibold px-4 py-2 rounded-lg shadow transition">
        Abrir en Waze
      </a>
      <a href="<?= htmlspecialchars($gmap_link) ?>"
         target="_blank" rel="noopener"
         class="bg-[#34A853] hover:bg-[#2f984b] text-white font-semibold px-4 py-2 rounded-lg shadow transition">
        Abrir en Google Maps
      </a>
    </div>
  </div>
</section>



<!-- ✅ NUESTRO EQUIPO -->
<section class="py-20 max-w-7xl mx-auto px-4" data-section="equipo">
  <h2 class="text-3xl font-bold text-purple-500 mb-8 text-center">Nuestro Equipo</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
    <?php foreach (($d['equipo'] ?? []) as $i): ?>
      <div class="relative w-full aspect-square bg-gray-8 00 rounded-xl overflow-hidden shadow group">
        <img src="<?= asset('panolens/img/'.htmlspecialchars($i['src'])) ?>" alt="<?= htmlspecialchars($i['alt'] ?? $i['nombre']) ?>" loading="lazy"
            class="w-full h-full object-cover group-hover:opacity-20 transition duration-300" decoding="async">
        <div class="absolute inset-0 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 text-white px-4 text-center bg-black/70">
          <h4 class="text-xl font-bold mb-1"><?= htmlspecialchars($i['nombre']) ?></h4>
          <p><?= htmlspecialchars($i['rol']) ?></p>
          <p><?= htmlspecialchars($i['exp']) ?> experiencia</p>
          <p><?= htmlspecialchars($i['horario']) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ✅ Botón de pago Wompi personalizado -->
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

<!-- ✅ Botón flotante de WhatsApp por sucursal -->
<?php if ($wa_link): ?>
  <a href="<?= htmlspecialchars($wa_link) ?>"
     class="fixed bottom-6 right-6 z-50 inline-flex items-center justify-center w-14 h-14 rounded-full bg-[#25D366] shadow-lg hover:shadow-xl hover:scale-105 transition"
     target="_blank" rel="noopener noreferrer" aria-label="Contactar por WhatsApp">
     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-8 h-8" aria-hidden="true" role="img">
       <path fill="white" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.472-.149-.672.15-.198.297-.767.966-.94 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.019-.458.13-.606.134-.133.297-.347.446-.521.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.074-.149-.672-1.619-.922-2.221-.242-.58-.487-.501-.672-.51l-.573-.01c-.198 0-.521.074-.793.372s-1.04 1.016-1.04 2.479 1.066 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.514-5.243c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.881 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.88 11.88 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.82 11.82 0 0 0-3.481-8.413Z"/>
     </svg>
  </a>
<?php endif; ?><!-- 360 -->
<!-- === PANOLENS LIBS (una sola vez y en este orden) === -->
<script src="<?= asset('panolens/js/three.min.js') ?>"></script>
<script src="<?= asset('panolens/js/panolens.min.js') ?>"></script>

<script>
/* =========================
   Config & Dev logging
========================= */
const MODO_DEV = false; // pon true para ver panel de logs

(function initLog(){
  if (!MODO_DEV) { window.log = () => {}; return; }
  const pre = document.createElement('pre');
  pre.id = 'debug-log';
  pre.style.cssText = 'position:fixed;left:0;bottom:0;max-height:40vh;width:100%;overflow:auto;margin:0;background:rgba(0,0,0,.7);color:#0f0;font:12px/1.4 monospace;padding:8px;z-index:9999;';
  document.addEventListener('DOMContentLoaded',()=>document.body.appendChild(pre));
  window.log = (...args) => { console.log(...args); pre.textContent += args.join(' ') + '\n'; pre.scrollTop = pre.scrollHeight; };
})();

/* =========================
   Helpers generales
========================= */
// compat: Three r105 (Math) y r12x (MathUtils)
const _degToRad =
  (THREE.MathUtils && THREE.MathUtils.degToRad) ||
  (THREE.Math && THREE.Math.degToRad) ||
  (d => d * Math.PI / 180);

// yaw/pitch (grados) -> Vector3 (convención usada en tu tour)
function yawPitchToVec3(yawDeg, pitchDeg, radius = 5000){
  const yaw = _degToRad(yawDeg || 0);
  const pitch = _degToRad(pitchDeg || 0);
  const x = radius * Math.sin(yaw) * Math.cos(pitch);
  const y = radius * Math.sin(pitch);
  const z = radius * Math.cos(yaw) * Math.cos(pitch);
  return new THREE.Vector3(-x, y, -z);
}

// Vector3 -> { yaw, pitch } (grados) — inversa de arriba
function vec3ToYawPitch(v){
  const r = Math.sqrt(v.x*v.x + v.y*v.y + v.z*v.z) || 1;
  const yawRad   = Math.atan2(-v.x, -v.z);
  const pitchRad = Math.asin(v.y / r);
  return {
    yaw:   (THREE.MathUtils ? THREE.MathUtils.radToDeg(yawRad) : yawRad * 180/Math.PI),
    pitch: (THREE.MathUtils ? THREE.MathUtils.radToDeg(pitchRad) : pitchRad * 180/Math.PI)
  };
}

// Icono circular con texto (auto-fit hasta 2 líneas)
function createTextIconDataURL(
  text,
  diameter = 768,
  { padding = 0.18, maxLines = 2, fontWeight = 700, bg = '#fff', fg = '#000', ring = true } = {}
){
  const c = document.createElement('canvas');
  c.width = c.height = diameter;
  const ctx = c.getContext('2d');

  // fondo circular
  ctx.fillStyle = bg;
  ctx.beginPath();
  ctx.arc(diameter/2, diameter/2, diameter/2, 0, Math.PI*2);
  ctx.fill();

  // aro sutil
  if (ring){
    ctx.strokeStyle = '#00000022';
    ctx.lineWidth = Math.max(2, diameter * 0.01);
    ctx.stroke();
  }

  // auto-fit (hasta 2 líneas)
  const avail = diameter * (1 - padding*2);
  let fontSize = diameter * 0.28;
  const words = String(text).split(/\s+/);
  let lines = [];

  function layout(fs){
    ctx.font = `${fontWeight} ${fs}px sans-serif`;
    const lns = [];
    let cur = '';
    for (const w of words){
      const test = cur ? cur + ' ' + w : w;
      if (ctx.measureText(test).width <= avail) cur = test;
      else { if (cur) lns.push(cur); cur = w; }
    }
    if (cur) lns.push(cur);
    return lns;
  }

  while (true){
    lines = layout(fontSize);
    const tooMany = lines.length > maxLines;
    const tooWide = lines.some(t => ctx.measureText(t).width > avail);
    if (!tooMany && !tooWide) break;
    fontSize *= 0.92;
    if (fontSize < 10) break;
  }

  // dibuja texto centrado
  ctx.fillStyle = fg;
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';
  ctx.font = `${fontWeight} ${fontSize}px sans-serif`;
  const lineHeight = fontSize * 1.1;
  const startY = diameter/2 - ((lines.length-1) * lineHeight)/2;
  lines.forEach((t,i) => ctx.fillText(t, diameter/2, startY + i*lineHeight));

  return c.toDataURL('image/png');
}

/* =========================
   Picker robusto (Shift+D)
========================= */
function enableYawPitchPicker(viewer, panorama){
  const dom = viewer.container || (viewer.renderer && viewer.renderer.domElement) || document.body;
  const raycaster = new THREE.Raycaster();
  const mouse = new THREE.Vector2();
  const label = document.createElement('div');
  Object.assign(label.style, {
    position:'fixed', zIndex:9999, padding:'6px 8px', font:'12px/1.2 monospace',
    background:'rgba(0,0,0,.6)', color:'#fff', borderRadius:'6px',
    pointerEvents:'none', display:'none'
  });
  document.body.appendChild(label);

  let enabled = false;
  let lastAngles = null;

  function screenToNDC(e){
    const rect = dom.getBoundingClientRect();
    mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
    mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
  }

  // Plan B: si no hay hit contra la malla, tomamos el punto a radio R en la dirección del rayo
  function pointOnSphereFromRay(R = 5000){
    const origin = viewer.camera.getWorldPosition(new THREE.Vector3());
    const dir = viewer.camera.getWorldDirection(new THREE.Vector3()).normalize();
    return origin.add(dir.multiplyScalar(R));
  }

  function updateHover(e){
    if (!enabled) return;
    screenToNDC(e);
    raycaster.setFromCamera(mouse, viewer.camera);

    let point = null;
    const mesh = panorama.mesh || panorama.object3d || panorama;
    const hits = mesh ? raycaster.intersectObject(mesh, true) : [];
    point = hits.length ? hits[0].point.clone() : pointOnSphereFromRay(5000);

    const {yaw, pitch} = vec3ToYawPitch(point);
    lastAngles = { yaw, pitch };

    label.textContent = `yaw: ${yaw.toFixed(1)}°, pitch: ${pitch.toFixed(1)}°`;
    label.style.left = (e.clientX + 12) + 'px';
    label.style.top  = (e.clientY + 12) + 'px';
    label.style.display = 'block';
  }

  function clickToCopy(){
    if (!enabled || !lastAngles) return;
    const {yaw, pitch} = lastAngles;
    const snippet = `['to'=>'pX','yaw'=>${yaw.toFixed(0)},'pitch'=>${pitch.toFixed(0)},'textIcon'=>'TEXTO','label'=>'Ir al X','size'=>800],`;
    console.log(snippet);
    if (navigator.clipboard && navigator.clipboard.writeText){
      navigator.clipboard.writeText(snippet).catch(()=>{});
    }
  }

  function toggle(){
    enabled = !enabled;
    label.style.display = enabled ? 'block' : 'none';
    console.log(enabled
      ? 'Picker ON (Shift+D para apagar). Clic = copia snippet al portapapeles.'
      : 'Picker OFF (Shift+D para encender).');
  }

  const onKey = (e)=>{ if (e.key && e.key.toLowerCase()==='d' && e.shiftKey) toggle(); };

  // Adjunta de inmediato (sin esperar 'enter')
  dom.addEventListener('mousemove', updateHover);
  dom.addEventListener('click', clickToCopy);
  window.addEventListener('keydown', onKey);

  // Helpers opcionales desde consola
  window._pickerToggle = toggle;
  window._pickerOn     = ()=>{ if (!enabled) toggle(); };
  window._pickerOff    = ()=>{ if (enabled) toggle(); };

  console.log('Picker listo. Haz clic dentro del visor y usa Shift+D para ON/OFF.');
}

/* =========================
   App unificada (TOUR o PANOS)
========================= */
window.addEventListener('load', function () {
  // 1) Verifica libs y contenedor
  if (typeof THREE === 'undefined') { log('❌ THREE no está definido'); return; }
  if (typeof PANOLENS === 'undefined') { log('❌ PANOLENS no está definido'); return; }

  const container = document.getElementById('panorama-container');
  if (!container) { console.error('Falta #panorama-container'); return; }

  const viewer = new PANOLENS.Viewer({
    container,
    autoRotate: true,
    autoRotateSpeed: 0.25,
    controlBar: true
  });
  window.viewer = viewer;

  // 2) Datos inyectados desde PHP
  const ASSET_BASE = '<?= asset('') ?>';
  const TOUR  = <?= json_encode($d['tour']  ?? [], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>;
  const PANOS_LIST = <?= json_encode($d['panos'] ?? [], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>;

  const PANOS = {};
  const hasTour = TOUR && typeof TOUR === 'object' && Object.keys(TOUR).length > 0;
  const hasPanos = !hasTour && PANOS_LIST && typeof PANOS_LIST === 'object' && Object.keys(PANOS_LIST).length > 0;

  // 3) Construcción
  if (hasTour){
    log('🧭 Modo TOUR');
    // 3.1 Panoramas
    Object.entries(TOUR).forEach(([id, def]) => {
      const url = ASSET_BASE + def.src.replace(/^\/+/, '');
      if (MODO_DEV) log('🔎 Panorama', id, '→', url);
      const pano = new PANOLENS.ImagePanorama(url);
      PANOS[id] = pano;
      viewer.add(pano);
    });

    // 3.2 Hotspots / navegación
    Object.entries(TOUR).forEach(([fromId, def]) => {
      const fromPano = PANOS[fromId];
      if (!fromPano) return;

      (def.links || []).forEach(link => {
        const toPano = PANOS[link.to];
        if (!toPano) { console.warn('Destino no encontrado:', fromId, '→', link.to); return; }

        const pos       = yawPitchToVec3(link.yaw, link.pitch, 5000);
        const diameter  = link.iconDiameter || 1000; // nitidez base del círculo
        const imgURL    = link.textIcon ? createTextIconDataURL(link.textIcon, diameter)
                                        : PANOLENS.DataImage.Info;

        const size      = link.size || 900; // tamaño visible
        const spot      = new PANOLENS.Infospot(size, imgURL);
        spot.position.copy(pos);

        if (link.label) spot.addHoverText(link.label, 24);

        spot.addEventListener('click', () => {
          if (viewer.tweenControlCenter) viewer.tweenControlCenter(spot.position, 800);
          setTimeout(() => viewer.setPanorama(toPano), 830);
        });

        fromPano.add(spot);
      });
    });

    // 3.3 Picker en todos los panos
    Object.values(PANOS).forEach(pano => enableYawPitchPicker(viewer, pano));

    // 3.4 Inicio
    const startId = TOUR['p3'] ? 'p3' : Object.keys(TOUR)[0];
    if (!startId) { console.error('TOUR vacío'); return; }
    viewer.setPanorama(PANOS[startId]);

  } else if (hasPanos){
    log('🖼️ Modo PANOS');
    // MODO imagen simple: $d['panos'] = { id: src, ... }
    const keys = Object.keys(PANOS_LIST);
    keys.forEach((id) => {
      const url = ASSET_BASE + String(PANOS_LIST[id]).replace(/^\/+/, '');
      if (MODO_DEV) log('🔎 Panorama', id, '→', url);
      const pano = new PANOLENS.ImagePanorama(url);
      PANOS[id] = pano;
      viewer.add(pano);
    });

    // Picker habilitado también aquí
    Object.values(PANOS).forEach(pano => enableYawPitchPicker(viewer, pano));

    // Selecciona el primero
    if (keys.length) viewer.setPanorama(PANOS[keys[0]]);

  } else {
    console.error('No hay datos de TOUR ni PANOS para mostrar.');
    log('❌ Sin TOUR ni PANOS');
    return;
  }

  log('✅ Panolens iniciado correctamente');
});
</script>

<?php include 'footer.php'; ?>
