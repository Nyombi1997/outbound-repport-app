<?php
$customerFields = [
    'Customer ID' => $customer['customer_id'] ?? '',
    'Customer Key' => $customer['customer_key'] ?? '',
    'Customer Name' => $customer['customer_name'] ?? '',
    'Service ID' => $customer['service_id'] ?? '',
    'Package' => $customer['gpon_plan'] ?? '',
    'ONT Serial Number' => $customer['ont_serial_number'] ?? '',
    'Start Date' => $customer['start_date'] ?? '',
    'Email Address' => $customer['email_address'] ?? '',
    'Contact' => $customer['contact_number'] ?? '',
    'Address' => $customer['customer_address'] ?? '',
    'Last Top Up Expiry' => $customer['last_top_up_expiry'] ?? '',
    'Days Since Last Top Up' => (string) ($customer['days_since_last_top_up'] ?? ''),
    'Status' => $customer['customer_status'] ?? '',
    'Campagne' => $customer['campaign'] ?? '',
    'Source file' => $customer['source_file'] ?? '',
    'Last loaded at' => $customer['last_loaded_at'] ?? '',
];
?>

<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Fiche client</h1>
            <p><?= e($customer['customer_id']) ?></p>
        </div>
        <a class="btn btn-light" href="<?= url('/customers') ?>">Retour</a>
    </div>

    <div class="info-grid">
        <?php foreach ($customerFields as $label => $value): ?>
            <div class="info-box">
                <span><?= e($label) ?></span>
                <strong><?= e((string) ($value !== '' ? $value : '-')) ?></strong>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card">
    <h2>Evolution du client</h2>
    <div class="timeline">
        <?php foreach ($history as $row): ?>
            <div class="timeline-item">
                <div>
                    <strong><?= e($row['source']) ?></strong>
                    <span><?= e($row['created_at']) ?><?= !empty($row['created_by_name']) ? ' - ' . e($row['created_by_name']) : '' ?></span>
                </div>
                <?php $payload = json_decode((string) ($row['payload_json'] ?? ''), true) ?: []; ?>
                <div class="timeline-details">
                    <?php foreach ($payload as $key => $value): ?>
                        <?php if (is_scalar($value) || $value === null): ?>
                            <span><b><?= e((string) $key) ?>:</b> <?= e((string) ($value ?? '')) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($history)): ?>
            <p>Aucun historique disponible.</p>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-2">
    <div class="card table-wrap">
        <h2>Imports / Uploads</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Agent</th>
                    <th>Campagne</th>
                    <th>Status</th>
                    <th>Progression</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($workItems as $item): ?>
                    <tr>
                        <td><?= e($item['updated_at'] ?? $item['created_at'] ?? '') ?></td>
                        <td><?= e($item['assigned_agent']) ?></td>
                        <td><?= e($item['campaign']) ?></td>
                        <td><?= e($item['customer_status']) ?></td>
                        <td><span class="badge <?= $item['progress_status'] === 'completed' ? 'badge-ok' : 'badge-wait' ?>"><?= $item['progress_status'] === 'completed' ? 'Rapport fait' : 'En attente' ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card table-wrap">
        <h2>Rapports saisis</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Agent</th>
                    <th>Status appel</th>
                    <th>Raison</th>
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr>
                        <td><?= e($report['call_date']) ?></td>
                        <td><?= e($report['agent_name_label']) ?></td>
                        <td><?= e($report['call_status']) ?></td>
                        <td><?= e($report['reason_type']) ?></td>
                        <td><?= e($report['customer_feedback']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
