<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/psr_log_stub.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';
require_once __DIR__ . '/phpmailer/Exception.php';

/**
 * Crée une instance PHPMailer configurée
 */
function creerMailer(): PHPMailer
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USERNAME;
        $mail->Password   = MAIL_PASSWORD;
        $mail->SMTPSecure = (defined('MAIL_SECURE') && MAIL_SECURE) ? MAIL_SECURE : 'tls';
        $mail->Port       = MAIL_PORT;
        
        $mail->CharSet = 'UTF-8';

    // Expéditeur
    $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);

    // Au cas où certains serveurs exigent
    $mail->addReplyTo(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);

    return $mail;
}

/**
 * Envoie un email HTML simple
 */
function envoyerEmail(string $to, string $subject, string $body): bool
{
    $mail = creerMailer();

    try {
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        // Version texte brut pour anti-spam
        $mail->AltBody = strip_tags($body);

        return $mail->send();
    } catch (Exception $e) {
        error_log("Erreur email : {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Envoie email HTML + pièces jointes
 */
function envoyerEmailAvecPieces(string $to, string $subject, string $body, array $pieces = []): bool
{
    $mail = creerMailer();

    try {
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        foreach ($pieces as $p) {
            $filename = $p['filename'] ?? 'piece.dat';
            $content  = $p['content']  ?? '';
            $mime     = $p['mime']     ?? 'application/octet-stream';

            if ($content !== '') {
                $mail->addStringAttachment($content, $filename, 'base64', $mime);
            }
        }

        return $mail->send();
    } catch (Exception $e) {
        error_log("Erreur email (pieces) : {$mail->ErrorInfo}");
        return false;
    }
}
