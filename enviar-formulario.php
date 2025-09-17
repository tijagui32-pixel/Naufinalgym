<?php
// enviar-formulario.php — PHPMailer + SMTP Gmail con App Password

declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
  exit;
}

// Honeypot anti-spam
if (!empty($_POST['website'])) {
  echo json_encode(['ok' => true]);
  exit;
}

// CSRF
$csrf = $_POST['csrf_token'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
  http_response_code(403);
  echo json_encode(['ok' => false, 'error' => 'CSRF inválido']);
  exit;
}

// Datos del formulario
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $phone === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Datos inválidos']);
  exit;
}

// 📧 Configuración Gmail
$gmailUser     = 'jagui061994@gmail.com';   // Tu Gmail
$gmailPassword = 'ypuvwdljscttiuly';        // App Password (sin espacios)
$destinatario  = 'jagui061994@gmail.com';   // Destino

require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
  $mail = new PHPMailer(true);

  // SMTP Gmail
  $mail->isSMTP();
  $mail->Host       = 'smtp.gmail.com';
  $mail->SMTPAuth   = true;
  $mail->Username   = $gmailUser;
  $mail->Password   = $gmailPassword;
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port       = 587;

  // Remitente y destinatario
  $mail->setFrom($gmailUser, 'Nautiluss Gym');
  $mail->addAddress($destinatario);
  $mail->addReplyTo($email, $name);

  // Contenido
  $mail->isHTML(false);
  $mail->Subject = 'Nuevo contacto desde la web - Nautiluss Gym';
  $mail->Body    = "Has recibido un nuevo mensaje:\n\n"
                 . "Nombre: {$name}\n"
                 . "Email: {$email}\n"
                 . "Teléfono: {$phone}\n\n"
                 . "Mensaje:\n{$message}\n\n"
                 . "----\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? 'N/A');

  $mail->send();

  echo json_encode(['ok' => true]);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Error al enviar el correo: ' . $mail->ErrorInfo]);
}
