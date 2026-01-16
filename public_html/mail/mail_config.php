<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/Exception.php';
require_once __DIR__ . '/PHPMailer.php';
require_once __DIR__ . '/SMTP.php';

function getMailer()
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'mail.edumitru.daw.ssmr.ro';          // server SMTP
    $mail->SMTPAuth   = true;
    $mail->Username   = 'proiect@edumitru.daw.ssmr.ro';  
    $mail->Password   = 'proiect';    
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('proiect@edumitru.daw.ssmr.ro', 'Festival App');
    $mail->CharSet = 'UTF-8';
    $mail->isHTML(false);

    return $mail;
}
