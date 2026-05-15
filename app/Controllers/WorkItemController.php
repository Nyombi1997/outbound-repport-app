<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lookup;
use App\Models\User;
use App\Models\WorkItem;
use App\Services\ExcelService;
use App\Services\MailService;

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
            'created_from' => $_GET['created_from'] ?? '',
            'created_to' => $_GET['created_to'] ?? '',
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

        $sourceFile = $_FILES['excel_file']['name'] ?? '';
        $result = (new ExcelService())->importWorkItems(
            $_FILES['excel_file']['tmp_name'],
            $assignedUserId,
            (int) auth()['id'],
            $campaign,
            $sourceFile
        );
        if ($result['success']) {
            $agent = (new User())->findById($assignedUserId);
            if ($agent && !empty($agent['email'])) {
                (new MailService())->sendWorkAssignmentEmail(
                    $agent['email'],
                    $agent['full_name'],
                    auth()['full_name'],
                    $campaign,
                    (int) ($result['count'] ?? 0),
                    $sourceFile
                );
            }
        }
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

    public function delete(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true)) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $deleted = (new WorkItem())->deleteOneWithReports((int) ($_POST['id'] ?? 0), auth());
        flash($deleted > 0 ? 'success' : 'error', $deleted > 0 ? 'Entree et rapport lie supprimes.' : 'Entree introuvable.');
        $this->redirect('/work-items');
    }

    public function deleteFiltered(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true)) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $filters = [
            'agent_user_id' => $_POST['agent_user_id'] ?? '',
            'progress_status' => $_POST['progress_status'] ?? '',
            'campaign' => $_POST['campaign'] ?? '',
            'created_from' => $_POST['created_from'] ?? '',
            'created_to' => $_POST['created_to'] ?? '',
        ];

        $deleted = (new WorkItem())->deleteFilteredWithReports($filters, auth());
        flash('success', $deleted . ' entree(s) et rapports lies supprimes.');
        $this->redirect('/work-items');
    }
}
