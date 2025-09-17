<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* =========================================================
   Helpers básicos y validadores
   ========================================================= */
if (!function_exists('h')) {
  function h($str): string { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('safeLine')) {
  function safeLine(string $s, int $max = 2000): string {
    $s = str_replace(["\r", "\n"], ' ', trim($s));
    if ($max > 0 && strlen($s) > $max) $s = substr($s, 0, $max);
    return $s;
  }
}
if (!function_exists('normEmail')) {
  function normEmail(string $e): string { return strtolower(trim($e)); }
}
if (!function_exists('isValidDate')) {
  function isValidDate(string $d): bool { return (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $d); }
}
if (!function_exists('isValidTime')) {
  function isValidTime(string $t): bool { return (bool)preg_match('/^\d{2}:\d{2}$/', $t); }
}

/* =========================================================
   Normalizadores tolerantes (Excel/Sheets y formatos locales)
   ========================================================= */
if (!function_exists('normalizeDate')) {
  /** Acepta: 2025-08-15, 15/08/2025, 15-08-2025, 7/5/25 y serial numérico de Sheets */
  function normalizeDate($val): ?string {
    $val = trim((string)$val);
    if ($val === '') return null;
    if (is_numeric($val)) { // Serial Excel/Sheets: días desde 1899-12-30
      $base = new DateTime('1899-12-30');
      $base->modify('+' . intval($val) . ' days');
      return $base->format('Y-m-d');
    }
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) return $val;
    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})$/', $val, $m)) {
      $d=(int)$m[1]; $mth=(int)$m[2]; $y=(int)$m[3];
      if ($y < 100) $y += 2000;
      return sprintf('%04d-%02d-%02d', $y, $mth, $d);
    }
    $ts = strtotime($val);
    return $ts ? date('Y-m-d', $ts) : null;
  }
}
if (!function_exists('normalizeTime')) {
  /** Acepta: 07:00, 07:00:00, 7:00, 7:00 AM/PM */
  function normalizeTime($val): ?string {
    $val = trim((string)$val);
    if ($val === '') return null;
    if (preg_match('/^\d{2}:\d{2}$/', $val)) return $val;
    if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $val)) return substr($val, 0, 5);
    if (preg_match('/^(\d{1,2}):(\d{2})\s*([ap]\.?m\.?|AM|PM)$/i', $val, $m)) {
      $h=(int)$m[1]; $min=(int)$m[2]; $ampm=strtolower($m[3]);
      if ($ampm[0]==='p' && $h<12) $h+=12;
      if ($ampm[0]==='a' && $h===12) $h=0;
      return sprintf('%02d:%02d', $h, $min);
    }
    if (preg_match('/^(\d{1,2}):(\d{2})$/', $val, $m)) {
      return sprintf('%02d:%02d', (int)$m[1], (int)$m[2]);
    }
    $ts = strtotime($val);
    return $ts ? date('H:i', $ts) : null;
  }
}

/* =========================================================
   Google Sheets (firmas compatibles con PRD)
   ========================================================= */

/**
 * Lee CUPOS: A:C = fecha | hora | maximo
 * Devuelve: ['fecha|hora' => ['fecha','hora','maximo','actuales'=>0], ...]
 */
if (!function_exists('getAvailableSlots')) {
  function getAvailableSlots($service, $spreadsheetId, $sheetName) {
    $range = $sheetName . '!A2:C';
    try {
      $response = $service->spreadsheets_values->get($spreadsheetId, $range);
      $values = $response->getValues() ?? [];
    } catch (\Throwable $e) {
      if (defined('MAIL_DEBUG') && MAIL_DEBUG) error_log('[SHEETS] getAvailableSlots: '.$e->getMessage());
      $values = [];
    }

    $slots = [];
    foreach ($values as $row) {
      if (count($row) < 3) continue;
      $fecha = normalizeDate($row[0] ?? '');
      $hora  = normalizeTime($row[1] ?? '');
      $max   = (int)($row[2] ?? 0);
      if (!$fecha || !$hora || $max <= 0) continue;
      $clave = "$fecha|$hora";
      $slots[$clave] = ['fecha'=>$fecha,'hora'=>$hora,'maximo'=>$max,'actuales'=>0];
    }
    return $slots;
  }
}

/**
 * Soporta leer RESERVAS en:
 *  - A:G = ts | nombre | email | tel | fecha | hora | comentarios
 *  - A:F = nombre | email | tel | fecha | hora | comentarios
 */
if (!function_exists('getReservas')) {
  function getReservas($service, $spreadsheetId, $sheetName) {
    $range = $sheetName . '!A2:G';
    try {
      $response = $service->spreadsheets_values->get($spreadsheetId, $range);
      $values = $response->getValues() ?? [];
    } catch (\Throwable $e) {
      if (defined('MAIL_DEBUG') && MAIL_DEBUG) error_log('[SHEETS] getReservas: '.$e->getMessage());
      $values = [];
    }

    $reservas = [];
    foreach ($values as $row) {
      if (!$row) continue;

      $col0 = trim((string)($row[0] ?? ''));
      $hasTs = (bool)preg_match('/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2}$/', $col0);

      if ($hasTs) {
        $nombre      = safeLine((string)($row[1] ?? ''), 100);
        $email       = normEmail((string)($row[2] ?? ''));
        $telefono    = safeLine((string)($row[3] ?? ''), 20);
        $fecha       = normalizeDate($row[4] ?? '');
        $hora        = normalizeTime($row[5] ?? '');
        $comentarios = safeLine((string)($row[6] ?? ''), 1000);
      } else {
        if (count($row) < 5) continue;
        $nombre      = safeLine((string)($row[0] ?? ''), 100);
        $email       = normEmail((string)($row[1] ?? ''));
        $telefono    = safeLine((string)($row[2] ?? ''), 20);
        $fecha       = normalizeDate($row[3] ?? '');
        $hora        = normalizeTime($row[4] ?? '');
        $comentarios = safeLine((string)($row[5] ?? ''), 1000);
      }

      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) continue;
      if (!$fecha || !$hora) continue;

      $reservas[] = [
        'nombre'      => $nombre,
        'email'       => $email,
        'telefono'    => $telefono,
        'fecha'       => $fecha,
        'hora'        => $hora,
        'comentarios' => $comentarios ?? '',
      ];
    }
    return $reservas;
  }
}

/* =========================================================
   Email (PHPMailer) — soporte constantes y variables PRD
   ========================================================= */

if (!function_exists('_resolveMailConfig')) {
  function _resolveMailConfig(): array {
    // Compat PRD (variables) y QA/PROD (constantes)
    $fromEmail = $GLOBALS['FROM_EMAIL']    ?? (defined('FROM_EMAIL') ? FROM_EMAIL : null);
    $fromPass  = $GLOBALS['FROM_PASSWORD'] ?? (defined('SMTP_PASSWORD') ? SMTP_PASSWORD : (defined('FROM_PASSWORD') ? FROM_PASSWORD : null));
    $fromName  = $GLOBALS['FROM_NAME']     ?? (defined('FROM_NAME') ? FROM_NAME : 'Reservas');

    $smtpHost  = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
    $smtpPort  = defined('SMTP_PORT') ? (int)SMTP_PORT : 587;
    $smtpSec   = defined('SMTP_SECURE') ? strtolower(SMTP_SECURE) : 'tls';
    $smtpUser  = defined('SMTP_USERNAME') ? SMTP_USERNAME : ($fromEmail ?? '');

    return [
      'host'     => $smtpHost,
      'port'     => $smtpPort,
      'secure'   => $smtpSec,
      'username' => $smtpUser,
      'password' => $fromPass,
      'from'     => $fromEmail ?: $smtpUser,
      'fromName' => $fromName ?: 'Reservas',
    ];
  }
}

if (!function_exists('makeMailer')) {
  function makeMailer(): PHPMailer {
    $cfg = _resolveMailConfig();

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = $cfg['host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $cfg['username'];
    $mail->Password   = $cfg['password'];
    $mail->SMTPSecure = ($cfg['secure'] === 'ssl') ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $cfg['port'];

    // Debug opcional (solo QA)
    if (defined('MAIL_DEBUG') && MAIL_DEBUG) {
      $mail->SMTPDebug = 2; // client + server
      $mail->Debugoutput = static function ($str) { error_log('[MAIL] '.$str); };
      // Relaja verificación de certificados en local (quitar en PROD si tienes CA bundle)
      $mail->SMTPOptions = ['ssl' => ['verify_peer'=>false,'verify_peer_name'=>false,'allow_self_signed'=>true]];
    }

    $mail->setFrom($cfg['from'], $cfg['fromName']);
    $mail->CharSet       = 'UTF-8';
    $mail->Timeout       = 15;
    $mail->SMTPKeepAlive = false;
    $mail->isHTML(false);
    $mail->SMTPAutoTLS   = true;

    return $mail;
  }
}

/**
 * Envía confirmación al cliente — retorna bool
 */
if (!function_exists('enviarConfirmacion')) {
  function enviarConfirmacion(string $destino, string $nombre, string $fecha, string $hora): bool {
    $destino = normEmail($destino);
    if (!filter_var($destino, FILTER_VALIDATE_EMAIL)) return false;

    $nombre = safeLine($nombre, 100);
    $fecha  = safeLine($fecha, 10);
    $hora   = safeLine($hora, 5);

    try {
      $mail = makeMailer();
      $cfg  = _resolveMailConfig();
      if (!empty($cfg['from'])) $mail->addReplyTo($cfg['from'], $cfg['fromName']);
      $mail->addAddress($destino, $nombre);
      $mail->Subject = 'Confirmación de Reserva - Pilates';
      $mail->Body    = "Hola {$nombre},\n\nTu reserva ha sido registrada:\n- Fecha: {$fecha}\n- Hora: {$hora}\n\n¡Gracias por reservar!";
      $ok = $mail->send();
      if ((defined('MAIL_DEBUG') && MAIL_DEBUG) && !$ok) error_log('[MAIL ERROR - Confirmación] '.$mail->ErrorInfo);
      return $ok;
    } catch (Exception $e) {
      if (defined('MAIL_DEBUG') && MAIL_DEBUG) error_log('[MAIL EXCEPTION - Confirmación] '.$e->getMessage());
      return false;
    }
  }
}

/**
 * Envía notificación al admin — retorna bool
 */
if (!function_exists('enviarAdmin')) {
  function enviarAdmin(string $adminEmail, string $nombre, string $email, string $telefono, string $fecha, string $hora, string $comentarios): bool {
    $adminEmail = normEmail($adminEmail);
    if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) return false;

    $nombre      = safeLine($nombre, 100);
    $email       = normEmail($email);
    $telefono    = safeLine($telefono, 20);
    $fecha       = safeLine($fecha, 10);
    $hora        = safeLine($hora, 5);
    $comentarios = safeLine($comentarios, 1000);

    try {
      $mail = makeMailer();
      if (filter_var($email, FILTER_VALIDATE_EMAIL)) $mail->addReplyTo($email, $nombre);
      $mail->addAddress($adminEmail);
      $mail->Subject = 'Nueva reserva registrada';
      $mail->Body    = "Nueva reserva:\nNombre: {$nombre}\nEmail: {$email}\nTeléfono: {$telefono}\nFecha: {$fecha}\nHora: {$hora}\nComentarios: {$comentarios}\n";
      $ok = $mail->send();
      if ((defined('MAIL_DEBUG') && MAIL_DEBUG) && !$ok) error_log('[MAIL ERROR - Admin] '.$mail->ErrorInfo);
      return $ok;
    } catch (Exception $e) {
      if (defined('MAIL_DEBUG') && MAIL_DEBUG) error_log('[MAIL EXCEPTION - Admin] '.$e->getMessage());
      return false;
    }
  }
}
