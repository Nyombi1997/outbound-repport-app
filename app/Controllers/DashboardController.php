<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lookup;
use App\Models\Report;
use App\Models\User;
use App\Models\WorkItem;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (!can('view_dashboard')) {
            http_response_code(403);
            exit('Acces dashboard desactive pour cet utilisateur');
        }

        $filters = [
            'year' => $_GET['year'] ?? '',
            'month' => $_GET['month'] ?? '',
            'call_date' => $_GET['call_date'] ?? '',
            'agent_user_id' => $_GET['agent_user_id'] ?? '',
            'campaign' => $_GET['campaign'] ?? '',
        ];

        $reportModel = new Report();
        $user = auth();

        $this->view('dashboard/index', [
            'filters' => $filters,
            'reports' => $reportModel->filter($filters, $user),
            'reasonCategorySummary' => $reportModel->summaryByReasonCategory($filters, $user),
            'reasonTypeSummary' => $reportModel->summaryByReasonType($filters, $user),
            'recurringReasonSummary' => $reportModel->summaryByRecurringReasons($filters, $user),
            'callStatusSummary' => $reportModel->summaryByCallStatus($filters, $user),
            'campaignSummary' => $reportModel->summaryByCampaign($filters, $user),
            'agentProgress' => (new WorkItem())->progressByAgent($filters, $user),
            'users' => (new User())->allVisibleFor($user),
            'campaigns' => (new Lookup())->all('campaign'),
        ]);
    }
}
