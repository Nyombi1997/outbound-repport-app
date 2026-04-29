<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lookup;
use App\Models\User;
use App\Models\WorkItem;
use App\Services\ExcelService;

class WorkItemController extends Controller
{
    public function index(): void
    {
        $user = auth();
        if ($user['role'] === 'agent' && !can('create_reports')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $filters = [
            'agent_user_id' => $_GET['agent_user_id'] ?? '',
            'progress_status' => $_GET['progress_status'] ?? '',
            'campaign' => $_GET['campaign'] ?? '',
        ];

        $this->view('work_items/index', [
            'items' => (new WorkItem())->filter($filters, $user),
            'filters' => $filters,
            'users' => (new User())->agentsVisibleFor($user),
            'campaigns' => (new Lookup())->all('campaign'),
        ]);
    }

    public function importForm(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('import_reports')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $this->view('work_items/import', [
            'users' => (new User())->agentsVisibleFor(auth()),
            'campaigns' => (new Lookup())->all('campaign'),
        ]);
    }

    public function import(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('import_reports')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $assignedUserId = (int) ($_POST['assigned_user_id'] ?? 0);
        $campaign = trim($_POST['campaign'] ?? '');
        if ($assignedUserId <= 0 || $campaign === '' || empty($_FILES['excel_file']['tmp_name'])) {
            flash('error', 'Choisis une campagne, un agent et un fichier Excel.');
            $this->redirect('/work-items/import');
        }

        $result = (new ExcelService())->importWorkItems(
            $_FILES['excel_file']['tmp_name'],
            $assignedUserId,
            (int) auth()['id'],
            $campaign,
            $_FILES['excel_file']['name'] ?? ''
        );
        flash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect($result['success'] ? '/work-items' : '/work-items/import');
    }

    public function template(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('import_reports')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        (new ExcelService())->exportWorkTemplate();
    }
}
