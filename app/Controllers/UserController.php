<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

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

        $this->view('users/form');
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

        (new User())->create([
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password_hash' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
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

        flash('success', 'Utilisateur cree avec succes.');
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
}
