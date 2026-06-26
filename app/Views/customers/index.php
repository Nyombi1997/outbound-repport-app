<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Clients</h1>
            <p>Total: <?= count($customers) ?></p>
        </div>
    </div>

    <form method="GET" action="<?= url('/customers') ?>" class="grid grid-3">
        <div>
            <label>Customer ID</label>
            <input type="text" name="customer_id" value="<?= e((string) $filters['customer_id']) ?>">
        </div>
        <div>
            <label>Customer name</label>
            <input type="text" name="customer_name" value="<?= e((string) $filters['customer_name']) ?>">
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
        <div style="align-self:end"><button type="submit"><i class="fa fa-search" aria-hidden="true"></i> Filtrer</button></div>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Customer</th>
                <th>Service ID</th>
                <th>Package</th>
                <th>Contact</th>
                <th>Adresse</th>
                <th>Campagne</th>
                <th>Dernier chargement</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= e($customer['customer_id']) ?></td>
                    <td><?= e($customer['customer_name']) ?></td>
                    <td><?= e($customer['service_id']) ?></td>
                    <td><?= e($customer['gpon_plan']) ?></td>
                    <td><?= e($customer['contact_number']) ?></td>
                    <td><?= e($customer['customer_address']) ?></td>
                    <td><?= e($customer['campaign']) ?></td>
                    <td><?= e($customer['last_loaded_at'] ?? $customer['updated_at'] ?? '') ?></td>
                    <td><a class="btn btn-light" href="<?= url('/customers/show?customer_id=' . urlencode($customer['customer_id'])) ?>">Fiche</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
