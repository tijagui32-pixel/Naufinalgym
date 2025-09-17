<?php
// reserva_clases.php
declare(strict_types=1);

$pageTitle = "Reserva tu clase | Nautiluss Gym";
$pageDescription = "Reserva tu clase de pilates desde esta página";
$pageStructuredData = "reserva";

include('header.php');

// Muestra errores en QA (puedes apagar después)
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Rutas seguras
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';

// Autoloader
$autoload = __DIR__ . '/vendor/autoload.php';
$erroresVisibles = [];
if (!file_exists($autoload)) {
  $erroresVisibles[] = 'Falta vendor/autoload.php. Ejecuta "composer install" en la carpeta del proyecto.';
} else {
  require_once $autoload;
}

// Google API
use Google\Client as GoogleClient;
use Google\Service\Sheets;

// Compatibilidad: si ahora usas CONSTANTES, mapea a variables para el resto del código
if (!isset($SPREADSHEET_ID) && defined('SPREADSHEET_ID')) $SPREADSHEET_ID = SPREADSHEET_ID;
if (!isset($SHEET_CUPOS)    && defined('SHEET_CUPOS'))    $SHEET_CUPOS    = SHEET_CUPOS;
if (!isset($SHEET_RESERVAS) && defined('SHEET_RESERVAS')) $SHEET_RESERVAS = SHEET_RESERVAS;
if (!isset($SHEET_CLIENTES) && defined('SHEET_CLIENTES')) $SHEET_CLIENTES = SHEET_CLIENTES;

// Validar config mínima (sin salir: mostramos mensaje en la UI)
if (empty($SPREADSHEET_ID) || empty($SHEET_CUPOS) || empty($SHEET_RESERVAS)) {
  $erroresVisibles[] = 'Faltan SPREADSHEET_ID, SHEET_CUPOS o SHEET_RESERVAS en config.php';
}

// Credenciales
$credPath = __DIR__ . '/credenciales.json';
if (!file_exists($credPath)) {
  $erroresVisibles[] = 'No se encontró credenciales.json en la raíz del proyecto.';
}

// Preparar servicio de Sheets (solo si no hay errores previos)
$service = null;
if (!$erroresVisibles) {
  try {
    $client = new GoogleClient();
    $client->setApplicationName('Pilates Reservas');
    $client->setScopes([Sheets::SPREADSHEETS]);
    $client->setAuthConfig($credPath);
    $client->setAccessType('offline');
    $service = new Sheets($client);
  } catch (\Throwable $e) {
    $erroresVisibles[] = 'No se pudo inicializar Google Sheets: '.$e->getMessage();
  }
}

// Obtener cupos y reservas (sin romper la página si falla)
$slots = [];
if ($service && !$erroresVisibles) {
  $slots = getAvailableSlots($service, $SPREADSHEET_ID, $SHEET_CUPOS);
  if (!is_array($slots)) {
    $erroresVisibles[] = 'getAvailableSlots no devolvió un array. Revisa utils.php';
    $slots = [];
  }

  $reservas = getReservas($service, $SPREADSHEET_ID, $SHEET_RESERVAS);
  if (!is_array($reservas)) {
    $erroresVisibles[] = 'getReservas no devolvió un array. Revisa utils.php';
    $reservas = [];
  }

  // Acumular ocupación
  foreach ($reservas as $r) {
    if (!isset($r['fecha'], $r['hora'])) continue;
    $clave = $r['fecha'] . '|' . $r['hora'];
    if (isset($slots[$clave])) {
      $slots[$clave]['actuales'] = (int)($slots[$clave]['actuales'] ?? 0) + 1;
    }
  }

  // Ordenar por fecha/hora asc
  uksort($slots, function($a, $b) {
    [$fa,$ha] = explode('|', $a);
    [$fb,$hb] = explode('|', $b);
    return strcmp($fa.$ha, $fb.$hb);
  });
}
?>

<section class="py-20 bg-black text-white text-center">
  <h2 class="text-3xl font-bold mb-6 text-purple-400">Reserva tu Clase de Pilates</h2>

  <?php if (!empty($erroresVisibles)): ?>
    <div class="max-w-xl mx-auto text-left bg-red-900/40 border border-red-600 p-4 rounded mb-6">
      <h3 class="font-bold text-red-300 mb-2">No se pudo cargar todo:</h3>
      <ul class="list-disc pl-5 text-red-200 text-sm">
        <?php foreach ($erroresVisibles as $err): ?>
          <li><?= h($err) ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="text-red-200 text-sm mt-2">Puedes seguir completando el formulario, pero el listado de cupos puede no estar disponible.</p>
    </div>
  <?php endif; ?>

  <div class="max-w-xl mx-auto text-left bg-gray-800 p-8 rounded-lg shadow">
    <form method="POST" action="guardar_reserva.php" novalidate>
      <label class="block mb-2">Nombre:</label>
      <input class="w-full p-3 mb-4 rounded bg-gray-700 text-white" type="text" name="nombre" required placeholder="Tu nombre completo">

      <label class="block mb-2">Email:</label>
      <input class="w-full p-3 mb-4 rounded bg-gray-700 text-white" type="email" name="email" required placeholder="tucorreo@dominio.com">

      <label class="block mb-2">Teléfono:</label>
      <input class="w-full p-3 mb-4 rounded bg-gray-700 text-white" type="text" name="telefono" required placeholder="0000-0000">

      <label class="block mb-2">Fecha y Hora:</label>
      <select class="w-full p-3 mb-4 rounded bg-gray-700 text-white" name="fecha_hora" required>
        <?php
          $opciones = 0;
          foreach ($slots as $clave => $info) {
            $act = (int)($info['actuales'] ?? 0);
            $max = (int)($info['maximo'] ?? 0);
            if ($act < $max) {
              $disp = $max - $act;
              echo '<option value="'.h($clave).'">'.h($info['fecha']).' - '.h($info['hora']).' ('.$disp.' disponibles)</option>';
              $opciones++;
            }
          }
          if ($opciones === 0) {
            echo '<option disabled selected>No hay cupos disponibles</option>';
          }
        ?>
      </select>

      <label class="block mb-2">Comentarios (opcional):</label>
      <textarea class="w-full p-3 mb-4 rounded bg-gray-700 text-white" name="comentarios" rows="4" placeholder="¿Algo que debamos saber?"></textarea>

      <button type="submit" class="w-full py-3 rounded font-bold bg-purple-600 hover:bg-purple-700 text-white">
        Reservar
      </button>
    </form>
  </div>
</section>

<?php include('footer.php'); ?>
