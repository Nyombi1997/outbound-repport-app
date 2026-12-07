<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        $user = auth();
        if ($user) {
            $this->redirect($user['role'] === 'agent' ? '/work-items' : '/dashboard');
        }

        $this->view('auth/login');
    }

    public function login(): void
    {
        verify_csrf();
        set_old($_POST);

        $ok = (new AuthService())->attempt(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
        if (!$ok) {
            flash('error', 'Adresse e-mail ou mot de passe invalide.');
            $this->redirect('/login');
        }

        clear_old();
        flash('success', 'Connexion réussie.');
        flash('success_timer', 500);

        $user = auth();
        $this->redirect(($user['role'] ?? '') === 'agent' ? '/work-items' : '/dashboard');
    }

    public function logout(): void
    {
        (new AuthService())->logout();
        session_start();
        flash('success', 'Vous êtes déconnecté.');
        $this->redirect('/login');
    }
}
