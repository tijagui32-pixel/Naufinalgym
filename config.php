<?php
// Zona horaria global
date_default_timezone_set('America/El_Salvador');

// Google Sheets
// Google Sheets
define('SPREADSHEET_ID', '1tYAjX2JRtVgZFJbMa5HqOcMhW__Po3E0sfia0XMO1t4');
define('SHEET_RESERVAS', 'Reservas');
define('SHEET_CUPOS', 'Cupos');
define('SHEET_CLIENTES', 'CLIENTES'); // email | servicio | estado
define('SHEET_NEWSLETTER', 'Suscriptores de newsletter'); // ✅ newsletter


// Email
define('ADMIN_EMAIL', 'jagui061994@gmail.com'); // Correo del admin
define('FROM_EMAIL', 'jagui061994@gmail.com');  // Gmail remitente
define('FROM_NAME', 'Reservas Pilates');
define('FROM_PASSWORD', 'kkmgrsnscystsawl');    // Contraseña de aplicación Gmail

// Opcional: activar debug de correo
define('MAIL_DEBUG', true);
