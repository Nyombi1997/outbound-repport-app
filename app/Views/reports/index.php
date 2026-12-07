<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Rapports</h1>
            <p>Total: <?= $reportTotal ?></p>
        </div>
        <div class="actions">
            <?php if (can('export_reports')): ?><a class="btn btn-light" href="<?= url('/reports/export?' . http_build_query($filters)) ?>">Exporter Excel</a><?php endif; ?>
        </div>
    </div>

    <form method="GET" action="<?= url('/reports') ?>" class="grid grid-3" data-loading-form>
        <?= get_form_route('/reports') ?>
        <div>
            <label>Année</label>
            <input type="number" name="year" value="<?= e((string) $filters['year']) ?>">
        </div>
        <div>
            <label>Mois</label>
            <input type="number" min="1" max="12" name="month" value="<?= e((string) $filters['month']) ?>">
        </div>
        <div>
            <label>Jour</label>
            <input type="date" name="call_date" value="<?= e((string) $filters['call_date']) ?>">
        </div>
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
        <?php if (auth()['role'] !== 'agent'): ?>
            <div>
                <label>Agent</label>
                <select name="agent_user_id">
                    <option value="">Tous</option>
                    <?php foreach ($users as $item): ?>
                        <option value="<?= e((string) $item['id']) ?>" <?= (string) $filters['agent_user_id'] === (string) $item['id'] ? 'selected' : '' ?>>
                            <?= e($item['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div style="align-self:end"><button type="submit">Appliquer</button><a class="btn btn-light" href="<?= url('/reports') ?>">Réinitialiser</a>
        </div>
    </form>
</div>

<?php if (!empty($assignmentSummary)): ?>
    <?php
    $selectedAgentName = auth()['role'] === 'agent' ? auth()['full_name'] : '';
    if ($selectedAgentName === '') {
        foreach ($users as $item) {
            if ((string) $filters['agent_user_id'] === (string) $item['id']) {
                $selectedAgentName = $item['full_name'];
                break;
            }
        }
    }
    ?>
    <div class="card">
        <h2>Affectations de l’agent</h2>
        <div class="info-grid">
            <div class="info-box">
                <span>Agent</span>
                <strong><?= e($selectedAgentName ?: 'Tous') ?></strong>
            </div>
            <div class="info-box">
                <span>Campagne</span>
                <strong><?= e($filters['campaign'] ?: 'Toutes') ?></strong>
            </div>
            <div class="info-box">
                <span>Données assignées</span>
                <strong><?= e((string) $assignmentSummary['total']) ?></strong>
            </div>
            <div class="info-box">
                <span>Première importation</span>
                <strong><?= e($assignmentSummary['first_imported_at'] ?: '-') ?></strong>
            </div>
            <div class="info-box">
                <span>Dernière importation</span>
                <strong><?= e($assignmentSummary['last_imported_at'] ?: '-') ?></strong>
            </div>
            <div class="info-box">
                <span>Première soumission</span>
                <strong><?= e($assignmentSummary['first_submitted_at'] ?: '-') ?></strong>
            </div>
            <div class="info-box">
                <span>Dernière soumission</span>
                <strong><?= e($assignmentSummary['last_submitted_at'] ?: '-') ?></strong>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Campagne</th>
                <th>Agent</th>
                <th>Identifiant client</th>
                <th>Client</th>
                <th>Statut</th>
                <th>Catégorie de motif</th>
                <th>Motif</th>
                <th>Tentatives</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($reports, 0, 50) as $report): ?>
                <tr>
                    <td><?= e($report['call_date']) ?></td>
                    <td><?= e($report['extra_column_2']) ?></td>
                    <td><?= e($report['agent_name_label']) ?></td>
                    <td>
                        <?php if (!empty($report['customer_id'])): ?>
                            <a href="<?= url('/customers/show?customer_id=' . urlencode($report['customer_id'])) ?>"><?= e($report['customer_id']) ?></a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= e($report['customer_name']) ?></td>
                    <td><?= e($report['call_status']) ?></td>
                    <td><?= e($report['reason_category']) ?></td>
                    <td><?= e($report['reason_type']) ?></td>
                    <td><?= e((string) $report['call_attempts']) ?></td>
                    <td>
                        <?php if (auth()['role'] === 'agent' && can('edit_reports') && (int) $report['agent_user_id'] === (int) auth()['id']): ?>
                            <a href="<?= url('/reports/edit?id=' . $report['id']) ?>">Modifier</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$hasNext = count($reports) > 50;
$listPath = '/reports';
require dirname(__DIR__) . '/partials/pagination.php';
?>
