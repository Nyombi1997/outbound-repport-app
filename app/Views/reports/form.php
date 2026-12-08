<?php
$reportData = $report ?? [];
$callAttempts = (int) ($reportData['call_attempts'] ?? 1);
$maxCallAttempts = \App\Models\Report::MAX_CALL_ATTEMPTS;
$monthNames = [
    1 => 'janvier',
    2 => 'février',
    3 => 'mars',
    4 => 'avril',
    5 => 'mai',
    6 => 'juin',
    7 => 'juillet',
    8 => 'août',
    9 => 'septembre',
    10 => 'octobre',
    11 => 'novembre',
    12 => 'décembre',
];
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

if (!$report && !empty($workItem)) {
    $reportData = [
        'call_date' => date('Y-m-d'),
        'year' => date('Y'),
        'month_number' => date('n'),
        'month_label' => $monthNames[(int) date('n')],
        'agent_name' => auth()['full_name'],
        'customer_id' => $workItem['customer_id'] ?? '',
        'customer_name' => $workItem['customer_name'] ?? '',
        'package_name' => $workItem['gpon_plan'] ?? '',
        'category' => trim((string) ($workItem['days_since_last_top_up'] ?? '')) . ' jours',
        'contact' => $formatDrcPhone($workItem['contact_number'] ?? ''),
        'ont_serial_number' => $workItem['ont_serial_number'] ?? '',
        'extra_column_2' => $workItem['campaign'] ?? '',
        'extra_column_3' => $workItem['customer_address'] ?? '',
    ];
}

if (!empty($reportData['work_item_customer_address']) && empty($reportData['extra_column_3'])) {
    $reportData['extra_column_3'] = $reportData['work_item_customer_address'];
}

$automaticFields = [
    'Campagne' => $reportData['extra_column_2'] ?? '',
    'Date d’appel' => $reportData['call_date'] ?? date('Y-m-d'),
    'Année' => (string) ($reportData['year'] ?? date('Y')),
    'Mois' => $reportData['month_label'] ?? $monthNames[(int) date('n')],
    'Agent' => $reportData['agent_name'] ?? auth()['full_name'],
    'Identifiant client' => $reportData['customer_id'] ?? '',
    'Nom du client' => $reportData['customer_name'] ?? '',
    'Adresse' => $reportData['extra_column_3'] ?? '',
    'Catégorie' => $reportData['category'] ?? '',
    'Numéro de série ONT' => $reportData['ont_serial_number'] ?? '',
];
?>

<?php if (!$report && empty($workItem)): ?>
    <div class="card">
        <h1>Saisir un rapport</h1>
        <form method="GET" action="<?= url('/reports/create') ?>" class="grid grid-3" data-loading-form>
        <?= get_form_route('/reports/create') ?>
            <div>
                <label>Campagne</label>
                <select name="campaign" required>
                    <option value="">Choisir une campagne</option>
                    <?php foreach ($campaigns as $campaign): ?>
                        <option value="<?= e($campaign['value']) ?>" <?= ($selectedCampaign ?? '') === $campaign['value'] ? 'selected' : '' ?>>
                            <?= e($campaign['value']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="align-self:end"><button type="submit">Afficher les lignes</button></div>
        </form>
    </div>

    <?php if (($selectedCampaign ?? '') !== ''): ?>
        <div class="card table-wrap">
            <h2>Lignes de la campagne</h2>
            <table>
                <thead>
                    <tr>
                        <th>Identifiant client</th>
                        <th>Client</th>
                        <th>Contact</th>
                        <th>Jours depuis la dernière recharge</th>
                        <th>Progression</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($workItems as $item): ?>
                        <tr class="<?= $item['progress_status'] === 'completed' ? 'row-done' : '' ?>">
                            <td><?= e($item['customer_id']) ?></td>
                            <td><?= e($item['customer_name']) ?></td>
                            <td><?= e($formatDrcPhone($item['contact_number'])) ?></td>
                            <td><?= e((string) $item['days_since_last_top_up']) ?> jours</td>
                            <td><span class="badge <?= $item['progress_status'] === 'completed' ? 'badge-ok' : 'badge-wait' ?>"><?= $item['progress_status'] === 'completed' ? 'Rapport fait' : 'En attente' ?></span></td>
                            <td>
                                <?php if ($item['progress_status'] !== 'completed'): ?>
                                    <a class="btn btn-light" href="<?= url('/reports/create?work_item_id=' . $item['id']) ?>">Rapport</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="card report-form-card">
        <h1><?= $report ? 'Modifier le rapport' : 'Rapport de la ligne' ?></h1>
        <div class="info-grid">
            <?php foreach ($automaticFields as $label => $value): ?>
                <div class="info-box">
                    <span><?= e($label) ?></span>
                    <strong><?= e((string) $value) ?></strong>
                </div>
            <?php endforeach; ?>
            <div class="info-box contact-box">
                <span>Contact</span>
                <strong id="contactValue"><?= e($reportData['contact'] ?? '') ?></strong>
                <button type="button" class="btn btn-light copy-btn" data-copy="<?= e($reportData['contact'] ?? '') ?>">Copier</button>
            </div>
        </div>

        <form method="POST" action="<?= url($report ? '/reports/update' : '/reports/store') ?>" class="grid grid-3 report-entry-form">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <?php if ($report): ?><input type="hidden" name="id" value="<?= e((string) $report['id']) ?>"><?php endif; ?>
            <?php if (!$report && !empty($workItem)): ?><input type="hidden" name="work_item_id" value="<?= e((string) $workItem['id']) ?>"><?php endif; ?>

            <?php if ($report): ?>
                <input type="hidden" name="call_date" value="<?= e($reportData['call_date'] ?? date('Y-m-d')) ?>">
                <input type="hidden" name="customer_id" value="<?= e($reportData['customer_id'] ?? '') ?>">
                <input type="hidden" name="customer_name" value="<?= e($reportData['customer_name'] ?? '') ?>">
                <input type="hidden" name="agent_name" value="<?= e($reportData['agent_name'] ?? auth()['full_name']) ?>">
                <input type="hidden" name="category" value="<?= e($reportData['category'] ?? '') ?>">
                <input type="hidden" name="contact" value="<?= e($reportData['contact'] ?? '') ?>">
                <input type="hidden" name="ont_serial_number" value="<?= e($reportData['ont_serial_number'] ?? '') ?>">
                <input type="hidden" name="extra_column_2" value="<?= e($reportData['extra_column_2'] ?? '') ?>">
                <input type="hidden" name="extra_column_3" value="<?= e($reportData['extra_column_3'] ?? '') ?>">
            <?php endif; ?>

            <div>
                <label>Package</label>
                <select name="package_name">
                    <option value="">Choisir</option>
                    <?php if (!empty($reportData['package_name']) && !in_array($reportData['package_name'], array_column($packages, 'value'), true)): ?>
                        <option value="<?= e($reportData['package_name']) ?>" selected><?= e($reportData['package_name']) ?></option>
                    <?php endif; ?>
                    <?php foreach ($packages as $package): ?>
                        <option value="<?= e($package['value']) ?>" <?= ($reportData['package_name'] ?? '') === $package['value'] ? 'selected' : '' ?>><?= e($package['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Zone</label>
                <select name="area">
                    <option value="">Choisir</option>
                    <?php foreach ($areas as $area): ?>
                        <option value="<?= e($area['value']) ?>" <?= ($reportData['area'] ?? '') === $area['value'] ? 'selected' : '' ?>><?= e($area['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Statut de l’appel</label>
                <select name="call_status">
                    <?php foreach ($callStatuses as $status): ?>
                        <option value="<?= e($status['value']) ?>" <?= ($reportData['call_status'] ?? '') === $status['value'] ? 'selected' : '' ?>><?= e($status['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Canal</label>
                <select name="channel">
                    <option value="">Choisir</option>
                    <?php foreach ($channels as $channel): ?>
                        <option value="<?= e($channel['value']) ?>" <?= ($reportData['channel'] ?? '') === $channel['value'] ? 'selected' : '' ?>><?= e($channel['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Genre du client</label>
                <select name="customer_gender">
                    <option value="">Choisir</option>
                    <?php foreach ($customerGenders as $gender): ?>
                        <option value="<?= e($gender['value']) ?>" <?= ($reportData['customer_gender'] ?? '') === $gender['value'] ? 'selected' : '' ?>><?= e($gender['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="call_attempts">Tentatives d’appel</label>
                <div class="call-attempts-counter">
                    <button type="button" class="btn-light" data-step="-1" aria-label="Diminuer le nombre de tentatives" <?= $callAttempts <= 1 ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-minus" aria-hidden="true"></i>
                    </button>
                    <input type="number" id="call_attempts" name="call_attempts" value="<?= $callAttempts ?>" min="1" max="<?= $maxCallAttempts ?>" readonly aria-live="polite">
                    <button type="button" class="btn-light" data-step="1" aria-label="Augmenter le nombre de tentatives" <?= $callAttempts >= $maxCallAttempts ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div style="grid-column:1/-1">
                <label>Commentaire du client</label>
                <textarea name="customer_feedback"><?= e($reportData['customer_feedback'] ?? '') ?></textarea>
            </div>
            <div>
                <label>Catégorie de motif</label>
                <select name="reason_category" id="reason_category">
                    <?php foreach ($reasonCategories as $category): ?>
                        <option value="<?= e($category['value']) ?>" <?= ($reportData['reason_category'] ?? '') === $category['value'] ? 'selected' : '' ?>><?= e($category['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Motif</label>
                <select name="reason_type" id="reason_type" data-selected-reason-type="<?= e($reportData['reason_type'] ?? '') ?>"></select>
            </div>
            <div><label>Motif secondaire (facultatif)</label><input type="text" name="reason_type2" value="<?= e($reportData['reason_type2'] ?? '') ?>"></div>
            <div><label>Responsable</label><input type="text" name="owner_name" value="<?= e($reportData['owner_name'] ?? '') ?>"></div>
            <label>Niveau d’appréciation
                <select name="satisfaction_level">
                    <?php foreach (\App\Services\CustomerLifetime::SATISFACTION as $level => $label): ?>
                        <option value="<?= $level ?: '' ?>" <?= (int) ($reportData['satisfaction_level'] ?? 0) === $level ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div><label>Référence du dossier</label><input type="text" name="case_reference" value="<?= e($reportData['case_reference'] ?? '') ?>"></div>
            <div style="grid-column:1/-1"><button type="submit"><?= $report ? 'Mettre à jour' : 'Enregistrer le rapport' ?></button></div>
        </form>
    </div>

    <script type="application/json" id="reasonGroupsData"><?= json_encode($reasonTypes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endif; ?>
