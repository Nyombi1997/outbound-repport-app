<div class="card">
    <h1>Dashboard</h1>
    <form method="GET" action="<?= url('/dashboard') ?>" class="grid grid-3" data-loading-form>
        <?= get_form_route('/dashboard') ?>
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
        <div class="actions" style="align-self:end">
            <button type="submit">Filtrer</button>
            <?php if (can('export_reports')): ?><a class="btn btn-light" href="<?= url('/reports/export?' . http_build_query($filters)) ?>">Exporter Excel</a><?php endif; ?>
        <a class="btn btn-light" href="<?= url('/dashboard') ?>">Réinitialiser</a>
        </div>
    </form>
</div>

<div class="stats">
    <?php foreach (['customers' => (array_filter($filters) ? 'Clients uniques affectés' : 'Clients uniques'), 'total' => 'Affectations', 'pending' => 'Tâches en attente',
        'completed' => 'Tâches terminées'] as $key => $label): ?>
        <div class="stat"><strong><?= e($label) ?></strong><div><?= (int) $metrics[$key] ?></div></div>
    <?php endforeach; ?>
    <div class="stat"><strong>Total rapports</strong><div><?= $reportTotal ?></div></div>
    <div class="stat"><strong>Catégories</strong><div><?= count($reasonCategorySummary) ?></div></div>
    <div class="stat"><strong>Total types</strong><div><?= count($reasonTypeSummary) ?></div></div>
    <div class="stat"><strong>Motifs récurrents</strong><div><?= count($recurringReasonSummary) ?></div></div>
    <div class="stat"><strong>Statuts distincts</strong><div><?= count($callStatusSummary) ?></div></div>
    <div class="stat"><strong>Total campagnes</strong><div><?= count($campaignSummary) ?></div></div>
</div>

<div class="grid grid-2" style="margin-top:20px">
    <div class="card">
        <h2>Motifs par catégorie</h2>
        <?php require dirname(__DIR__) . '/partials/chart.php'; renderChart($reasonCategorySummary); ?>
    </div>
    <div class="card">
        <h2>Raisons par type</h2>
        <?php renderChart($reasonTypeSummary); ?>
    </div>
    <div class="card">
        <h2>Motifs les plus récurrents</h2>
        <?php renderChart($recurringReasonSummary); ?>
    </div>
    <div class="card">
        <h2>Statuts des appels</h2>
        <?php renderChart($callStatusSummary); ?>
    </div>
    <div class="card">
        <h2>Rapports par campagne</h2>
        <?php renderChart($campaignSummary); ?>
    </div>
    <?php if (auth()['role'] !== 'agent'): ?>
        <div class="card">
            <h2>Progression des agents</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Agent</th>
                            <th>Total assigné</th>
                            <th>Terminé</th>
                            <th>Progression</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($agentProgress as $progress): ?>
                            <tr>
                                <td><?= e($progress['label']) ?></td>
                                <td><?= e((string) $progress['total']) ?></td>
                                <td><?= e((string) $progress['completed']) ?></td>
                                <td><?= e((string) $progress['percent']) ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
    <div class="card">
        <h2>Derniers rapports</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Campagne</th>
                        <th>Agent</th>
                        <th>Client</th>
                        <th>Statut</th>
                        <th>Raison</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($reports, 0, 10) as $report): ?>
                        <tr>
                            <td><?= e($report['call_date']) ?></td>
                            <td><?= e($report['extra_column_2']) ?></td>
                            <td><?= e($report['agent_name_label']) ?></td>
                            <td><?= e($report['customer_name']) ?></td>
                            <td><?= e($report['call_status']) ?></td>
                            <td><?= e($report['reason_type']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card table-wrap">
    <h2>Taux de traitement par campagne</h2>
    <table>
        <thead><tr><th>Campagne</th><th>Affectations</th><th>Terminées</th><th>Progression</th></tr></thead>
        <tbody>
            <?php foreach ($campaignProgress as $row): ?>
                <tr><td><?= e($row['label']) ?></td><td><?= (int) $row['total'] ?></td>
                    <td><?= (int) $row['completed'] ?></td><td><?= $row['percent'] ?> %</td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="card table-wrap">
    <h2>Évolution de la satisfaction</h2>
    <table>
        <thead><tr><th>Mois</th><th>Appréciations</th><th>Moyenne sur 5</th></tr></thead>
        <tbody>
            <?php foreach ($satisfactionTrend as $row): ?>
                <tr><td><?= e($row['label']) ?></td><td><?= (int) $row['total'] ?></td>
                    <td><?= number_format((float) $row['average'], 2, ',', ' ') ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
