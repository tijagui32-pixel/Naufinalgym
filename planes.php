<?php
$pageTitle = "Planes y Precios | Nautiluss Gym El Salvador";
$pageDescription = "Conoce todos los planes de Nautiluss Gym: paquetes accesibles y completos para transformar tu cuerpo y mente.";
include('header.php');
?>

<!-- Alpine.js solo para esta página -->
<script defer src="https://unpkg.com/alpinejs@3.13.10/dist/cdn.min.js"></script>
<style>[x-cloak]{display:none!important}</style>
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('planesPage', () => ({
    modalOpen: false,
    planName: '',
    infoOpen: false,
    infoTitle: '',
    infoText: '',
    openInfo(title, text){
      this.infoTitle = title;
      this.infoText  = text;
      this.infoOpen  = true;
    },
    openInscribe(name){
      this.planName  = name;
      this.modalOpen = true;
    }
  }))
})
</script>

<?php
$planes = [
  [
    "id" => "escalon",
    "title" => "Escalón",
    "img" => "escalon.webp",
    "bg" => "from-purple-600 to-indigo-700",
    "beneficios" => ["Pesas y Cardio", "Spinning, Baile", "Asesoría de instructor"],
    "tarifas" => [
      [ "titulo" => "Paquete Full",               "precio" => "$30 / mes",  "detalle" => "Acceso a Pesas y Cardio. Consulta condiciones en sede." ],
      [ "titulo" => "Cardio y Pesas",             "precio" => "$25 / mes",  "detalle" => "Acceso a zona de pesas y cardio." ],
      [ "titulo" => "2 meses Paquete Full",       "precio" => "$55",        "detalle" => "Pago de 2 meses por adelantado." ],
      [ "titulo" => "2 personas — 1 mes Full",    "precio" => "$55",        "detalle" => "Precio por dos personas durante 1 mes." ],
    ],
  ],
  [
    "id" => "merliot",
    "title" => "Ciudad Merliot",
    "img" => "merliot.webp",
    "bg" => "from-indigo-600 to-purple-700",
    "beneficios" => ["Pesas y Cardio", "Spinning, Baile", "Asesoría de instructor"],
    "tarifas" => [
      [
        "titulo"  => "Básico",
        "precio"  => "$17.99 + IVA / mes",
        "detalle" => "Incluye pesas, cardio, asesoría, spinning y baile. Acceso solo a Merliot. Cargo automático, permanencia mínima 12 meses."
      ],
      [
        "titulo"  => "Normal",
        "precio"  => "$25 (IVA incl.) / mes",
        "detalle" => "Incluye pesas, cardio, asesoría, spinning y baile. 2 visitas al mes a otra sucursal. Pago en efectivo, tarjeta o transferencia."
      ],
      [
        "titulo"  => "Tasa cero 6 meses",
        "precio"  => "$120 + IVA (o $19.99 + IVA/mes con tarjeta Banco Agrícola)",
        "detalle" => "Incluye pesas, cardio, asesoría, spinning y baile. Acceso a demás sucursales. Pago con crédito BA, débito, efectivo o transferencia."
      ],
      [
        "titulo"  => "Day Pass",
        "precio"  => "$3.00 / día",
        "detalle" => "Acceso por un día a la sede."
      ],
      [
        "titulo"  => "Promos",
        "precio"  => "Paquete Full: $30 • Cardio y Pesas: $25 • 2 meses Full: $55 • 2 personas 1 mes Full: $55",
        "detalle" => ""
      ],
    ],
  ],
  [
    "id" => "la-cima",
    "title" => "La Cima",
    "img" => "la-cima.webp",
    "bg" => "from-pink-500 to-red-500",
    "beneficios" => ["Pesas y Cardio", "Clases grupales: Baile, Spinning, Kickboxing", "Instructor personalizado"],
    "tarifas" => [
      [ "titulo" => "Plan Básico", "precio" => "$25 / mes", "detalle" => "Acceso a pesas y cardio. Consulta condiciones en sede." ],
      [ "titulo" => "2 meses",     "precio" => "$45",       "detalle" => "Pago de 2 meses por adelantado." ],
    ],
  ],
  
  [
    "id" => "venecia",
    "title" => "Paseo Venecia",
    "img" => "paseo-venecia.webp",
    "bg" => "from-green-500 to-emerald-600",
    "beneficios" => ["Acceso ilimitado", "Área de pesas y cardio", "Clases: Baile, Aeróbicos, Spinning, Step", "Asesoría de instructores"],
    "tarifas" => [
      [ "titulo" => "Matrícula", "precio" => "$10 (única vez)", "detalle" => "" ],
      [ "titulo" => "Mensual",   "precio" => "$25 / mes",       "detalle" => "Acceso a pesas, cardio y clases grupales." ],
    ],
  ],
  [
    "id" => "san-gabriel",
    "title" => "San Gabriel",
    "img" => "san-gabriel.webp",
    "bg" => "from-yellow-500 to-orange-500",
    "beneficios" => ["Pesas, Cardio y Funcionales", "Clases grupales", "Entrenador especializado"],
    "tarifas" => [
      [ "titulo" => "Mensual", "precio" => "$30 / mes + $5 matrícula", "detalle" => "" ],
      [ "titulo" => "2 meses", "precio" => "$55",                       "detalle" => "" ],
      [ "titulo" => "3 meses", "precio" => "$75",                       "detalle" => "" ],
      [ "titulo" => "6 meses", "precio" => "$120",                      "detalle" => "" ],
    ],
  ],
  [
    "id" => "terrazas",
    "title" => "Terrazas",
    "img" => "terrazas.webp",
    "bg" => "from-purple-500 to-pink-500",
    "beneficios" => ["Pesas, Cardio y Funcionales", "Clases grupales", "Entrenador especializado"],
    "tarifas" => [
      [ "titulo" => "Mensual", "precio" => "$25 + $5 matrícula", "detalle" => "" ],
      [ "titulo" => "3 meses", "precio" => "$65",                "detalle" => "" ],
      [ "titulo" => "6 meses", "precio" => "$120",               "detalle" => "" ],
    ],
  ]
];
?>

<!-- ✅ SCHEMA JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "OfferCatalog",
  "name": "Planes y precios Nautiluss Gym",
  "url": "https://TU-DOMINIO/planes.php",
  "itemListElement": [
    <?php
    foreach ($planes as $index => $p) {
      $desc = "";
      if (!empty($p["tarifas"]) && is_array($p["tarifas"])) {
        $pairs = array_map(function($t){
          $tTitulo = $t["titulo"] ?? "";
          $tPrecio = $t["precio"] ?? "";
          return trim($tTitulo . ": " . $tPrecio);
        }, $p["tarifas"]);
        $desc = implode(" | ", array_filter($pairs));
      }
      echo json_encode([
        "@type" => "Offer",
        "itemOffered" => [
          "@type" => "Service",
          "name" => "Plan " . $p["title"],
          "description" => $desc
        ]
      ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
      if ($index < count($planes) - 1) echo ",";
    }
    ?>
  ]
}
</script>

<!-- 🔗 Breadcrumb -->
<nav class="text-sm text-gray-400 px-4 pt-24 pb-4" aria-label="breadcrumb">
  <ol class="list-reset flex space-x-2">
    <li><a href="index.php" class="hover:text-white">Inicio</a></li>
    <li aria-hidden="true">/</li>
    <li class="text-purple-400" aria-current="page">Planes</li>
  </ol>
</nav>

<!-- Componente Alpine (modales y tarjetas) -->
<div x-data="planesPage()" x-on:keydown.escape.window="infoOpen=false; modalOpen=false">

  <!-- HERO -->
  <section class="pb-12 text-center">
    <h1 class="text-5xl font-extrabold text-purple-500 mb-4">Nuestros Planes</h1>
    <p class="max-w-xl mx-auto text-gray-300">
      Elige el plan perfecto para ti y comienza a transformar tu cuerpo y mente en Nautiluss Gym.
    </p>
  </section>

  <!-- PLANES -->
  <section class="max-w-7xl mx-auto px-4 py-16 grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 gap-10">
    <?php foreach ($planes as $p): ?>
      <div id="plan-<?= htmlspecialchars($p["id"]) ?>"
           class="relative bg-gradient-to-br <?= htmlspecialchars($p["bg"]) ?> rounded-3xl shadow-xl overflow-hidden transform transition duration-300 hover:scale-[1.02] hover:shadow-2xl">

        <img src="/assets/img/planes/<?= htmlspecialchars($p["img"]) ?>"
             alt="Plan <?= htmlspecialchars($p["title"]) ?>"
             class="absolute inset-0 w-full h-full object-cover opacity-15 pointer-events-none"
             loading="lazy" decoding="async" referrerpolicy="strict-origin-when-cross-origin" />

        <div class="relative z-10 p-6 sm:p-6 md:p-8 text-white backdrop-blur-sm">
          <h2 class="text-3xl sm:text-3xl md:text-4xl font-extrabold mb-3"><?= htmlspecialchars($p["title"]) ?></h2>

          <!-- Precios como filas con botón “i” -->
          <?php if (!empty($p['tarifas'])): ?>
            <ul class="space-y-2 mb-4">
              <?php foreach ($p['tarifas'] as $t): ?>
                <li class="flex items-center gap-2 bg-white/10 rounded-lg px-3 py-2">
                  <div class="flex-1">
                    <span class="font-semibold"><?= htmlspecialchars($t['titulo']) ?>:</span>
                    <span class="opacity-90"><?= htmlspecialchars($t['precio']) ?></span>
                  </div>
                  <?php if (!empty($t['detalle'])): ?>
                    <button
                      type="button"
                      class="inline-flex items-center justify-center w-6 h-6 rounded-full border border-white/70 text-white/90 text-xs hover:bg-white/20"
                      aria-label="Más info"
                      @click='openInfo(<?= json_encode($p["title"]." — ".$t["titulo"]) ?>, <?= json_encode($t["detalle"]) ?>)'>
                      i
                    </button>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <ul class="space-y-2 mb-6 text-white/90 text-sm">
            <?php foreach ($p["beneficios"] as $b): ?>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-white/80 mt-1 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span><?= htmlspecialchars($b) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <button
            @click='openInscribe(<?= json_encode($p["title"]) ?>)'
            class="nav-button w-full sm:w-auto text-center mt-4">
            <span>Inscribirme</span>
          </button>
        </div>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- MODAL: Inscribirme -->
  <div x-cloak x-show="modalOpen" x-transition.opacity @click.self="modalOpen=false"
       class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center px-4" aria-modal="true" role="dialog">
    <div class="bg-white rounded-xl p-6 w-[90%] sm:max-w-md shadow-lg text-gray-900 relative">
      <button @click="modalOpen = false" class="absolute top-3 right-3 text-gray-500 hover:text-red-500 text-lg" aria-label="Cerrar">✕</button>
      <h2 class="text-2xl font-bold mb-4">Inscribirme al plan:</h2>
      <p class="text-lg font-semibold mb-6 text-purple-700" x-text="planName"></p>
      <a :href="'contacto.php?sucursal=' + encodeURIComponent(planName)" class="nav-button w-full justify-center">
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

<!-- MÉTODOS DE PAGO -->
<section class="max-w-4xl mx-auto px-4 pb-20 text-center">
  <h2 class="text-3xl font-bold text-purple-500 mb-4">Métodos de Pago</h2>
  <p class="text-gray-300 mb-6">
    Aceptamos pagos en <strong>efectivo</strong>, <strong>transferencia bancaria</strong>, <strong>cheques</strong> y todas las <strong>tarjetas de crédito o débito</strong>.
  </p>
  <div class="flex flex-wrap justify-center gap-3 sm:gap-4">
    <?php
    $metodos = ["Efectivo", "Transferencia", "Cheques", "Tarjeta de Crédito/Débito"];
    foreach ($metodos as $m) {
      echo '<span class="inline-block bg-purple-600 text-white px-4 py-2 text-sm sm:text-base rounded-full font-medium">'.htmlspecialchars($m).'</span>';
    }
    ?>
  </div>
</section>

<?php include('footer.php'); ?>
