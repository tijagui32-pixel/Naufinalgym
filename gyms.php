<?php
$pageTitle = "Sucursales | Nautiluss Gym El Salvador";
$pageDescription = "Encuentra tu Nautiluss Gym más cercano: Merliot, Escalón, Terrazas, Paseo Venecia, Mall San Gabriel y San Miguel. Sucursales modernas para transformar tu cuerpo.";
include('header.php');

/** Helpers de escape/slug **/
function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function slug(string $v): string {
  $v = strtolower(trim($v));
  $v = preg_replace('/\s+/', '-', $v);
  $v = preg_replace('/[^a-z0-9\-]/', '', $v);
  return $v ?: 'sucursal';
}
?>

<!-- ✅ HERO -->
<section class="relative min-h-[40vh] flex flex-col items-center justify-center pt-20 text-center" data-section="hero-sucursales">
  <h1 class="text-5xl md:text-6xl font-extrabold text-purple-500 mb-4">Nuestras Sucursales</h1>
  <p class="max-w-2xl mx-auto text-gray-300">
    Encuentra el Nautiluss Gym más cercano y entrena con la mejor comunidad fitness de El Salvador.
  </p>
</section>

<!-- ✅ TARJETAS DE SUCURSALES -->
<section class="py-20" data-section="tarjetas-sucursales">
  <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">

    <?php
    $sucursales = [
      ["Merliot", "panolens/img/nauti.jpg", "Pesas, cardio, spinning, funcional, Baile", "Calle El Jabali, Merliot", "merliot.php"],
      ["Escalón", "/assets/img/gyms/escalon.webp", "Pesas, cardio, clases grupales, Insanity", "Sobre 75 av nte, San Salvador", "escalon.php"],
      ["Terrazas", "/assets/img/gyms/terrazas.webp", "Pesas, spinning, cardio, clases grupales", "Sobre la 29 calle ote , San Salvador", "terrazas.php"],
      ["Paseo Venecia", "/assets/img/gyms/paseo-venecia.webp", "Pesas, cardio, Baile, Aerobicos, spinning", "Centro Comercial Paseo Venecia, San Salvador", "paseo-venecia.php"],
      ["Mall San Gabriel", "/assets/img/gyms/san-gabriel.webp", "Pesas, cardio, funcional", "Centro Comercial San Gabriel, San Salvador", "san-gabriel.php"],
      ["Centro Comercial Espíritu Santo", "/assets/img/gyms/san-miguel.webp", "Pesas, cardio", "Km 20 Carretera de Oro, Soyapango, El Salvador", "san-miguel.php", true]
    ];

    foreach ($sucursales as $s) {
      // Detectar si el último valor es "proximamente"
      $proximamente = false;
      if (isset($s[5]) && $s[5] === true) {
        $proximamente = true;
        array_pop($s); // quitar el flag del array
      }

      [$nombre, $img, $servicios, $direccion, $link] = $s;

      // Sanitizar
      $nombreEsc = h($nombre);
      $imgEsc    = h($img);
      $servEsc   = h($servicios);
      $dirEsc    = h($direccion);
      $linkEsc   = h($link);
      $id        = 'sucursal-' . slug($nombre);

      echo '
      <div class="bg-gray-900 p-6 rounded-xl shadow-md relative" id="' . $id . '" data-sucursal="' . $nombreEsc . '">
        <img src="' . $imgEsc . '" alt="Fachada del gimnasio Nautiluss ' . $nombreEsc . '" class="rounded-lg mb-4 w-full h-auto" loading="lazy" decoding="async">';
      
      if ($proximamente) {
        echo '<span class="absolute top-4 left-4 bg-yellow-500 text-black px-3 py-1 text-sm font-bold rounded-lg shadow-md">Próximamente</span>';
      }

      echo '
        <h2 class="text-2xl font-bold text-purple-400 mb-2">' . $nombreEsc . '</h2>
        <p class="text-gray-300 text-sm mb-2"><strong>Servicios:</strong> ' . $servEsc . '</p>
        <p class="text-gray-400 text-sm mb-4"><strong>Dirección:</strong> ' . $dirEsc . '</p>';
      
      if (!$proximamente) {
        echo '<a href="' . $linkEsc . '" class="nav-button inline-block"><span>Ver más</span></a>';
      }

      echo '
      </div>';
    }
    ?>
  </div>
</section>


<!-- ✅ MAPA INTERACTIVO (Google My Maps - iframe) -->
<section class="py-20 bg-black" data-section="mapa">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <h2 class="text-3xl font-bold text-purple-500 mb-4">Encuentra tu Sucursal</h2>
    <p class="text-gray-300 mb-8">
      Visualiza todas nuestras ubicaciones en el mapa y visítanos en la más cercana.
    </p>

    <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:12px;">
      <iframe
        src="https://www.google.com/maps/d/u/2/embed?mid=12r6FjroHUdycUn-6TYaQhHFyp81qvec&ehbc=2E312F&noprof=1"
        style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;"
        loading="lazy"
        allowfullscreen
        title="Mapa de sucursales Nautiluss Gym">
      </iframe>
    </div>
  </div>
</section>



<?php include('footer.php'); ?>
