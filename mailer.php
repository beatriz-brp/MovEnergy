<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/vendor/autoload.php";

$mail = new PHPMailer(true);

// Descomentar para debug
// $mail->SMTPDebug = SMTP::DEBUG_SERVER;

$mail->isSMTP();
$mail->SMTPAuth = true;

// ===== CONFIGURAR COM SEUS DADOS DE EMAIL =====
$mail->Host = "smtp.gmail.com";  // ou smtp.seudominio.com
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
$mail->Username = "movenergy6@gmail.com";  // Seu email
$mail->Password = "sjtr egpz snqn mxjy";  // Senha de app do Gmail

// Configurar para enviar HTML
$mail->isHtml(true);
$mail->CharSet = 'UTF-8';

return $mail;
?>