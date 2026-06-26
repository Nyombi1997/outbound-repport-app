<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Customer;
use App\Models\Lookup;

class CustomerController extends Controller
{
    public function index(): void
    {
        if (!can('view_reports') && !in_array(auth()['role'], ['admin', 'super_user'], true)) {
            http_response_code(403);
            exit('Acces clients desactive pour cet utilisateur');
        }

        $filters = [
            'customer_id' => $_GET['customer_id'] ?? '',
            'customer_name' => $_GET['customer_name'] ?? '',
            'campaign' => $_GET['campaign'] ?? '',
        ];

        $this->view('customers/index', [
            'customers' => (new Customer())->all($filters, auth()),
            'filters' => $filters,
            'campaigns' => (new Lookup())->all('campaign'),
        ]);
    }

    public function show(): void
    {
        if (!can('view_reports') && !in_array(auth()['role'], ['admin', 'super_user'], true)) {
            http_response_code(403);
            exit('Acces clients desactive pour cet utilisateur');
        }

        $customerId = trim($_GET['customer_id'] ?? '');
        $customerModel = new Customer();
        $customer = $customerModel->findForUser($customerId, auth());

        if (!$customer) {
            http_response_code(404);
            exit('Client introuvable');
        }

        $this->view('customers/show', [
            'customer' => $customer,
            'workItems' => $customerModel->workItems($customerId, auth()),
            'reports' => $customerModel->reports($customerId, auth()),
            'history' => $customerModel->history($customerId, auth()),
        ]);
    }
}
