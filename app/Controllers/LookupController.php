<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lookup;
use App\Models\Report;
use App\Models\WorkItem;

class LookupController extends Controller
{
    public function campaigns(): void
    {
        if (!$this->canManageAnyLookup()) {
            http_response_code(403);
            exit('Acces reserve aux admins');
        }

        $this->view('dashboard/campaigns', [
            'campaigns' => (new Lookup())->all('campaign'),
        ]);
    }

    public function storeCampaign(): void
    {
        verify_csrf();
        if (!$this->canManageAnyLookup()) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $value = trim($_POST['value'] ?? '');
        if ($value === '') {
            flash('error', 'Veuillez saisir une campagne.');
            $this->redirect('/campaigns');
        }

        (new Lookup())->create('campaign', $value);
        flash('success', 'Campagne ajoutee.');
        $this->redirect('/campaigns');
    }

    public function updateCampaign(): void
    {
        verify_csrf();
        if (!$this->canManageAnyLookup()) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $lookup = new Lookup();
        $row = $lookup->find((int) ($_POST['id'] ?? 0));
        $value = trim($_POST['value'] ?? '');

        if (!$row || $row['type'] !== 'campaign') {
            http_response_code(404);
            exit('Campagne introuvable');
        }

        if ($value === '') {
            flash('error', 'Veuillez saisir une campagne.');
            $this->redirect('/campaigns');
        }

        $lookup->update((int) $row['id'], $value);
        flash('success', 'Campagne mise a jour.');
        $this->redirect('/campaigns');
    }

    public function deleteCampaign(): void
    {
        verify_csrf();
        if (!$this->canManageAnyLookup()) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $lookup = new Lookup();
        $row = $lookup->find((int) ($_POST['id'] ?? 0));

        if (!$row || $row['type'] !== 'campaign') {
            http_response_code(404);
            exit('Campagne introuvable');
        }

        (new Report())->deleteByCampaign($row['value']);
        (new WorkItem())->deleteByCampaign($row['value']);
        $lookup->delete((int) $row['id']);

        flash('success', 'Campagne, rapports et base importee lies supprimes.');
        $this->redirect('/campaigns');
    }

    public function index(): void
    {
        if (!$this->canManageAnyLookup()) {
            http_response_code(403);
            exit('Acces reserve aux admins');
        }

        $lookup = new Lookup();
        $data = [
            'campaigns' => $lookup->all('campaign'),
            'channels' => $lookup->all('channel'),
            'packages' => $lookup->all('package'),
            'areas' => $lookup->all('area'),
            'customerGenders' => $lookup->all('customer_gender'),
            'canManageAllLookups' => auth()['role'] === 'super_user' && can('manage_lookups'),
        ];

        if ($data['canManageAllLookups']) {
            $data += [
                'callStatuses' => $lookup->all('call_status'),
                'reasonCategories' => $lookup->all('reason_category'),
                'reasonTypes' => $lookup->all('reason_type'),
            ];
        }

        $this->view('dashboard/lookups', $data);
    }

    public function store(): void
    {
        verify_csrf();
        $type = trim($_POST['type'] ?? '');
        if (!$this->canManageLookupType($type)) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $value = trim($_POST['value'] ?? '');
        if ($value === '') {
            flash('error', 'Veuillez saisir une valeur.');
            $this->redirect('/lookups');
        }

        (new Lookup())->create($type, $value, trim($_POST['parent_value'] ?? '') ?: null);
        flash('success', 'Element ajoute.');
        $this->redirect('/lookups');
    }

    public function update(): void
    {
        verify_csrf();
        $lookup = new Lookup();
        $row = $lookup->find((int) ($_POST['id'] ?? 0));

        if (!$row || !$this->canManageLookupType($row['type'])) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $value = trim($_POST['value'] ?? '');
        if ($value === '') {
            flash('error', 'Veuillez saisir une valeur.');
            $this->redirect('/lookups');
        }

        $lookup->update((int) $row['id'], $value, trim($_POST['parent_value'] ?? '') ?: null);
        flash('success', 'Element mis a jour.');
        $this->redirect('/lookups');
    }

    public function delete(): void
    {
        verify_csrf();

        $lookup = new Lookup();
        $row = $lookup->find((int) ($_POST['id'] ?? 0));

        if (!$row || !$this->canManageLookupType($row['type'])) {
            http_response_code(403);
            exit('Acces refuse');
        }

        $lookup->delete((int) $row['id']);
        flash('success', 'Element supprime.');
        $this->redirect('/lookups');
    }

    private function canManageAnyLookup(): bool
    {
        return in_array(auth()['role'], ['admin', 'super_user'], true);
    }

    private function canManageLookupType(string $type): bool
    {
        if (in_array($type, ['campaign', 'channel', 'package', 'area', 'customer_gender'], true)) {
            return $this->canManageAnyLookup();
        }

        return auth()['role'] === 'super_user' && can('manage_lookups');
    }
}
