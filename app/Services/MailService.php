<?php

declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class MailService
{
    public function sendWelcomeEmail(string $toEmail, string $toName, string $password): bool
    {
        $config = require dirname(__DIR__) . '/Config/mail.php';
        $mail = new PHPMailer(true);

        try {
            $safeName = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');
            $safeEmail = htmlspecialchars($toEmail, ENT_QUOTES, 'UTF-8');
            $safePassword = htmlspecialchars($password, ENT_QUOTES, 'UTF-8');
            $loginUrl = 'http://41.174.155.178/outbound-repport-app/';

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
                <p>Bonjour <strong>{$safeName}</strong>,</p>
                <p>Votre profil a ete cree. Voici vos identifiants de connexion:</p>
                <p><strong>Email:</strong> {$safeEmail}<br><strong>Mot de passe:</strong> {$safePassword}</p>
                <p><a href='{$loginUrl}'>Se connecter</a></p>
                <p>Merci,<br>L'equipe Reporting</p>
            ";
            $mail->AltBody = "Bonjour {$toName},\n\nVotre profil a ete cree.\nEmail: {$toEmail}\nMot de passe: {$password}\n\nConnexion: {$loginUrl}";

            $mail->send();
            return true;
        } catch (Exception) {
            return false;
        }
    }
}
