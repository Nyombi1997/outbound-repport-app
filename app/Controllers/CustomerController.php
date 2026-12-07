<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Customer;
use App\Models\Lookup;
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

        $this->view('customers/index', [
            'customers' => (new Customer())->all($filters, auth(), list_page()),
            'page' => list_page(),
            'filters' => $filters,
            'campaigns' => (new Lookup())->all('campaign'),
        ]);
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
        $events = $lifetime->events($customerModel->history($customerId, auth()), $workItems, $reports, $start);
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
