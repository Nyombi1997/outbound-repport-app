<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Customer;
use App\Models\Lookup;
use App\Models\User;
use App\Services\AssignmentService;
use App\Services\CustomerLifetime;
use DateTimeImmutable;

class CustomerController extends Controller
{
    public function index(): void
    {
        if (!can('view_reports')) {
            http_response_code(403);
            exit('Accès clients désactivé pour cet utilisateur');
        }

        $filters = query_filters(['customer_id', 'customer_name', 'campaign']);

        $model = new Customer();
        $manage = in_array(auth()['role'], ['admin', 'super_user'], true);
        $this->view('customers/index', [
            'customers' => $model->all($filters, auth(), list_page()),
            'page' => list_page(),
            'manage' => $manage,
            'assignmentCampaigns' => $manage ? (new Lookup())->all('campaign') : [],
            'resultCount' => $manage ? $model->countFiltered($filters, auth()) : 0,
            'agents' => $manage ? (new User())->agentsVisibleFor(auth()) : [],
            'filters' => $filters,
            'campaigns' => (new Lookup())->reportingCampaigns(auth()),
        ]);
    }

    public function assign(): void
    {
        $user = auth();
        if (!in_array($user['role'], ['admin', 'super_user'], true) || !can('view_reports')) {
            http_response_code(403);
            exit('Accès refusé');
        }
        verify_csrf();
        $filters = query_filters(['customer_id', 'customer_name', 'campaign']);
        $destination = '/customers?' . http_build_query($filters + ['page' => list_page()]);
        $service = new AssignmentService();
        try {
            $agent = (int) ($_POST['assigned_user_id'] ?? 0);
            $campaign = $service->destination($agent, trim((string) ($_POST['target_campaign'] ?? '')));
            $transfer = ($_POST['transfer'] ?? '') === '1';
            $selection = $_POST['customer_ids'] ?? [];
            $ids = is_array($selection) ? array_unique(array_filter($selection, 'is_string')) : [];
            if (($_POST['all_results'] ?? '') === '1') {
                $ids = array_column((new Customer())->all($filters, $user), 'customer_id');
                if (count($ids) !== (int) ($_POST['result_count'] ?? -1)) {
                    throw new \DomainException('Les résultats ont changé. Vérifiez à nouveau la sélection.');
                }
            }
            if (!$ids) {
                throw new \DomainException('Sélectionnez au moins un client.');
            }
            $created = 0;
            $errors = [];
            foreach ($ids as $id) {
                try {
                    $created += (int) $service->assign($id, $agent, $campaign, (int) $user['id'], $transfer);
                } catch (\DomainException $exception) {
                    $errors[] = $exception->getMessage();
                }
            }
            flash('success', $created . ' nouvelle(s) affectation(s).');
            if ($errors) {
                flash('error', count($errors) . ' affectation(s) en conflit. ' . implode(' ', array_slice($errors, 0, 5)));
            }
        } catch (\DomainException $exception) {
            flash('error', $exception->getMessage());
        }
        $this->redirect($destination);
    }

    public function show(): void
    {
        if (!can('view_reports')) {
            http_response_code(403);
            exit('Accès clients désactivé pour cet utilisateur');
        }

        $customerId = query_filters(['customer_id'])['customer_id'];
        $customerModel = new Customer();
        $customer = $customerModel->findForUser($customerId, auth());

        if (!$customer) {
            http_response_code(404);
            exit('Client introuvable');
        }

        $workItems = $customerModel->workItems($customerId, auth());
        $reports = $customerModel->reports($customerId, auth());
        $today = new DateTimeImmutable('today');
        $start = CustomerLifetime::validDate($customer['manual_start_date'] ?? null)
            ?? CustomerLifetime::validDate($customer['start_date']);
        $lifetime = new CustomerLifetime();
        $events = $lifetime->events($customerModel->history($customerId, auth()), $workItems, $reports, $start, auth()['role'] === 'agent' ? null : $customer['first_seen_at']);
        $filters = query_filters(['period', 'from', 'to', 'type', 'campaign', 'agent', 'level', 'status']);
        $this->view('customers/show', [
            'customer' => $customer,
            'reports' => $reports,
            'allEvents' => $events,
            'events' => $lifetime->filter($events, $filters, $today),
            'filters' => $filters,
            'start' => $start,
            'today' => $today,
            'canCorrect' => $this->canCorrectStart(),
        ]);
    }

    public function updateStartDate(): void
    {
        if (!$this->canCorrectStart()) {
            http_response_code(403);
            exit('Accès refusé');
        }
        verify_csrf();

        $id = is_string($_POST['customer_id'] ?? null) ? trim($_POST['customer_id']) : '';
        $date = CustomerLifetime::validDate($_POST['start_date'] ?? null);
        $destination = '/customers/show?' . http_build_query(['customer_id' => $id]);
        if ($date === null) {
            flash('error', 'Indiquez une date de début valide, au plus tard aujourd’hui.');
            $this->redirect($destination);
        }
        if (!(new Customer())->correctStartDate($id, $date, (int) auth()['id'])) {
            http_response_code(404);
            exit('Client introuvable');
        }
        flash('success', 'Date de début enregistrée.');
        $this->redirect($destination);
    }

    private function canCorrectStart(): bool
    {
        return in_array(auth()['role'], ['admin', 'super_user'], true) && can('edit_customer_start_date');
    }
}
