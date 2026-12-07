<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lookup;
use App\Models\Report;
use App\Services\AssignmentService;
use App\Models\User;
use App\Models\WorkItem;
use App\Services\ExcelService;
use App\Services\MailService;

class WorkItemController extends Controller
{
    public function index(): void
    {
        $user = auth();
        $filters = query_filters(['agent_user_id', 'progress_status', 'campaign', 'created_from', 'created_to',
            'customer_id', 'customer_name', 'service_id', 'gpon_plan']);
        if ($user['role'] === 'agent') {
            $filters['agent_user_id'] = '';
        }
        $filters['progress_status'] = $user['role'] === 'agent' ? 'pending' : ($filters['progress_status'] ?: 'pending');
        $items = new WorkItem();
        $reports = new Report();
        $reportFilters = array_intersect_key($filters, array_flip(['agent_user_id', 'campaign']));
        $agents = (new User())->agentsVisibleFor($user);
        $staff = $user['role'] !== 'agent';
        $overview = $staff ? array_column($items->metrics($filters, $user, 'agent'), null, 'agent_id') : [];
        $reportStats = $reports->agentMetrics($reportFilters, $user);
        if ($staff) {
            foreach ($agents as $agent) {
                if ($filters['agent_user_id'] === '' || (int) $filters['agent_user_id'] === (int) $agent['id']) {
                    $overview[$agent['id']] ??= ['agent_id' => $agent['id'], 'label' => $agent['full_name'],
                        'total' => 0, 'customers' => 0, 'pending' => 0, 'completed' => 0, 'percent' => 0,
                        'campaigns' => '', 'last_assignment' => null];
                }
            }
        }
        $this->view('work_items/index', [
            'items' => $items->filter($filters, $user, list_page()),
            'metrics' => $items->metrics($filters, $user),
            'overview' => $overview,
            'reportStats' => $reportStats,
            'reportCount' => array_sum(array_column($reportStats, 'total')),
            'staff' => $staff,
            'page' => list_page(),
            'filters' => $filters,
            'users' => $agents,
            'campaigns' => (new Lookup())->reportingCampaigns($user),
        ]);
    }

    public function importForm(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('import_reports')) {
            http_response_code(403);
            exit('Accès refusé');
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
            exit('Accès refusé');
        }

        $assignedUserId = (int) ($_POST['assigned_user_id'] ?? 0);
        $campaign = trim($_POST['campaign'] ?? '');
        if ($assignedUserId <= 0 || $campaign === '' || empty($_FILES['excel_file']['tmp_name'])) {
            flash('error', 'Choisissez une campagne, un agent et un fichier Excel.');
            $this->redirect('/work-items/import');
        }

        $sourceFile = $_FILES['excel_file']['name'] ?? '';
        $result = (new ExcelService())->importWorkItems(
            $_FILES['excel_file']['tmp_name'],
            $assignedUserId,
            (int) auth()['id'],
            $campaign,
            $sourceFile,
            ($_POST['transfer'] ?? '') === '1'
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
            exit('Accès refusé');
        }

        (new ExcelService())->exportWorkTemplate();
    }

    public function transfer(): void
    {
        $user = auth();
        if (!in_array($user['role'], ['admin', 'super_user'], true)) {
            http_response_code(403);
            exit('Accès refusé');
        }
        verify_csrf();
        $items = new WorkItem();
        $service = new AssignmentService();
        $agent = (int) ($_POST['assigned_user_id'] ?? 0);
        $selection = $_POST['item_ids'] ?? [];
        $count = 0;
        $errors = [];
        foreach (is_array($selection) ? array_unique(array_filter($selection, 'is_string')) : [] as $id) {
            try {
                $item = $items->find((int) $id, $user, true);
                if (!$item || empty($item['central_customer_id'])) {
                    throw new \DomainException('Tâche indisponible ou sans identifiant client.');
                }
                $service->validateAgent($agent);
                $count += (int) $service->assign($item['customer_id'], $agent, $item['campaign'], (int) $user['id'], true, null, (int) $id);
            } catch (\DomainException $exception) {
                $errors[] = $exception->getMessage();
            }
        }
        flash('success', $count . ' tâche(s) réaffectée(s).');
        if ($errors) {
            flash('error', implode(' ', array_slice($errors, 0, 5)));
        }
        $filters = query_filters(['agent_user_id', 'progress_status', 'campaign', 'created_from', 'created_to',
            'customer_id', 'customer_name', 'service_id', 'gpon_plan']);
        $this->redirect('/work-items?' . http_build_query($filters + ['page' => list_page()]));
    }
}
