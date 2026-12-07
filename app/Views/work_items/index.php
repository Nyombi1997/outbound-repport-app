<?php
$formatDrcPhone = static function (?string $phone): string {
    $raw = trim((string) $phone);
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
};
?>
<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Base de travail</h1>
            <p><?= min(50, count($items)) ?> sur cette page</p>
        </div>
        <?php if (in_array(auth()['role'], ['admin', 'super_user'], true)): ?>
            <div class="actions">
                <?php if (can('import_reports')): ?><a class="btn" href="<?= url('/work-items/import') ?>">Importer une base Excel</a><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <form method="GET" action="<?= url('/work-items') ?>" class="grid grid-3" data-loading-form>
        <?= get_form_route('/work-items') ?>
        <?php if (auth()['role'] !== 'agent'): ?>
            <div>
                <label>Agent</label>
                <select name="agent_user_id">
                    <option value="">Tous</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= e((string) $user['id']) ?>" <?= (string) $filters['agent_user_id'] === (string) $user['id'] ? 'selected' : '' ?>>
                            <?= e($user['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div>
            <label>Campagne</label>
            <select name="campaign">
                <option value="">Toutes</option>
                <?php foreach ($campaigns as $campaign): ?>
                    <option value="<?= e($campaign['value']) ?>" <?= (string) $filters['campaign'] === (string) $campaign['value'] ? 'selected' : '' ?>>
                        <?= e($campaign['value']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if ($staff): ?>
        <div>
            <label>Progression</label>
            <select name="progress_status">
                <option value="all" <?= $filters['progress_status'] === 'all' ? 'selected' : '' ?>>Tous les statuts</option>
                <option value="pending" <?= $filters['progress_status'] === 'pending' ? 'selected' : '' ?>>En attente</option>
                <option value="completed" <?= $filters['progress_status'] === 'completed' ? 'selected' : '' ?>>Terminé</option>
                <option value="reassigned" <?= $filters['progress_status'] === 'reassigned' ? 'selected' : '' ?>>Réaffecté</option>
                <option value="cancelled" <?= $filters['progress_status'] === 'cancelled' ? 'selected' : '' ?>>Archivé</option>
            </select>
        </div>
        <?php endif; ?>
        <div>
            <label>Affecté à partir du</label>
            <input type="date" name="created_from" value="<?= e($filters['created_from']) ?>">
        </div>
        <div>
            <label>Affecté jusqu’au</label>
            <input type="date" name="created_to" value="<?= e($filters['created_to']) ?>">
        </div>
        <?php foreach (['customer_id' => 'Identifiant client', 'customer_name' => 'Nom du client',
            'service_id' => 'Identifiant du service', 'gpon_plan' => 'Package'] as $field => $label): ?>
            <div><label><?= e($label) ?><input name="<?= $field ?>" value="<?= e($filters[$field]) ?>"></label></div>
        <?php endforeach; ?>
        <div style="align-self:end"><button type="submit">Filtrer</button><a class="btn btn-light" href="<?= url('/work-items') ?>">Réinitialiser</a>
        </div>
    </form>
</div>

<div class="stats">
    <div class="stat"><strong>Affectations</strong><div><?= (int) $metrics['total'] ?></div></div>
    <div class="stat"><strong>Tâches restantes</strong><div><?= (int) $metrics['pending'] ?></div></div>
    <div class="stat"><strong>Rapports effectués</strong><div><?= $reportCount ?></div></div>
    <div class="stat"><strong>Progression</strong><div><?= $metrics['percent'] ?> %</div></div>
</div>
<?php if ($staff && $overview): ?>
    <div class="card table-wrap">
        <h2>Bases de travail par agent</h2>
        <table>
            <thead><tr><th>Agent</th><th>Clients uniques</th><th>Affectations</th><th>En attente</th><th>Rapports</th>
                <th>Progression</th><th>Campagnes</th><th>Dernière affectation</th><th>Dernier rapport</th></tr></thead>
            <tbody>
                <?php foreach ($overview as $row): $report = $reportStats[$row['agent_id']] ?? []; ?>
                    <tr>
                        <td><a href="<?= e(url('/work-items?' . http_build_query(['agent_user_id' => $row['agent_id']] + $filters))) ?>"><?= e($row['label']) ?></a></td>
                        <?php foreach (['customers', 'total', 'pending'] as $field): ?><td><?= (int) $row[$field] ?></td><?php endforeach; ?>
                        <td><?= (int) ($report['total'] ?? 0) ?></td>
                        <td><?= $row['percent'] ?> %</td><td><?= e($row['campaigns'] ?? '') ?></td>
                        <td><?= e($row['last_assignment'] ?? '') ?></td><td><?= e($report['last_report'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php elseif (!$staff): ?>
    <div class="card">
        <p>Campagnes <?= e($metrics['campaigns'] ?? '') ?></p>
        <?php if (can('view_reports')): ?><a href="<?= url('/reports') ?>">Consulter mes rapports</a><?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($staff): ?>
    <form id="work-transfer" class="card actions" method="post" data-assignment-form
          action="<?= e(url('/work-items/transfer?' . http_build_query($filters + ['page' => $page]))) ?>">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <?php $agents = $users; require dirname(__DIR__) . '/partials/assignment_fields.php'; ?>
        <output data-selected-count aria-live="polite">0 sélectionné</output>
        <button type="submit">Réaffecter les tâches sélectionnées</button>
    </form>
<?php endif; ?>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Action</th>
                <?php if ($staff): ?><th>Agent</th><?php endif; ?>
                <th>Campagne</th>
                <th>Identifiant client</th>
                <th>Client</th>
                <th>Identifiant du service</th>
                <th>Package</th>
                <th>Contact</th>
                <th>Adresse</th>
                <th>Statut</th>
                <th>Date d’affectation</th>
                <th>Progression</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($items, 0, 50) as $item): ?>
                <tr class="<?= $item['progress_status'] === 'completed' ? 'row-done' : '' ?>">
                    <td>
                        <div class="actions">
                            <?php if (!$staff && can('create_reports')): ?>
                                <a class="btn btn-light" href="<?= url('/reports/create?work_item_id=' . $item['id']) ?>">Saisir le rapport</a>
                            <?php elseif ($staff && $item['progress_status'] === 'pending' && $item['central_customer_id']): ?>
                                <input type="checkbox" form="work-transfer" name="item_ids[]" data-assignment-item
                                       value="<?= (int) $item['id'] ?>" aria-label="Réaffecter <?= e($item['customer_id']) ?>">
                            <?php endif; ?>
                        </div>
                    </td>
                    <?php if ($staff): ?><td><?= e($item['assigned_agent']) ?></td><?php endif; ?>
                    <td><?= e($item['campaign']) ?></td>
                    <td>
                        <?php if (!empty($item['customer_id'])): ?>
                            <a href="<?= url('/customers/show?customer_id=' . urlencode($item['customer_id'])) ?>"><?= e($item['customer_id']) ?></a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= e($item['customer_name']) ?></td>
                    <td><?= e($item['service_id']) ?></td>
                    <td><?= e($item['gpon_plan']) ?></td>
                    <td><?= e($formatDrcPhone($item['contact_number'])) ?></td>
                    <td><?= e($item['customer_address']) ?></td>
                    <td><?= e($item['customer_status']) ?></td>
                    <td><?= e($item['created_at']) ?></td>
                    <td><span class="badge <?= $item['progress_status'] === 'completed' ? 'badge-ok' : 'badge-wait' ?>"><?= ['completed' => 'Terminé', 'pending' => 'En attente', 'reassigned' => 'Réaffecté', 'cancelled' => 'Archivé'][$item['progress_status']] ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$hasNext = count($items) > 50;
$listPath = '/work-items';
require dirname(__DIR__) . '/partials/pagination.php';
?>
