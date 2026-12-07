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
            exit('Accès refusé');
        }

        $search = query_filters(['search'])['search'];
        $users = (new User())->allVisibleFor(auth());
        if ($search !== '') {
            $users = array_filter($users, static fn (array $row): bool => mb_stripos($row['full_name'] . ' ' . $row['email'], $search) !== false);
        }

        $this->view('users/index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Accès refusé');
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
        if (!in_array($currentUser['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Accès refusé');
        }
        $role = $_POST['role'] ?? 'agent';

        if ($currentUser['role'] === 'admin' && $role !== 'agent') {
            http_response_code(403);
            exit('Un admin ne peut créer que des utilisateurs simples');
        }

        if ($currentUser['role'] === 'super_user' && !in_array($role, ['admin', 'agent'], true)) {
            http_response_code(403);
            exit('Rôle non autorisé');
        }

        $password = trim($_POST['password'] ?? '');
        if ($password === '' || isset($_POST['generate_password'])) {
            $password = $this->generatePassword();
        }

        $userModel = new User();
        try {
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
                    'edit_customer_start_date' => $role === 'admin' && isset($_POST['permissions']['edit_customer_start_date']),
                ],
            ]);
        } catch (\DomainException $exception) {
            flash('error', $exception->getMessage());
            $this->redirect('/users/create');
        }

        $sent = (new MailService())->sendWelcomeEmail(User::normalizeEmail($_POST['email'] ?? ''), trim($_POST['full_name'] ?? ''), $password);
        if ($sent) {
            $userModel->markWelcomeEmailSent($userId);
            flash('success', 'Utilisateur créé et e-mail envoyé.');
        } else {
            flash('error', 'Utilisateur créé. L’envoi de l’e-mail a échoué.');
        }

        $this->redirect('/users');
    }

    public function edit(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Accès refusé');
        }

        $user = (new User())->findById((int) ($_GET['id'] ?? 0));
        if (!$user || !$this->canEditUser($user)) {
            http_response_code(403);
            exit('Modification non autorisée');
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
            exit('Accès refusé');
        }

        $userModel = new User();
        $user = $userModel->findById((int) ($_POST['user_id'] ?? 0));
        if (!$user || !$this->canEditUser($user)) {
            http_response_code(403);
            exit('Modification non autorisée');
        }

        $role = $_POST['role'] ?? $user['role'];
        if (auth()['role'] === 'admin' && $role !== 'agent') {
            http_response_code(403);
            exit('Un admin ne peut modifier que des utilisateurs simples');
        }

        if (auth()['role'] === 'super_user' && !in_array($role, ['admin', 'agent'], true)) {
            http_response_code(403);
            exit('Rôle non autorisé');
        }

        $password = trim($_POST['password'] ?? '');
        try {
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
                    'edit_customer_start_date' => $role === 'admin' && isset($_POST['permissions']['edit_customer_start_date']),
                ],
            ]);
        } catch (\DomainException $exception) {
            flash('error', $exception->getMessage());
            $this->redirect('/users/edit?id=' . $user['id']);
        }

        flash('success', 'Utilisateur mis à jour.');
        $this->redirect('/users');
    }

    public function delete(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('manage_users')) {
            http_response_code(403);
            exit('Accès refusé');
        }

        $currentUser = auth();
        $userId = (int) ($_POST['user_id'] ?? 0);
        $user = (new User())->findById($userId);

        if (!$user || $userId === (int) $currentUser['id']) {
            http_response_code(403);
            exit('Suppression non autorisée');
        }

        if ($user['role'] === 'super_user' || ($currentUser['role'] === 'admin' && $user['role'] !== 'agent')) {
            http_response_code(403);
            exit('Suppression non autorisée pour ce role');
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
            exit('Accès refusé');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $model = new User();
        $user = $model->findById($userId);
        if (!$user || !$this->canEditUser($user)) {
            http_response_code(403);
            exit('Modification non autorisée');
        }
        $model->syncPermissions($userId, [
            'view_dashboard' => isset($_POST['permissions']['view_dashboard']),
            'view_reports' => isset($_POST['permissions']['view_reports']),
            'create_reports' => isset($_POST['permissions']['create_reports']),
            'edit_reports' => isset($_POST['permissions']['edit_reports']),
            'export_reports' => isset($_POST['permissions']['export_reports']),
            'edit_customer_start_date' => $user['role'] === 'admin' && ($user['permissions']['edit_customer_start_date'] ?? true),
        ]);

        flash('success', 'Permissions mises à jour.');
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
