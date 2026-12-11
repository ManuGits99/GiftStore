<?php
require_once __DIR__ . '/../vendor/phpmailer/src/Exception.php';
require_once __DIR__ . '/../vendor/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/src/SMTP.php';

function sendStoreMail($subject, $message, $replyTo = '', $replyName = '', $recipientOverride = '')
{
    $host = getenv('GIFTSTORE_SMTP_HOST');
    $username = getenv('GIFTSTORE_SMTP_USER');
    $password = getenv('GIFTSTORE_SMTP_PASS');
    $from = getenv('GIFTSTORE_MAIL_FROM');
    $recipient = $recipientOverride !== '' ? $recipientOverride : getenv('GIFTSTORE_MAIL_TO');
    $port = (int) (getenv('GIFTSTORE_SMTP_PORT') ?: 587);
    $encryption = getenv('GIFTSTORE_SMTP_ENCRYPTION') ?: 'tls';

    if (!$host || !$username || !$password || !$from || !$recipient || !in_array($encryption, array('tls', 'ssl'), true)) {
        return false;
    }

    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->SMTPSecure = $encryption;
        $mail->Port = $port;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($from, 'Gift Store');
        $mail->addAddress($recipient);
        if ($replyTo !== '') {
            $mail->addReplyTo($replyTo, $replyName);
        }
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->send();
        return true;
    } catch (PHPMailer\PHPMailer\Exception $exception) {
        error_log('Gift Store mail delivery failed.');
        return false;
    }
}
