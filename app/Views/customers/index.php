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

<?php if ($manage): ?>
    <form id="customer-assignment" class="card grid grid-3" method="post"
          action="<?= e(url('/customers/assign?' . http_build_query($filters + ['page' => $page]))) ?>"
          data-assignment-form data-result-count="<?= $resultCount ?>">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="all_results" value="0">
        <input type="hidden" name="result_count" value="<?= $resultCount ?>">
        <?php require dirname(__DIR__) . '/partials/assignment_fields.php'; ?>
        <div>
            <label>Campagne d’affectation
                <select name="target_campaign" required>
                    <option value="">Choisir une campagne</option>
                    <?php foreach ($assignmentCampaigns as $campaign): ?>
                        <option value="<?= e($campaign['value']) ?>"><?= e($campaign['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <div>
            <label class="checkbox-line"><input type="checkbox" name="transfer" value="1"> Réaffecter les tâches déjà confiées à un autre agent</label>
            <div class="actions">
                <output data-selected-count aria-live="polite">0 sélectionné</output>
                <button type="button" class="btn-light" data-select-results>Sélectionner les <?= $resultCount ?> résultats filtrés</button>
                <button type="submit">Affecter à un agent</button>
            </div>
        </div>
    </form>
<?php endif; ?>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <?php if ($manage): ?>
                    <th><input type="checkbox" form="customer-assignment" data-select-page aria-label="Sélectionner la page"></th>
                <?php endif; ?>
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
                    <?php if ($manage): ?>
                        <td><input type="checkbox" form="customer-assignment" name="customer_ids[]" data-assignment-item
                                   value="<?= e($customer['customer_id']) ?>" aria-label="Sélectionner <?= e($customer['customer_id']) ?>"></td>
                    <?php endif; ?>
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
