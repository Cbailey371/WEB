<?php
// Configuración de Servidor de Correo (SMTP)
// Renombra este archivo a config.php y coloca tus credenciales reales.

// Credenciales de Gmail (App Password)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587); // TLS
define('SMTP_USER', 'tu_correo@gmail.com');
define('SMTP_PASS', 'tu_contraseña_de_aplicacion');

// Configuración de direcciones
define('MAIL_FROM_EMAIL', 'tu_correo@gmail.com');
define('MAIL_FROM_NAME', 'CBTECH Website Form');
define('MAIL_TO_EMAIL', 'ventas@cbtechpty.com');
?>