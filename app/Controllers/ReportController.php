<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lookup;
use App\Models\Report;
use App\Models\User;
use App\Models\WorkItem;
use App\Services\ExcelService;

class ReportController extends Controller
{
    public function index(): void
    {
        if (!can('view_reports')) {
            http_response_code(403);
            exit('Acces rapports desactive pour cet utilisateur');
        }

        $user = auth();
        $filters = [
            'year' => $_GET['year'] ?? '',
            'month' => $_GET['month'] ?? '',
            'call_date' => $_GET['call_date'] ?? '',
            'agent_user_id' => $_GET['agent_user_id'] ?? '',
            'campaign' => $_GET['campaign'] ?? '',
        ];

        $lookup = new Lookup();
        $this->view('reports/index', [
            'reports' => (new Report())->filter($filters, $user),
            'filters' => $filters,
            'users' => (new User())->allVisibleFor($user),
            'campaigns' => $lookup->all('campaign'),
        ]);
    }

    public function create(): void
    {
        if (auth()['role'] !== 'agent' || !can('create_reports')) {
            http_response_code(403);
            exit('Acces reserve aux utilisateurs simples');
        }

        $lookup = new Lookup();
        $workItem = !empty($_GET['work_item_id']) ? (new WorkItem())->find((int) $_GET['work_item_id']) : null;
        if ($workItem && (int) $workItem['assigned_user_id'] !== (int) auth()['id']) {
            http_response_code(404);
            exit('Base introuvable');
        }

        $this->view('reports/form', [
            'report' => null,
            'workItem' => $workItem,
            'callStatuses' => $lookup->all('call_status'),
            'reasonCategories' => $lookup->all('reason_category'),
            'reasonTypes' => $lookup->groupedReasonTypes(),
            'campaigns' => $lookup->all('campaign'),
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        if (auth()['role'] !== 'agent' || !can('create_reports')) {
            http_response_code(403);
            exit('Acces reserve aux utilisateurs simples');
        }

        $payload = $this->reportPayload();
        $payload['agent_user_id'] = auth()['id'];
        $payload['source'] = 'manual';
        if (!empty($_POST['work_item_id'])) {
            $payload['work_item_id'] = (int) $_POST['work_item_id'];
        }

        (new Report())->create($payload);
        if (!empty($payload['work_item_id'])) {
            (new WorkItem())->markCompleted((int) $payload['work_item_id']);
        }

        flash('success', 'Rapport enregistre avec succes.');
        $this->redirect('/reports');
    }

    public function edit(): void
    {
        $report = (new Report())->find((int) ($_GET['id'] ?? 0));
        $user = auth();

        if (!$report || ($user['role'] === 'agent' && ((int) $report['agent_user_id'] !== (int) $user['id'] || !can('edit_reports')))) {
            http_response_code(404);
            exit('Rapport introuvable');
        }

        $lookup = new Lookup();
        $this->view('reports/form', [
            'report' => $report,
            'workItem' => null,
            'callStatuses' => $lookup->all('call_status'),
            'reasonCategories' => $lookup->all('reason_category'),
            'reasonTypes' => $lookup->groupedReasonTypes(),
            'campaigns' => $lookup->all('campaign'),
        ]);
    }

    public function update(): void
    {
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);
        $report = (new Report())->find($id);
        $user = auth();

        if (!$report || ($user['role'] === 'agent' && ((int) $report['agent_user_id'] !== (int) $user['id'] || !can('edit_reports')))) {
            http_response_code(404);
            exit('Rapport introuvable');
        }

        (new Report())->updateReport($id, $this->reportPayload());
        flash('success', 'Rapport mis a jour.');
        $this->redirect('/reports');
    }

    public function importForm(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('import_reports')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $this->view('reports/import');
    }

    public function import(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('import_reports')) {
            http_response_code(403);
            exit('Acces refuse');
        }

        if (empty($_FILES['excel_file']['tmp_name'])) {
            flash('error', 'Veuillez choisir un fichier Excel.');
            $this->redirect('/reports/import');
        }

        $result = (new ExcelService())->import($_FILES['excel_file']['tmp_name'], (int) auth()['id']);
        flash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('/reports');
    }

    public function export(): void
    {
        if (!can('export_reports')) {
            http_response_code(403);
            exit('Export desactive pour cet utilisateur');
        }

        $filters = [
            'year' => $_GET['year'] ?? '',
            'month' => $_GET['month'] ?? '',
            'call_date' => $_GET['call_date'] ?? '',
            'agent_user_id' => $_GET['agent_user_id'] ?? '',
            'campaign' => $_GET['campaign'] ?? '',
        ];

        $reports = (new Report())->filter($filters, auth());
        (new ExcelService())->export($reports);
    }

    private function reportPayload(): array
    {
        $callDate = new \DateTime($_POST['call_date']);

        return [
            'call_date' => $callDate->format('Y-m-d'),
            'year' => (int) ($_POST['year'] ?: $callDate->format('Y')),
            'month_number' => (int) ($_POST['month_number'] ?: $callDate->format('n')),
            'month_label' => trim($_POST['month_label'] ?? ''),
            'agent_name' => trim($_POST['agent_name'] ?? auth()['full_name']),
            'customer_id' => trim($_POST['customer_id'] ?? ''),
            'customer_name' => trim($_POST['customer_name'] ?? ''),
            'package_name' => trim($_POST['package_name'] ?? ''),
            'area' => trim($_POST['area'] ?? ''),
            'category' => trim($_POST['category'] ?? ''),
            'month_code' => trim($_POST['month_code'] ?? ''),
            'contact' => trim($_POST['contact'] ?? ''),
            'call_status' => trim($_POST['call_status'] ?? ''),
            'channel' => trim($_POST['channel'] ?? ''),
            'customer_gender' => trim($_POST['customer_gender'] ?? ''),
            'call_attempts' => (int) ($_POST['call_attempts'] ?? 0),
            'month_of_churn' => trim($_POST['month_of_churn'] ?? ''),
            'customer_availability' => trim($_POST['customer_availability'] ?? ''),
            'customer_feedback' => trim($_POST['customer_feedback'] ?? ''),
            'reason_category' => trim($_POST['reason_category'] ?? ''),
            'reason_type' => trim($_POST['reason_type'] ?? ''),
            'reason_type2' => trim($_POST['reason_type2'] ?? ''),
            'owner_name' => trim($_POST['owner_name'] ?? ''),
            'case_reference' => trim($_POST['case_reference'] ?? ''),
            'ont_serial_number' => trim($_POST['ont_serial_number'] ?? ''),
            'extra_column_2' => trim($_POST['extra_column_2'] ?? ''),
            'extra_column_3' => trim($_POST['extra_column_3'] ?? ''),
        ];
    }
}
