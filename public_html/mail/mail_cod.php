<?php

require_once __DIR__ . '/mail_config.php';

function sendContactMail($to, $subject, $message, $replyTo)
{
    try {
        $mail = getMailer();

        $mail->addAddress($to);       // destinatar
        $mail->addReplyTo($replyTo);  // reply la utilizator

        $mail->Subject = $subject;
        $mail->Body    = $message;

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}
