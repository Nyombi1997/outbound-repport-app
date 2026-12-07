<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Clients</h1>
            <p><?= min(50, count($customers)) ?> sur cette page</p>
        </div>
    </div>

    <form method="GET" action="<?= url('/customers') ?>" class="grid grid-3" data-loading-form>
        <?= get_form_route('/customers') ?>
        <div>
            <label>Identifiant client</label>
            <input type="text" name="customer_id" value="<?= e((string) $filters['customer_id']) ?>">
        </div>
        <div>
            <label>Nom du client</label>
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
        <div style="align-self:end"><button type="submit"><i class="fa fa-search" aria-hidden="true"></i> Filtrer</button><a class="btn btn-light" href="<?= url('/customers') ?>">Réinitialiser</a>
        </div>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Identifiant client</th>
                <th>Client</th>
                <th>Identifiant du service</th>
                <th>Package</th>
                <th>Contact</th>
                <th>Adresse</th>
                <th>Campagne</th>
                <th>Dernier chargement</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($customers, 0, 50) as $customer): ?>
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

<?php
$hasNext = count($customers) > 50;
$listPath = '/customers';
require dirname(__DIR__) . '/partials/pagination.php';
?>
