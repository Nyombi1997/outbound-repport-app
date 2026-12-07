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
            exit('Accès réservé aux admins');
        }

        $search = query_filters(['search'])['search'];
        $campaigns = (new Lookup())->all('campaign');
        if ($search !== '') {
            $campaigns = array_filter($campaigns, static fn (array $row): bool => mb_stripos($row['value'], $search) !== false);
        }

        $this->view('dashboard/campaigns', [
            'campaigns' => $campaigns,
            'search' => $search,
        ]);
    }

    public function storeCampaign(): void
    {
        verify_csrf();
        if (!$this->canManageAnyLookup()) {
            http_response_code(403);
            exit('Accès refusé');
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
            exit('Accès refusé');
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
            exit('Accès refusé');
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
            exit('Accès réservé aux admins');
        }

        $lookup = new Lookup();
        $sections = $this->lookupSections();
        $selectedType = query_filters(['type'])['type'];
        if ($selectedType === '' || !isset($sections[$selectedType]) || !$this->canManageLookupType($selectedType)) {
            $selectedType = array_key_first(array_filter($sections, fn ($section, $type) => $this->canManageLookupType((string) $type), ARRAY_FILTER_USE_BOTH));
        }

        $search = query_filters(['search'])['search'];
        $rows = $selectedType ? $lookup->all($selectedType) : [];
        if ($search !== '') {
            $rows = array_filter($rows, static fn (array $row): bool => mb_stripos($row['value'], $search) !== false);
        }
        $data = [
            'sections' => $sections,
            'selectedType' => $selectedType,
            'selectedRows' => $rows,
            'search' => $search,
            'reasonCategories' => $lookup->all('reason_category'),
            'canManageAllLookups' => auth()['role'] === 'super_user' && can('manage_lookups'),
        ];

        $this->view('dashboard/lookups', $data);
    }

    public function store(): void
    {
        verify_csrf();
        $type = trim($_POST['type'] ?? '');
        if (!$this->canManageLookupType($type)) {
            http_response_code(403);
            exit('Accès refusé');
        }

        $value = trim($_POST['value'] ?? '');
        if ($value === '') {
            flash('error', 'Veuillez saisir une valeur.');
            $this->redirect('/lookups?type=' . urlencode($type));
        }

        $created = (new Lookup())->createIfMissing($type, $value, trim($_POST['parent_value'] ?? '') ?: null);
        flash($created ? 'success' : 'error', $created ? 'Element ajoute.' : 'Cet element existe deja.');
        $this->redirect('/lookups?type=' . urlencode($type));
    }

    public function update(): void
    {
        verify_csrf();
        $lookup = new Lookup();
        $row = $lookup->find((int) ($_POST['id'] ?? 0));

        if (!$row || !$this->canManageLookupType($row['type'])) {
            http_response_code(403);
            exit('Accès refusé');
        }

        $value = trim($_POST['value'] ?? '');
        if ($value === '') {
            flash('error', 'Veuillez saisir une valeur.');
            $this->redirect('/lookups?type=' . urlencode($row['type']));
        }

        $existing = $lookup->findByTypeValue($row['type'], $value);
        if ($existing && (int) $existing['id'] !== (int) $row['id']) {
            flash('error', 'Cet element existe deja.');
            $this->redirect('/lookups?type=' . urlencode($row['type']));
        }

        $lookup->update((int) $row['id'], $value, trim($_POST['parent_value'] ?? '') ?: null);
        flash('success', 'Element mis a jour.');
        $this->redirect('/lookups?type=' . urlencode($row['type']));
    }

    public function delete(): void
    {
        verify_csrf();

        $lookup = new Lookup();
        $row = $lookup->find((int) ($_POST['id'] ?? 0));

        if (!$row || !$this->canManageLookupType($row['type'])) {
            http_response_code(403);
            exit('Accès refusé');
        }

        $lookup->delete((int) $row['id']);
        flash('success', 'Element supprime.');
        $this->redirect('/lookups?type=' . urlencode($row['type']));
    }

    private function lookupSections(): array
    {
        $sections = [
            'channel' => ['title' => 'Channels', 'showParent' => false],
            'package' => ['title' => 'Packages', 'showParent' => false],
            'area' => ['title' => 'Areas', 'showParent' => false],
            'customer_gender' => ['title' => 'Customer gender', 'showParent' => false],
            'customer_availability' => ['title' => 'Customer Availability', 'showParent' => false],
            'call_status' => ['title' => "Status d'appel", 'showParent' => false],
            'reason_category' => ['title' => 'Motifs par catégorie', 'showParent' => false],
            'reason_type' => ['title' => 'Types de raison', 'showParent' => true],
        ];

        if (!(auth()['role'] === 'super_user' && can('manage_lookups'))) {
            unset($sections['call_status'], $sections['reason_category'], $sections['reason_type']);
        }

        return $sections;
    }

    private function canManageAnyLookup(): bool
    {
        return in_array(auth()['role'], ['admin', 'super_user'], true);
    }

    private function canManageLookupType(string $type): bool
    {
        if (in_array($type, ['channel', 'package', 'area', 'customer_gender', 'customer_availability'], true)) {
            return $this->canManageAnyLookup();
        }

        return auth()['role'] === 'super_user' && can('manage_lookups');
    }
}
