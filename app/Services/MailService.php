<?php

declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class MailService
{
    public function sendWelcomeEmail(string $toEmail, string $toName): bool
    {
        $config = require dirname(__DIR__) . '/Config/mail.php';
        $mail = new PHPMailer(true);

        try {
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['username'];
            $mail->Password = $config['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $config['port'];

            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($toEmail, $toName);
            $mail->isHTML(true);
            $mail->Subject = config('app.welcome_subject');
            $mail->Body = "
                <h1 style='color:#021024;text-align:center'>Bienvenue sur Outbound Reporting</h1>
                <p>Bonjour <strong>{$toName}</strong>,</p>
                <p>Votre compte est pret. Vous pouvez maintenant utiliser la plateforme pour saisir et suivre les rapports d'appels.</p>
                <p>Merci,<br>L'equipe Reporting</p>
            ";

            $mail->send();
            return true;
        } catch (Exception) {
            return false;
        }
    }
}
