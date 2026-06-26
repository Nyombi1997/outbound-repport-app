<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Services\MailService;

class UserController extends Controller
{
    public function index(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $this->view('users/index', [
            'users' => (new User())->allVisibleFor(auth()),
        ]);
    }

    public function create(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $this->view('users/form', [
            'mode' => 'create',
            'user' => null,
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        $currentUser = auth();
        $role = $_POST['role'] ?? 'agent';

        if ($currentUser['role'] === 'admin' && $role !== 'agent') {
            http_response_code(403);
            exit('Un admin ne peut creer que des utilisateurs simples');
        }

        if ($currentUser['role'] === 'super_user' && !in_array($role, ['admin', 'agent'], true)) {
            http_response_code(403);
            exit('Role non autorise');
        }

        $password = trim($_POST['password'] ?? '');
        if ($password === '' || isset($_POST['generate_password'])) {
            $password = $this->generatePassword();
        }

        $userModel = new User();
        $userId = $userModel->create([
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'welcome_email_sent_at' => null,
            'permissions' => [
                'view_dashboard' => isset($_POST['permissions']['view_dashboard']),
                'view_reports' => isset($_POST['permissions']['view_reports']),
                'create_reports' => isset($_POST['permissions']['create_reports']),
                'edit_reports' => isset($_POST['permissions']['edit_reports']),
                'export_reports' => isset($_POST['permissions']['export_reports']),
            ],
        ]);

        $sent = (new MailService())->sendWelcomeEmail(trim($_POST['email'] ?? ''), trim($_POST['full_name'] ?? ''), $password);
        if ($sent) {
            $userModel->markWelcomeEmailSent($userId);
            flash('success', 'Utilisateur cree et email envoye avec succes.');
        } else {
            flash('error', 'Utilisateur cree, mais email non envoye.');
        }

        $this->redirect('/users');
    }

    public function edit(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $user = (new User())->findById((int) ($_GET['id'] ?? 0));
        if (!$user || !$this->canEditUser($user)) {
            http_response_code(403);
            exit('Modification non autorisee');
        }

        $this->view('users/form', [
            'mode' => 'edit',
            'user' => $user,
        ]);
    }

    public function update(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $userModel = new User();
        $user = $userModel->findById((int) ($_POST['user_id'] ?? 0));
        if (!$user || !$this->canEditUser($user)) {
            http_response_code(403);
            exit('Modification non autorisee');
        }

        $role = $_POST['role'] ?? $user['role'];
        if (auth()['role'] === 'admin' && $role !== 'agent') {
            http_response_code(403);
            exit('Un admin ne peut modifier que des utilisateurs simples');
        }

        if (auth()['role'] === 'super_user' && !in_array($role, ['admin', 'agent'], true)) {
            http_response_code(403);
            exit('Role non autorise');
        }

        $password = trim($_POST['password'] ?? '');
        $userModel->updateUser((int) $user['id'], [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password_hash' => $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : '',
            'role' => $role,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'permissions' => [
                'view_dashboard' => isset($_POST['permissions']['view_dashboard']),
                'view_reports' => isset($_POST['permissions']['view_reports']),
                'create_reports' => isset($_POST['permissions']['create_reports']),
                'edit_reports' => isset($_POST['permissions']['edit_reports']),
                'export_reports' => isset($_POST['permissions']['export_reports']),
            ],
        ]);

        flash('success', 'Utilisateur mis a jour.');
        $this->redirect('/users');
    }

    public function delete(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $currentUser = auth();
        $userId = (int) ($_POST['user_id'] ?? 0);
        $user = (new User())->findById($userId);

        if (!$user || $userId === (int) $currentUser['id']) {
            http_response_code(403);
            exit('Suppression non autorisee');
        }

        if ($user['role'] === 'super_user' || ($currentUser['role'] === 'admin' && $user['role'] !== 'agent')) {
            http_response_code(403);
            exit('Suppression non autorisee pour ce role');
        }

        (new User())->softDelete($userId);
        flash('success', 'Utilisateur supprime sans perdre ses rapports.');
        $this->redirect('/users');
    }

    public function updatePermissions(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        (new User())->syncPermissions($userId, [
            'view_dashboard' => isset($_POST['permissions']['view_dashboard']),
            'view_reports' => isset($_POST['permissions']['view_reports']),
            'create_reports' => isset($_POST['permissions']['create_reports']),
            'edit_reports' => isset($_POST['permissions']['edit_reports']),
            'export_reports' => isset($_POST['permissions']['export_reports']),
        ]);

        flash('success', 'Permissions mises a jour.');
        $this->redirect('/users');
    }

    private function canEditUser(array $user): bool
    {
        $currentUser = auth();

        if ($user['role'] === 'super_user') {
            return false;
        }

        if ($currentUser['role'] === 'admin') {
            return $user['role'] === 'agent';
        }

        return $currentUser['role'] === 'super_user';
    }

    private function generatePassword(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@$';
        $password = '';
        for ($i = 0; $i < 12; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $password;
    }
}
