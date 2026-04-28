<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Rapports</h1>
            <p>Total: <?= count($reports) ?></p>
        </div>
        <div class="actions">
            <?php if (auth()['role'] === 'agent'): ?>
                <a class="btn" href="<?= url('/reports/create') ?>">Nouveau rapport</a>
            <?php endif; ?>
            <a class="btn btn-light" href="<?= url('/reports/export?' . http_build_query($filters)) ?>">Exporter Excel</a>
        </div>
    </div>

    <form method="GET" action="<?= url('/reports') ?>" class="grid grid-3">
        <div>
            <label>Annee</label>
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
        <div style="align-self:end"><button type="submit">Appliquer</button></div>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Campagne</th>
                <th>Agent</th>
                <th>Customer ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Reasons category</th>
                <th>Reason type</th>
                <th>Tentatives</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $report): ?>
                <tr>
                    <td><?= e($report['call_date']) ?></td>
                    <td><?= e($report['extra_column_2']) ?></td>
                    <td><?= e($report['agent_name_label']) ?></td>
                    <td><?= e($report['customer_id']) ?></td>
                    <td><?= e($report['customer_name']) ?></td>
                    <td><?= e($report['call_status']) ?></td>
                    <td><?= e($report['reason_category']) ?></td>
                    <td><?= e($report['reason_type']) ?></td>
                    <td><?= e((string) $report['call_attempts']) ?></td>
                    <td>
                        <?php if (auth()['role'] === 'agent' && (int) $report['agent_user_id'] === (int) auth()['id']): ?>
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
