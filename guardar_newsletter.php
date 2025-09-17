<?php
declare(strict_types=1);

/**
 * guardar_newsletter.php — JSON endpoint con logging y debug
 * - POST only
 * - Guarda en Google Sheets (A:F = Fecha | Email | Nombre | IP | UA | Origen)
 * - Logs a archivo con request_id
 */

/////////////////////////////
// ====== CONFIG ======  //
/////////////////////////////

// Activa CORS si llamas desde otro origen (ajusta dominio o usa "*")
const ENABLE_CORS      = false;
const CORS_ALLOW_ORIG  = '*'; // o "https://tu-dominio.com"

// Log a archivo (carpeta con permisos de escritura)
const LOG_ENABLED      = true;
const LOG_FILE         = __DIR__.'/logs/newsletter.log'; // crea carpeta logs/
const LOG_MAX_BYTES    = 2_000_000; // rotar ~2MB
const LOG_BACKUP_FILE  = __DIR__.'/logs/newsletter.log.1';

// Evita duplicados por email (columna B). Requiere una lectura previa.
const AVOID_DUPLICATES = false; // pon true si quieres activar

// Zona horaria
date_default_timezone_set('America/El_Salvador');

/////////////////////////////
// ====== BOOT =======    //
/////////////////////////////

if (ENABLE_CORS && isset($_SERVER['HTTP_ORIGIN'])) {
  header('Access-Control-Allow-Origin: '.CORS_ALLOW_ORIG);
  header('Vary: Origin');
  header('Access-Control-Allow-Headers: Content-Type, X-Requested-With, X-Debug');
  header('Access-Control-Allow-Methods: POST, OPTIONS');
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
  http_response_code(204); exit;
}

// Forzar JSON (evita contaminar con plantillas)
if (function_exists('ob_get_level')) { while (ob_get_level()) { @ob_end_clean(); } }
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

use Google\Client as GoogleClient;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Google\Service\Exception as GoogleServiceException;

/////////////////////////////
// ====== UTILS =======   //
/////////////////////////////

function wantDebug(): bool {
  if (isset($_GET['debug']) && $_GET['debug'] === '1') return true;
  if (!empty($_SERVER['HTTP_X_DEBUG'])) return true;
  return false;
}

function uuid(): string {
  // request id cortito
  return bin2hex(random_bytes(6));
}

function safeLine(string $s, int $max = 255): string {
  $s = str_replace(["\r","\n"], ' ', $s);
  $s = trim($s);
  return mb_substr($s, 0, $max);
}

function jexit(array $payload, int $status = 200): void {
  if (function_exists('ob_get_level')) { while (ob_get_level()) { @ob_end_clean(); } }
  http_response_code($status);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE);
  exit;
}

function log_rotate_if_needed(): void {
  if (!LOG_ENABLED) return;
  $f = LOG_FILE;
  if (file_exists($f) && filesize($f) > LOG_MAX_BYTES) {
    @rename($f, LOG_BACKUP_FILE);
  }
}

function logf(string $rid, string $level, string $msg, array $ctx = []): void {
  if (!LOG_ENABLED) return;
  try {
    $dir = dirname(LOG_FILE);
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    log_rotate_if_needed();
    $line = [
      'ts'    => date('c'),
      'rid'   => $rid,
      'level' => $level,
      'msg'   => $msg,
      'ctx'   => $ctx,
    ];
    file_put_contents(LOG_FILE, json_encode($line, JSON_UNESCAPED_UNICODE).PHP_EOL, FILE_APPEND);
  } catch (\Throwable $e) {
    // Último recurso: error_log
    error_log("[newsletter][{$rid}] {$level} {$msg} ".json_encode($ctx));
  }
}

/////////////////////////////
// ====== PROBE =======    //
/////////////////////////////

$RID = uuid();

if (isset($_GET['probe'])) {
  logf($RID, 'INFO', 'probe');
  jexit(['ok' => true, 'hit' => 'guardar_newsletter.php', 'rid' => $RID], 200);
}

/////////////////////////////
// ====== REQUEST ======   //
/////////////////////////////

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  logf($RID, 'WARN', 'method_not_allowed', ['method'=>$_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN']);
  jexit(['ok'=>false,'message'=>'Método no permitido','rid'=>$RID], 405);
}

// Harden honeypot: si viene con valor, no guardar (simula éxito)
$honeypot = (string)($_POST['website'] ?? '');
if ($honeypot !== '') {
  logf($RID, 'WARN', 'honeypot_triggered', ['website'=>$honeypot]);
  jexit(['ok'=>true,'message'=>'OK','rid'=>$RID], 200);
}

// Entradas
$email  = strtolower(trim((string)($_POST['email'] ?? '')));
$nombre = safeLine((string)($_POST['nombre'] ?? ''), 100);
$origen = safeLine((string)($_POST['origen'] ?? ($_SERVER['HTTP_REFERER'] ?? '')), 300);

// Validaciones
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  logf($RID, 'WARN', 'invalid_email', ['email'=>$email]);
  jexit(['ok'=>false,'message'=>'Correo inválido','rid'=>$RID], 422);
}

$ip = $_SERVER['REMOTE_ADDR']     ?? '';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$fecha = date('Y-m-d H:i:s');

logf($RID, 'INFO', 'request_in', [
  'email'=>$email, 'nombre'=>$nombre,
  'origen'=>$origen, 'ip'=>$ip
]);

// Config desde constantes o variables (compat)
if (!isset($SPREADSHEET_ID)   && defined('SPREADSHEET_ID'))   $SPREADSHEET_ID   = SPREADSHEET_ID;
if (!isset($SHEET_NEWSLETTER) && defined('SHEET_NEWSLETTER')) $SHEET_NEWSLETTER = SHEET_NEWSLETTER;
if (!isset($ADMIN_EMAIL)      && defined('ADMIN_EMAIL'))      $ADMIN_EMAIL      = ADMIN_EMAIL;

$checks = [];
$credPath = __DIR__ . '/credenciales.json';

if (empty($SPREADSHEET_ID))   $checks[] = 'SPREADSHEET_ID vacío';
if (empty($SHEET_NEWSLETTER)) $checks[] = 'SHEET_NEWSLETTER vacío';
if (!file_exists($credPath))  $checks[] = 'credenciales.json NO encontrado';

if ($checks) {
  logf($RID, 'ERROR', 'config_error', ['checks'=>$checks]);
  jexit(['ok'=>false,'message'=>'Config incompleta: '.implode('; ',$checks),'rid'=>$RID], 500);
}

/////////////////////////////
// ====== SHEETS =======   //
/////////////////////////////

try {
  $client = new GoogleClient();
  $client->setApplicationName('Nautiluss Newsletter');
  $client->setScopes([Sheets::SPREADSHEETS]);
  $client->setAuthConfig($credPath);
  $client->setAccessType('offline');

  $service = new Sheets($client);

  // Debug: listar pestañas y validar nombre exacto
  $sheetTitles = [];
  if (wantDebug()) {
    try {
      $meta = $service->spreadsheets->get($SPREADSHEET_ID);
      foreach ($meta->getSheets() as $s) {
        $sheetTitles[] = $s->getProperties()->getTitle();
      }
      if (!in_array($SHEET_NEWSLETTER, $sheetTitles, true)) {
        logf($RID, 'ERROR', 'sheet_tab_mismatch', ['expected'=>$SHEET_NEWSLETTER,'available'=>$sheetTitles]);
        jexit([
          'ok'=>false,
          'message'=>'Nombre de pestaña no coincide con la Sheet',
          'detail'=>['esperado'=>$SHEET_NEWSLETTER, 'disponibles'=>$sheetTitles],
          'rid'=>$RID
        ], 400);
      }
    } catch (GoogleServiceException $e) {
      $err = ['code'=>$e->getCode(),'message'=>$e->getMessage(),'errors'=>method_exists($e,'getErrors')?$e->getErrors():null];
      logf($RID, 'ERROR', 'sheet_meta_error', $err);
      jexit(['ok'=>false,'message'=>'No se pudo leer metadatos de la Sheet (permiso/ID)','detail'=>$err,'rid'=>$RID], 500);
    }
  }

  // Evitar duplicados exactos (email en columna B)
  if (AVOID_DUPLICATES) {
    try {
      $colB = $service->spreadsheets_values->get($SPREADSHEET_ID, $SHEET_NEWSLETTER.'!B:B')->getValues() ?? [];
      foreach ($colB as $row) {
        $e = isset($row[0]) ? strtolower(trim((string)$row[0])) : '';
        if ($e === $email) {
          logf($RID, 'INFO', 'duplicate_email', ['email'=>$email]);
          jexit(['ok'=>true,'message'=>'¡Gracias! Ya estabas suscrito.','rid'=>$RID], 200);
        }
      }
    } catch (\Throwable $e) {
      // No abortar por esto, solo log
      logf($RID, 'WARN', 'duplicate_check_failed', ['err'=>$e->getMessage()]);
    }
  }

  // Append fila
  $range  = $SHEET_NEWSLETTER . '!A:F';
  $fila   = [ $fecha, $email, $nombre, $ip, $ua, $origen ];
  $body   = new ValueRange(['values' => [ $fila ]]);
  $params = ['valueInputOption' => 'USER_ENTERED','insertDataOption' => 'INSERT_ROWS'];

  $append = $service->spreadsheets_values->append($SPREADSHEET_ID, $range, $body, $params);
  $updatedRange = $append->getUpdates() ? $append->getUpdates()->getUpdatedRange() : null;

  logf($RID, 'INFO', 'append_ok', ['updatedRange'=>$updatedRange]);

  $resp = ['ok'=>true,'message'=>'¡Gracias por suscribirte!','rid'=>$RID];
  if (wantDebug()) $resp['debug'] = ['updatedRange'=>$updatedRange,'sheetTitles'=>$sheetTitles];
  jexit($resp, 200);

} catch (GoogleServiceException $e) {
  $err = ['code'=>$e->getCode(),'message'=>$e->getMessage(),'errors'=>method_exists($e,'getErrors')?$e->getErrors():null];
  logf($RID, 'ERROR', 'google_api_error', $err);
  jexit(['ok'=>false,'message'=>'Google API error','detail'=> wantDebug() ? $err : null,'rid'=>$RID], 500);

} catch (\Throwable $e) {
  logf($RID, 'ERROR', 'unexpected', ['err'=>$e->getMessage()]);
  jexit(['ok'=>false,'message'=>'No se pudo guardar la suscripción','detail'=> wantDebug() ? $e->getMessage() : null,'rid'=>$RID], 500);
}
