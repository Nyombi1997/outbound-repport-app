<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lookup;
use App\Models\Customer;
use App\Models\Report;
use App\Models\User;
use App\Models\WorkItem;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (!can('view_dashboard')) {
            http_response_code(403);
            exit('Accès au tableau de bord désactivé pour cet utilisateur');
        }

        $filters = query_filters(['year', 'month', 'call_date', 'agent_user_id', 'campaign']);

        $reportModel = new Report();
        $user = auth();

        $items = new WorkItem();
        $metrics = $items->metrics($filters, $user);
        if (!array_filter($filters)) {
            $metrics['customers'] = (new Customer())->countFiltered([], $user);
        }
        $this->view('dashboard/index', [
            'filters' => $filters,
            'reports' => $reportModel->filter($filters, $user, 1, 10),
            'reportTotal' => $reportModel->countFiltered($filters, $user),
            'reasonCategorySummary' => $reportModel->summaryByReasonCategory($filters, $user),
            'reasonTypeSummary' => $reportModel->summaryByReasonType($filters, $user),
            'recurringReasonSummary' => $reportModel->summaryByRecurringReasons($filters, $user),
            'callStatusSummary' => $reportModel->summaryByCallStatus($filters, $user),
            'campaignSummary' => $reportModel->summaryByCampaign($filters, $user),
            'agentProgress' => $items->metrics($filters, $user, 'agent'),
            'campaignProgress' => $items->metrics($filters, $user, 'campaign'),
            'metrics' => $metrics,
            'satisfactionTrend' => $reportModel->satisfactionTrend($filters, $user),
            'users' => (new User())->allVisibleFor($user),
            'campaigns' => (new Lookup())->reportingCampaigns($user),
        ]);
    }
}
