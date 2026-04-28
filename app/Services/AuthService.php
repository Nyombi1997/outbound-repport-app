<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;

class AuthService
{
    public function attempt(string $email, string $password): bool
    {
        $user = (new User())->findByEmail($email);

        if (!$user || !$user['is_active'] || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        $_SESSION['user_id'] = $user['id'];

        if ($user['welcome_email_sent_at'] === null) {
            $sent = (new MailService())->sendWelcomeEmail($user['email'], $user['full_name']);
            if ($sent) {
                (new User())->markWelcomeEmailSent((int) $user['id']);
            }
        }

        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
