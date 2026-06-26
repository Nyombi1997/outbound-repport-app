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
            <p>Total: <?= count($items) ?></p>
        </div>
        <?php if (in_array(auth()['role'], ['admin', 'super_user'], true)): ?>
            <div class="actions">
                <?php if (can('import_reports')): ?><a class="btn" href="<?= url('/work-items/import') ?>">Importer base</a><?php endif; ?>
                <form method="POST" action="<?= url('/work-items/delete-filtered') ?>" onsubmit="return confirm('Supprimer toutes les entrees filtrees et leurs rapports lies ?')">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="agent_user_id" value="<?= e($filters['agent_user_id']) ?>">
                    <input type="hidden" name="campaign" value="<?= e($filters['campaign']) ?>">
                    <input type="hidden" name="progress_status" value="<?= e($filters['progress_status']) ?>">
                    <input type="hidden" name="created_from" value="<?= e($filters['created_from']) ?>">
                    <input type="hidden" name="created_to" value="<?= e($filters['created_to']) ?>">
                    <button type="submit" class="btn-danger">Supprimer la selection</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <form method="GET" action="<?= url('/work-items') ?>" class="grid grid-3">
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
        <div>
            <label>Progression</label>
            <select name="progress_status">
                <option value="">Toutes</option>
                <option value="pending" <?= $filters['progress_status'] === 'pending' ? 'selected' : '' ?>>En attente</option>
                <option value="completed" <?= $filters['progress_status'] === 'completed' ? 'selected' : '' ?>>Termine</option>
            </select>
        </div>
        <div>
            <label>Date debut</label>
            <input type="date" name="created_from" value="<?= e($filters['created_from']) ?>">
        </div>
        <div>
            <label>Date fin</label>
            <input type="date" name="created_to" value="<?= e($filters['created_to']) ?>">
        </div>
        <div style="align-self:end"><button type="submit">Filtrer</button></div>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Action</th>
                <th>Campagne</th>
                <th>Customer ID</th>
                <th>Customer</th>
                <th>Contact</th>
                <th>Adresse</th>
                <th>Status</th>
                <th>Date importation</th>
                <th>Progression</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr class="<?= $item['progress_status'] === 'completed' ? 'row-done' : '' ?>">
                    <td>
                        <div class="actions">
                            <?php if (auth()['role'] === 'agent' && $item['progress_status'] !== 'completed'): ?>
                                <a class="btn btn-light" href="<?= url('/reports/create?work_item_id=' . $item['id']) ?>">Soumettre Rapport</a>
                            <?php endif; ?>
                            <?php if (in_array(auth()['role'], ['admin', 'super_user'], true)): ?>
                                <form method="POST" action="<?= url('/work-items/delete') ?>" onsubmit="return confirm('Supprimer cette entree et son rapport lie ?')">
                                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="id" value="<?= e((string) $item['id']) ?>">
                                    <button type="submit" class="btn-danger">Supprimer</button>
                                </form>
                            <?php endif; ?>
                            <?php if ((auth()['role'] !== 'agent' || $item['progress_status'] === 'completed') && !in_array(auth()['role'], ['admin', 'super_user'], true)): ?>
                                -
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><?= e($item['campaign']) ?></td>
                    <td>
                        <?php if (!empty($item['customer_id'])): ?>
                            <a href="<?= url('/customers/show?customer_id=' . urlencode($item['customer_id'])) ?>"><?= e($item['customer_id']) ?></a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= e($item['customer_name']) ?></td>
                    <td><?= e($formatDrcPhone($item['contact_number'])) ?></td>
                    <td><?= e($item['customer_address']) ?></td>
                    <td><?= e($item['customer_status']) ?></td>
                    <td><?= e($item['imported_at'] ?? $item['created_at'] ?? '') ?></td>
                    <td><span class="badge <?= $item['progress_status'] === 'completed' ? 'badge-ok' : 'badge-wait' ?>"><?= $item['progress_status'] === 'completed' ? 'Rapport fait' : 'En attente' ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
