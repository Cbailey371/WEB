<?php
// Mostrar errores PHP (Desactivar en producción)
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

// Incluir la libreria PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../assets/vendor/Mailer/src/Exception.php';
require '../assets/vendor/Mailer/src/PHPMailer.php';
require '../assets/vendor/Mailer/src/SMTP.php';
require 'config.php'; // Importar configuración Gmail

$mail = new PHPMailer(true);

try {

    // Inicio (Datos del formulario)
    $email_visitor = $_POST['email'];
    $subject_visitor = $_POST['subject'];
    $message_visitor = $_POST['message'];
    $name_visitor = $_POST['name'];

    // Validación básica
    if (empty($email_visitor) || empty($message_visitor)) {
        throw new Exception("Datos incompletos.");
    }

    // Configuracion SMTP
    $mail->SMTPDebug = 0; // Debug desactivado para producción
    //$mail->Debugoutput = 'html';
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = SMTP_PORT;

    // Remitente y Destinatario
    $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
    $mail->addReplyTo($email_visitor, $name_visitor);
    $mail->addAddress(MAIL_TO_EMAIL);

    // Contenido del correo
    $mail->isHTML(true);
    $mail->Subject = "Nuevo Mensaje Web: " . $subject_visitor;
    $mail->Body = "<h3>Haz recibido un nuevo mensaje desde el sitio web.</h3>
                       <p><strong>Nombre:</strong> $name_visitor</p>
                       <p><strong>Email:</strong> $email_visitor</p>
                       <p><strong>Asunto:</strong> $subject_visitor</p>
                       <p><strong>Mensaje:</strong><br>$message_visitor</p>";

    $mail->send();
    echo 'OK'; // El JS espera recibir exactamente "OK"
} catch (Exception $e) {
    echo "Error del Servidor: " . $mail->ErrorInfo; // Mostrar el error detallado al usuario temporalmente
}



?>