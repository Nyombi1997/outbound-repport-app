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
        $loginUrl = $this->loginUrl($config);
        if ($loginUrl === null) {
            return false;
        }
        $loginLink = e($loginUrl);
        $mail = new PHPMailer(true);

        try {
            $safeName = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');
            $safeEmail = htmlspecialchars($toEmail, ENT_QUOTES, 'UTF-8');
            $safePassword = htmlspecialchars($password, ENT_QUOTES, 'UTF-8');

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
                <p><a href='{$loginLink}'>Se connecter</a></p>
                <p>Merci,<br>L'equipe Reporting</p>
            ";
            $mail->AltBody = "Bonjour {$toName},\n\nVotre profil a ete cree.\nEmail: {$toEmail}\nMot de passe: {$password}\n\nConnexion: {$loginUrl}";

            $mail->send();
            return true;
        } catch (Exception) {
            return false;
        }
    }

    public function sendWorkAssignmentEmail(string $toEmail, string $toName, string $uploadedBy, string $campaign, int $rowsCount, string $sourceFile): bool
    {
        $config = require dirname(__DIR__) . '/Config/mail.php';
        $loginUrl = $this->loginUrl($config);
        if ($loginUrl === null) {
            return false;
        }
        $loginLink = e($loginUrl);
        $mail = new PHPMailer(true);

        try {
            $safeName = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');
            $safeUploader = htmlspecialchars($uploadedBy, ENT_QUOTES, 'UTF-8');
            $safeCampaign = htmlspecialchars($campaign, ENT_QUOTES, 'UTF-8');
            $safeFile = htmlspecialchars($sourceFile, ENT_QUOTES, 'UTF-8');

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
            $mail->Subject = 'Nouvelle campagne assignee';
            $mail->Body = "
                <h1 style='color:#021024;text-align:center'>Nouvelle base de travail</h1>
                <p>Bonjour <strong>{$safeName}</strong>,</p>
                <p><strong>{$safeUploader}</strong> a uploade le fichier <strong>{$safeFile}</strong> pour la campagne <strong>{$safeCampaign}</strong>.</p>
                <p>{$rowsCount} ligne(s) sont pretes. Merci de commencer la campagne et de saisir les rapports depuis la base de travail.</p>
                <p><a href='{$loginLink}'>Se connecter</a></p>
                <p>Merci,<br>L'equipe Reporting</p>
            ";
            $mail->AltBody = "Bonjour {$toName},\n\n{$uploadedBy} a uploade {$sourceFile} pour la campagne {$campaign}.\n{$rowsCount} ligne(s) sont pretes. Merci de commencer la campagne et de saisir les rapports.\n\nConnexion: {$loginUrl}";

            $mail->send();
            return true;
        } catch (Exception) {
            return false;
        }
    }
    private function loginUrl(array $config): ?string
    {
        $base = config('app.public_url');
        $url = parse_url($base);
        if (!in_array($url['scheme'] ?? '', ['http', 'https'], true) || empty($url['host'])
            || isset($url['user']) || isset($url['pass'])
            || isset($url['query']) || isset($url['fragment'])
            || $config['host'] === '' || $config['from_email'] === ''
            || $config['username'] === '' || $config['password'] === false || $config['password'] === '') {
            return null;
        }
        return $base . rtrim(config('app.base_url'), '/') . '/';
    }
}
