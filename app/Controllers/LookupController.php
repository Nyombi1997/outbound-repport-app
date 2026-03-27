<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lookup;

class LookupController extends Controller
{
    public function index(): void
    {
        if (auth()['role'] !== 'super_user' || !can('manage_lookups')) {
            http_response_code(403);
            exit('Acces reserve au super utilisateur');
        }

        $lookup = new Lookup();
        $this->view('dashboard/lookups', [
            'callStatuses' => $lookup->all('call_status'),
            'reasonCategories' => $lookup->all('reason_category'),
            'reasonTypes' => $lookup->all('reason_type'),
        ]);
    }

    public function store(): void
    {
        verify_csrf();
        if (auth()['role'] !== 'super_user' || !can('manage_lookups')) {
            http_response_code(403);
            exit('Acces reserve au super utilisateur');
        }
        (new Lookup())->create(trim($_POST['type'] ?? ''), trim($_POST['value'] ?? ''), trim($_POST['parent_value'] ?? '') ?: null);
        flash('success', 'Element ajoute.');
        $this->redirect('/lookups');
    }

    public function update(): void
    {
        verify_csrf();
        if (auth()['role'] !== 'super_user' || !can('manage_lookups')) {
            http_response_code(403);
            exit('Acces reserve au super utilisateur');
        }
        (new Lookup())->update((int) ($_POST['id'] ?? 0), trim($_POST['value'] ?? ''), trim($_POST['parent_value'] ?? '') ?: null);
        flash('success', 'Element mis a jour.');
        $this->redirect('/lookups');
    }
}
