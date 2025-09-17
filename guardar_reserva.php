<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

// Compatibilidad con constantes (sin duplicados)
if (!isset($SPREADSHEET_ID)   && defined('SPREADSHEET_ID'))   $SPREADSHEET_ID   = SPREADSHEET_ID;
if (!isset($SHEET_CUPOS)      && defined('SHEET_CUPOS'))      $SHEET_CUPOS      = SHEET_CUPOS;
if (!isset($SHEET_RESERVAS)   && defined('SHEET_RESERVAS'))   $SHEET_RESERVAS   = SHEET_RESERVAS;
if (!isset($SHEET_CLIENTES)   && defined('SHEET_CLIENTES'))   $SHEET_CLIENTES   = SHEET_CLIENTES;
if (!isset($ADMIN_EMAIL)      && defined('ADMIN_EMAIL'))      $ADMIN_EMAIL      = ADMIN_EMAIL;
if (!isset($SHEET_NEWSLETTER) && defined('SHEET_NEWSLETTER')) $SHEET_NEWSLETTER = SHEET_NEWSLETTER;

require_once __DIR__ . '/utils.php';
require_once __DIR__ . '/vendor/autoload.php';

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;

/* =========================
   Helpers de UI (Modal)
   ========================= */
function render_modal(string $title, string $message, array $actions = []): void {
  $titleSafe   = htmlspecialchars($title,   ENT_QUOTES, 'UTF-8');
  $messageSafe = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

  $btns = '';
  foreach ($actions as $btn) {
    $label = htmlspecialchars($btn['label'] ?? 'Aceptar', ENT_QUOTES, 'UTF-8');
    $isPrimary = !empty($btn['primary']);
    $styleBtn = $isPrimary
      ? 'background:#7c3aed;color:#fff'
      : 'background:#e5e7eb;color:#111827';

    if (!empty($btn['href'])) {
      $href = htmlspecialchars($btn['href'], ENT_QUOTES, 'UTF-8');
      $btns .= "<a href=\"{$href}\" style=\"padding:.6rem 1rem;border-radius:.5rem;{$styleBtn};text-decoration:none;display:inline-block\">{$label}</a>";

      // Auto–redirect opcional (ms)
      if (!empty($btn['auto'])) {
        $ms = (int)$btn['auto'];
        // imprimimos un pequeño script para redirigir
        $btns .= "<script>setTimeout(function(){ location.href='{$href}'; }, {$ms});</script>";
      }
    } elseif (($btn['action'] ?? '') === 'back') {
      $btns .= "<button onclick=\"history.back()\" style=\"padding:.6rem 1rem;border-radius:.5rem;{$styleBtn};border:none;cursor:pointer\">{$label}</button>";
    } else {
      $btns .= "<button onclick=\"document.getElementById('modal-root').remove();\" style=\"padding:.6rem 1rem;border-radius:.5rem;{$styleBtn};border:none;cursor:pointer\">{$label}</button>";
    }
  }

  echo <<<HTML
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{$titleSafe}</title>
  <style>
    :root { color-scheme: light dark; }
    body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Apple Color Emoji","Segoe UI Emoji"; background:#0b0b0b; color:#e5e7eb; }
    .overlay { position:fixed; inset:0; background:rgba(0,0,0,.65); display:flex; align-items:center; justify-content:center; padding:1rem; }
    .card { width:min(560px, 96vw); background:#111827; border-radius:16px; padding:1.25rem; box-shadow:0 10px 30px rgba(0,0,0,.4) }
    .title { font-weight:800; font-size:1.25rem; color:#a78bfa; margin:0 0 .25rem 0; }
    .msg { color:#d1d5db; font-size:.95rem; margin:.25rem 0 1rem 0; line-height:1.5 }
    .row { display:flex; gap:.5rem; justify-content:flex-end; flex-wrap:wrap }
  </style>
</head>
<body>
  <div id="modal-root" class="overlay" role="dialog" aria-modal="true" aria-labelledby="m-title">
    <div class="card">
      <h1 id="m-title" class="title">{$titleSafe}</h1>
      <div class="msg">{$messageSafe}</div>
      <div class="row">{$btns}</div>
    </div>
  </div>
</body>
</html>
HTML;
  exit;
}

function popup(string $msg, bool $volver = true): void {
  $actions = $volver
    ? [['label' => 'Volver', 'action' => 'back']]
    : [['label' => 'Cerrar']];
  render_modal('Aviso', $msg, $actions);
}

/* =========================
   Helpers locales
   ========================= */
function norm(string $s): string {
  $s = str_replace("\xC2\xA0", ' ', $s);
  $s = preg_replace('/\s+/u', ' ', $s);
  return strtolower(trim($s));
}

/* =========================
   Solo POST
   ========================= */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  http_response_code(405);
  render_modal('Método no permitido', 'Esta ruta solo acepta solicitudes POST.', [
    ['label' => 'Ir al inicio', 'href' => 'index.php', 'primary' => true]
  ]);
}

/* =========================
   Google Client
   ========================= */
try {
  $client = new Client();
  $client->setApplicationName('Pilates Reservas');
  $client->setScopes([Sheets::SPREADSHEETS]);
  $client->setAuthConfig(__DIR__ . '/credenciales.json');
  $client->setAccessType('offline');
  $service = new Sheets($client);
} catch (\Throwable $e) {
  http_response_code(500);
  render_modal('Error', 'Error de configuración con Google Sheets. Intenta más tarde.', [
    ['label' => 'Cerrar']
  ]);
}

/* =========================
   CONFIG
   ========================= */
$SHEET_CLIENTES    = 'CLIENTES';
$SERVICIO_OBJETIVO = 'pilates';

/* =========================
   INPUTS
   ========================= */
$nombre       = safeLine($_POST['nombre'] ?? '', 100);
$email        = strtolower(trim($_POST['email'] ?? ''));
$telefono     = safeLine($_POST['telefono'] ?? '', 20);
$comentarios  = safeLine($_POST['comentarios'] ?? '', 500);
$fechaHoraRaw = (string)($_POST['fecha_hora'] ?? '');
[$fecha, $hora] = array_pad(explode('|', $fechaHoraRaw, 2), 2, '');

/* Validaciones mínimas */
if ($nombre === '' || $email === '' || $fecha === '' || $hora === '') {
  render_modal('Datos incompletos', "Verifica nombre, email y la selección de clase.", [
    ['label' => 'Volver', 'action' => 'back', 'primary' => true]
  ]);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  render_modal('Email inválido', "El formato del correo no es válido (ej. nombre@dominio.com).", [
    ['label' => 'Volver', 'action' => 'back', 'primary' => true]
  ]);
}
if (!isValidDate($fecha)) {
  render_modal('Fecha inválida', "Usa el formato AAAA-MM-DD.", [
    ['label' => 'Volver', 'action' => 'back', 'primary' => true]
  ]);
}
if (!isValidTime($hora)) {
  render_modal('Hora inválida', "Usa el formato HH:MM.", [
    ['label' => 'Volver', 'action' => 'back', 'primary' => true]
  ]);
}
foreach ([$nombre, $email, $telefono] as $v) {
  if (preg_match('/[\r\n]/', $v)) {
    render_modal('Entrada inválida', "Se detectaron caracteres no permitidos.", [
      ['label' => 'Volver', 'action' => 'back', 'primary' => true]
    ]);
  }
}

/* =========================
   VERIFICAR CLIENTE
   ========================= */
try {
  $range = $SHEET_CLIENTES . '!A2:C';
  $resp  = $service->spreadsheets_values->get($SPREADSHEET_ID, $range);
  $rows  = $resp->getValues() ?? [];

  $tieneAcceso = false;
  $emailN    = norm($email);
  $servicioN = norm($SERVICIO_OBJETIVO);

  foreach ($rows as $row) {
    $emailHoja    = norm($row[0] ?? '');
    $servicioHoja = norm($row[1] ?? '');
    $estado       = norm($row[2] ?? '');
    if ($emailHoja === $emailN && $servicioHoja === $servicioN && $estado === 'activo') {
      $tieneAcceso = true;
      break;
    }
  }

  if (!$tieneAcceso) {
    render_modal('Acceso requerido', "Este email no tiene acceso para reservar clases de pilates. Si ya pagaste, contáctanos para habilitar tu acceso.", [
      ['label' => 'Volver', 'action' => 'back', 'primary' => true]
    ]);
  }
} catch (\Throwable $e) {
  http_response_code(500);
  render_modal('Error', 'No se pudo validar tu acceso. Intenta más tarde.', [
    ['label' => 'Cerrar']
  ]);
}

/* =========================
   CUPOS & RESERVAS
   ========================= */
try {
  $slots = getAvailableSlots($service, $SPREADSHEET_ID, $SHEET_CUPOS);
  $clave = "$fecha|$hora";

  if (!isset($slots[$clave])) {
    render_modal('Clase no disponible', 'La clase seleccionada no está disponible.', [
      ['label' => 'Volver', 'action' => 'back', 'primary' => true]
    ]);
  }

  $reservas = getReservas($service, $SPREADSHEET_ID, $SHEET_RESERVAS);
  $ocupadas = 0;
  $emailN   = norm($email);

  foreach ($reservas as $r) {
    if (($r['fecha'] ?? '') === $fecha && ($r['hora'] ?? '') === $hora) {
      if (norm($r['email'] ?? '') === $emailN) {
        render_modal('Ya reservaste', 'Ya tienes una reserva para esa clase.', [
          ['label' => 'Volver', 'action' => 'back', 'primary' => true]
        ]);
      }
      $ocupadas++;
    }
  }

  if ($ocupadas >= (int)($slots[$clave]['maximo'] ?? 0)) {
    render_modal('Cupo lleno', 'Lo sentimos, el cupo está lleno para esa clase.', [
      ['label' => 'Volver', 'action' => 'back', 'primary' => true]
    ]);
  }

  // Agregar reserva (A:G con timestamp)
  date_default_timezone_set('America/El_Salvador');
  $timestamp = date('Y-m-d H:i:s');
  $nuevaFila = [$timestamp, $nombre, $email, $telefono, $fecha, $hora, $comentarios];

  $body   = new ValueRange(['values' => [$nuevaFila]]);
  $params = ['valueInputOption' => 'USER_ENTERED', 'insertDataOption' => 'INSERT_ROWS'];

  $service->spreadsheets_values->append(
    $SPREADSHEET_ID,
    $SHEET_RESERVAS . '!A:G',
    $body,
    $params
  );

} catch (\Throwable $e) {
  http_response_code(500);
  render_modal('Error', 'No se pudo registrar tu reserva. Intenta más tarde.', [
    ['label' => 'Cerrar']
  ]);
}

/* =========================
   Emails con logging de error
   ========================= */
try {
  enviarConfirmacion($email, $nombre, $fecha, $hora);
} catch (\Throwable $e) {
  error_log('[EMAIL ERROR - Confirmación] ' . $e->getMessage());
}

try {
  enviarAdmin(ADMIN_EMAIL, $nombre, $email, $telefono, $fecha, $hora, $comentarios);
} catch (\Throwable $e) {
  error_log('[EMAIL ERROR - Admin] ' . $e->getMessage());
}

/* =========================
   ÉXITO (Modal)
   ========================= */
render_modal(
  '✅ ¡Reserva registrada!',
  "Tu reserva fue creada con éxito.\nTe hemos enviado un correo de confirmación.",
  [
    ['label' => 'Ir al inicio', 'href' => 'index.php', 'primary' => true, 'auto' => 3000],
    ['label' => 'Quedarme aquí']
  ]
);

// No llega aquí por el exit dentro de render_modal
