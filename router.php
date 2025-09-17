<?php
// router.php — php -S (funciona igual si hay prefijo de carpeta en $uri)

// 1) Parseo básico
$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$path = __DIR__ . $uri;

// 2) Bloqueo simple (opcional) de archivos sensibles
if (in_array($uri, ['/credenciales.json','/composer.json','/composer.lock','/.env'], true)) {
  http_response_code(403); echo 'Forbidden'; exit;
}

// 3) Sirve estáticos si existen
$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$static = ['jpg','jpeg','png','gif','webp','svg','js','css','map','ico','woff','woff2','ttf','eot','txt','json'];
if ($uri !== '/' && in_array($ext, $static)) {
  if (is_file($path)) { return false; } // lo sirve php -S
  http_response_code(404); echo 'Not Found'; exit;
}

// 4) Ejecuta PHP real si existe
if ($uri !== '/' && is_file($path) && $ext === 'php') {
  require $path; return true;
}

// 5) Rutas de sucursales (compatibles con prefijo de carpeta)
// 5.1 alias: .../merliot.php → sucursal.php?s=merliot
if (preg_match('#/(merliot|escalon|terrazas|paseo-venecia|san-gabriel|centro-comercial-espiritu-santo)\.php$#i', $uri, $m)) {
  $_GET['s'] = strtolower($m[1]);
  require __DIR__ . '/sucursal.php';
  return true;
}

// 5.2 pretty URL: .../sucursal/<slug>
if (preg_match('#/sucursal/([a-z0-9-]+)/?$#i', $uri, $m)) {
  $_GET['s'] = strtolower($m[1]);
  require __DIR__ . '/sucursal.php';
  return true;
}

// 6) Front controller
require __DIR__ . '/index.php';
