<?php
declare(strict_types=1);

// Cargar config y utilidades
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/utils.php';
require_once __DIR__ . '/vendor/autoload.php';

// Forzar depuración en esta prueba
if (!defined('MAIL_DEBUG')) define('MAIL_DEBUG', true);

echo "<pre>=== PRUEBA ENVÍO CORREOS ===\n";

// Datos de prueba
$adminEmail = defined('ADMIN_EMAIL') ? ADMIN_EMAIL : ($GLOBALS['ADMIN_EMAIL'] ?? '');
$fromEmail  = defined('FROM_EMAIL') ? FROM_EMAIL : ($GLOBALS['FROM_EMAIL'] ?? '');

echo "ADMIN_EMAIL: " . $adminEmail . "\n";
echo "FROM_EMAIL:  " . $fromEmail . "\n";
echo "Hora local: " . date('Y-m-d H:i:s') . "\n\n";

// 1️⃣ Probar correo al admin
echo "[1] Enviando a ADMIN...\n";
$okAdmin = enviarAdmin(
    $adminEmail,
    'Prueba Admin',
    'cliente@ejemplo.com',
    '7777-7777',
    date('Y-m-d'),
    '19:00',
    'Comentario de prueba'
);
echo $okAdmin ? "✅ Admin OK\n\n" : "❌ Admin FAIL\n\n";

// 2️⃣ Probar correo de confirmación al cliente
echo "[2] Enviando a CLIENTE...\n";
$okCliente = enviarConfirmacion(
    'cliente@ejemplo.com',
    'Cliente Prueba',
    date('Y-m-d'),
    '19:00'
);
echo $okCliente ? "✅ Cliente OK\n\n" : "❌ Cliente FAIL\n\n";

echo "=== FIN PRUEBA ===</pre>";
