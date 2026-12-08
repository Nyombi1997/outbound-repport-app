<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Customer;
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
            exit('Accès rapports désactivé pour cet utilisateur');
        }

        $user = auth();
        $filters = query_filters(['year', 'month', 'call_date', 'agent_user_id', 'campaign']);

        $lookup = new Lookup();
        $workItemModel = new WorkItem();
        $this->view('reports/index', [
            'reports' => (new Report())->filter($filters, $user, list_page()),
            'page' => list_page(),
            'reportTotal' => (new Report())->countFiltered($filters, $user),
            'filters' => $filters,
            'users' => (new User())->allVisibleFor($user),
            'campaigns' => $lookup->reportingCampaigns($user),
            'assignmentSummary' => !empty($filters['agent_user_id']) || $user['role'] === 'agent'
                ? $workItemModel->assignmentSummary([
                    'agent_user_id' => $filters['agent_user_id'] ?: $user['id'],
                    'campaign' => $filters['campaign'],
                ] + $filters, $user)
                : null,
        ]);
    }

    public function create(): void
    {
        if (auth()['role'] !== 'agent' || !can('create_reports')) {
            http_response_code(403);
            exit('Accès réservé aux utilisateurs simples');
        }

        $lookup = new Lookup();
        $workItem = !empty($_GET['work_item_id']) ? (new WorkItem())->find((int) $_GET['work_item_id'], auth(), true) : null;
        if (!empty($_GET['work_item_id']) && !$workItem) {
            http_response_code(404);
            exit('Base introuvable');
        }

        $selectedCampaign = trim($_GET['campaign'] ?? ($workItem['campaign'] ?? ''));
        $workItems = [];
        if (!$workItem) {
            $workItems = (new WorkItem())->filter([
                'agent_user_id' => auth()['id'],
                'progress_status' => 'pending',
                'campaign' => $selectedCampaign,
            ], auth());
        }

        $this->view('reports/form', [
            'report' => null,
            'workItem' => $workItem,
            'workItems' => $workItems,
            'selectedCampaign' => $selectedCampaign,
            'callStatuses' => $lookup->all('call_status'),
            'reasonCategories' => $lookup->all('reason_category'),
            'reasonTypes' => $lookup->groupedReasonTypes(),
            'campaigns' => $lookup->reportingCampaigns(auth()),
            'channels' => $lookup->all('channel'),
            'packages' => $lookup->all('package'),
            'areas' => $lookup->all('area'),
            'customerGenders' => $lookup->all('customer_gender'),
            'customerAvailabilities' => $lookup->all('customer_availability'),
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        if (auth()['role'] !== 'agent' || !can('create_reports')) {
            http_response_code(403);
            exit('Accès réservé aux utilisateurs simples');
        }

        $workItem = !empty($_POST['work_item_id']) ? (new WorkItem())->find((int) $_POST['work_item_id'], auth(), true) : null;
        if (!$workItem) {
            http_response_code(404);
            exit('Base introuvable');
        }

        $payload = $this->reportPayload($workItem);
        $payload['agent_user_id'] = auth()['id'];
        $payload['source'] = 'manual';
        $payload['work_item_id'] = (int) $workItem['id'];

        try {
            $saved = Database::transaction(static function () use ($payload, $workItem): bool {
                $agentId = (int) $payload['agent_user_id'];
                if (!(new WorkItem())->markCompleted((int) $payload['work_item_id'], $agentId)) {
                    return false;
                }
                $reportId = (new Report())->create($payload);
                (new Customer())->syncFromReport($payload, 'report_store', $reportId, $agentId, $workItem);
                return true;
            });
        } catch (\PDOException $exception) {
            error_log('Enregistrement du rapport — erreur SQL ' . $exception->getCode());
            flash('error', 'Le rapport n’a pas été enregistré. La tâche reste en attente.');
            $this->redirect('/work-items');
        }
        if (!$saved) {
            flash('error', 'Cette ligne n’est plus disponible pour la saisie.');
            $this->redirect('/reports/create?campaign=' . urlencode($workItem['campaign']));
        }

        flash('success', 'Rapport enregistré avec succès.');
        $this->redirect('/work-items?' . http_build_query(['campaign' => $workItem['campaign']]));
    }

    public function edit(): void
    {
        $report = (new Report())->find((int) ($_GET['id'] ?? 0), auth());
        $user = auth();

        if (!$report || !can('edit_reports') || ($user['role'] === 'agent' && (int) $report['agent_user_id'] !== (int) $user['id'])) {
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
            'channels' => $lookup->all('channel'),
            'packages' => $lookup->all('package'),
            'areas' => $lookup->all('area'),
            'customerGenders' => $lookup->all('customer_gender'),
            'customerAvailabilities' => $lookup->all('customer_availability'),
        ]);
    }

    public function update(): void
    {
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);
        $report = (new Report())->find($id, auth());
        $user = auth();

        if (!$report || !can('edit_reports') || ($user['role'] === 'agent' && (int) $report['agent_user_id'] !== (int) $user['id'])) {
            http_response_code(404);
            exit('Rapport introuvable');
        }

        $payload = $this->reportPayload();
        if (!empty($report['work_item_id'])) {
            foreach (['customer_id', 'customer_name', 'contact', 'ont_serial_number', 'extra_column_2', 'extra_column_3'] as $field) {
                $payload[$field] = $report[$field];
            }
        }
        Database::transaction(static function () use ($id, $payload, $report): void {
            (new Report())->updateReport($id, $payload);
            $workItem = !empty($report['work_item_id']) ? (new WorkItem())->find((int) $report['work_item_id'], auth()) : null;
            (new Customer())->syncFromReport($payload, 'report_update', $id, (int) auth()['id'], $workItem);
        });
        flash('success', 'Rapport mis à jour.');
        $this->redirect('/reports');
    }

    public function importForm(): void
    {
        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('import_reports')) {
            http_response_code(403);
            exit('Accès refusé');
        }

        $this->view('reports/import');
    }

    public function import(): void
    {
        verify_csrf();

        if (!in_array(auth()['role'], ['admin', 'super_user'], true) || !can('import_reports')) {
            http_response_code(403);
            exit('Accès refusé');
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
            exit('Export désactivé pour cet utilisateur');
        }

        $filters = query_filters(['year', 'month', 'call_date', 'agent_user_id', 'campaign']);

        $reports = (new Report())->filter($filters, auth());
        (new ExcelService())->export($reports);
    }

    private function reportPayload(?array $workItem = null): array
    {
        $callAttempts = filter_var($_POST['call_attempts'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => Report::MAX_CALL_ATTEMPTS],
        ]);
        if ($callAttempts === false) {
            http_response_code(422);
            exit('Nombre de tentatives d’appel invalide');
        }

        $callDate = $workItem ? new \DateTime() : new \DateTime($_POST['call_date'] ?? 'now');
        $monthLabel = $this->frenchMonth((int) $callDate->format('n'));
        $contact = $workItem ? $this->formatDrcPhone((string) ($workItem['contact_number'] ?? '')) : trim($_POST['contact'] ?? '');
        $category = $workItem ? trim((string) ($workItem['days_since_last_top_up'] ?? '')) . ' jours' : trim($_POST['category'] ?? '');

        $level = $_POST['satisfaction_level'] ?? '';
        if (!is_string($level) || ($level !== '' && !in_array($level, ['1', '2', '3', '4', '5'], true))) {
            http_response_code(422);
            exit('Niveau d’appréciation invalide');
        }

        return [
            'satisfaction_level' => $level === '' ? null : (int) $level,
            'call_date' => $callDate->format('Y-m-d'),
            'year' => (int) $callDate->format('Y'),
            'month_number' => (int) $callDate->format('n'),
            'month_label' => $monthLabel,
            'agent_name' => $workItem ? auth()['full_name'] : trim($_POST['agent_name'] ?? auth()['full_name']),
            'customer_id' => $workItem ? trim((string) ($workItem['customer_id'] ?? '')) : trim($_POST['customer_id'] ?? ''),
            'customer_name' => $workItem ? trim((string) ($workItem['customer_name'] ?? '')) : trim($_POST['customer_name'] ?? ''),
            'package_name' => trim($_POST['package_name'] ?? ($workItem['gpon_plan'] ?? '')),
            'area' => trim($_POST['area'] ?? ''),
            'category' => $category,
            'month_code' => '',
            'contact' => $contact,
            'call_status' => trim($_POST['call_status'] ?? ''),
            'channel' => trim($_POST['channel'] ?? ''),
            'customer_gender' => trim($_POST['customer_gender'] ?? ''),
            'call_attempts' => $callAttempts,
            'month_of_churn' => trim($_POST['month_of_churn'] ?? ''),
            'customer_availability' => trim($_POST['customer_availability'] ?? ''),
            'customer_feedback' => trim($_POST['customer_feedback'] ?? ''),
            'reason_category' => trim($_POST['reason_category'] ?? ''),
            'reason_type' => trim($_POST['reason_type'] ?? ''),
            'reason_type2' => trim($_POST['reason_type2'] ?? ''),
            'owner_name' => trim($_POST['owner_name'] ?? ''),
            'case_reference' => trim($_POST['case_reference'] ?? ''),
            'ont_serial_number' => $workItem ? trim((string) ($workItem['ont_serial_number'] ?? '')) : trim($_POST['ont_serial_number'] ?? ''),
            'extra_column_2' => $workItem ? trim((string) ($workItem['campaign'] ?? '')) : trim($_POST['extra_column_2'] ?? ''),
            'extra_column_3' => $workItem ? trim((string) ($workItem['customer_address'] ?? '')) : trim($_POST['extra_column_3'] ?? ''),
        ];
    }

    private function frenchMonth(int $month): string
    {
        $months = [
            1 => 'janvier',
            2 => 'février',
            3 => 'mars',
            4 => 'avril',
            5 => 'mai',
            6 => 'juin',
            7 => 'juillet',
            8 => 'août',
            9 => 'septembre',
            10 => 'octobre',
            11 => 'novembre',
            12 => 'décembre',
        ];

        return $months[$month] ?? '';
    }

    private function formatDrcPhone(string $phone): string
    {
        $raw = trim($phone);
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
            $digits = '243' . substr($digits, 1);
        } elseif (strlen($digits) === 9 && preg_match('/^(8|9)/', $digits) === 1) {
            $digits = '243' . $digits;
        }

        if (strlen($digits) === 12 && str_starts_with($digits, '243')) {
            return '+243 ' . substr($digits, 3, 3) . ' ' . substr($digits, 6, 3) . ' ' . substr($digits, 9, 3);
        }

        return $raw;
    }
}
