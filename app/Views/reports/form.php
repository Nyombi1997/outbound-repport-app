<?php
$reportData = $report ?? [];
$monthNames = [
    1 => 'janvier',
    2 => 'fevrier',
    3 => 'mars',
    4 => 'avril',
    5 => 'mai',
    6 => 'juin',
    7 => 'juillet',
    8 => 'aout',
    9 => 'septembre',
    10 => 'octobre',
    11 => 'novembre',
    12 => 'decembre',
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
        'category' => trim((string) ($workItem['days_since_last_top_up'] ?? '')) . ' Days',
        'contact' => $formatDrcPhone($workItem['contact_number'] ?? ''),
        'ont_serial_number' => $workItem['ont_serial_number'] ?? '',
        'extra_column_2' => $workItem['campaign'] ?? '',
    ];
}

$automaticFields = [
    'Campagne' => $reportData['extra_column_2'] ?? '',
    'Date appel' => $reportData['call_date'] ?? date('Y-m-d'),
    'Annee' => (string) ($reportData['year'] ?? date('Y')),
    'Mois' => $reportData['month_label'] ?? $monthNames[(int) date('n')],
    'Agent Name' => $reportData['agent_name'] ?? auth()['full_name'],
    'Customer ID' => $reportData['customer_id'] ?? '',
    'Customer Name' => $reportData['customer_name'] ?? '',
    'Category' => $reportData['category'] ?? '',
    'ONT serial number' => $reportData['ont_serial_number'] ?? '',
];
?>

<?php if (!$report && empty($workItem)): ?>
    <div class="card">
        <h1>Saisir un rapport</h1>
        <form method="GET" action="<?= url('/reports/create') ?>" class="grid grid-3">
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
                        <th>Customer ID</th>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>Days Since Last Top Up</th>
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
                            <td><?= e((string) $item['days_since_last_top_up']) ?> Days</td>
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
            <?php endif; ?>

            <div>
                <label>Package</label>
                <select name="package_name">
                    <option value="">Choisir</option>
                    <?php foreach ($packages as $package): ?>
                        <option value="<?= e($package['value']) ?>" <?= ($reportData['package_name'] ?? '') === $package['value'] ? 'selected' : '' ?>><?= e($package['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Area</label>
                <select name="area">
                    <option value="">Choisir</option>
                    <?php foreach ($areas as $area): ?>
                        <option value="<?= e($area['value']) ?>" <?= ($reportData['area'] ?? '') === $area['value'] ? 'selected' : '' ?>><?= e($area['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Status appel</label>
                <select name="call_status">
                    <?php foreach ($callStatuses as $status): ?>
                        <option value="<?= e($status['value']) ?>" <?= ($reportData['call_status'] ?? '') === $status['value'] ? 'selected' : '' ?>><?= e($status['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Channel</label>
                <select name="channel">
                    <option value="">Choisir</option>
                    <?php foreach ($channels as $channel): ?>
                        <option value="<?= e($channel['value']) ?>" <?= ($reportData['channel'] ?? '') === $channel['value'] ? 'selected' : '' ?>><?= e($channel['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Customer gender</label>
                <select name="customer_gender">
                    <option value="">Choisir</option>
                    <?php foreach ($customerGenders as $gender): ?>
                        <option value="<?= e($gender['value']) ?>" <?= ($reportData['customer_gender'] ?? '') === $gender['value'] ? 'selected' : '' ?>><?= e($gender['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div><label>Calls tentative</label><input type="number" name="call_attempts" value="<?= e((string) ($reportData['call_attempts'] ?? 1)) ?>"></div>
            <div><label>Month of churn</label><input type="text" name="month_of_churn" value="<?= e($reportData['month_of_churn'] ?? '') ?>"></div>
            <div>
                <label class="required">Customer availability</label>
                <select name="customer_availability" required>
                    <option value="">Choisir</option>
                    <?php foreach ($customerAvailabilities as $availability): ?>
                        <option value="<?= e($availability['value']) ?>" <?= ($reportData['customer_availability'] ?? '') === $availability['value'] ? 'selected' : '' ?>>
                            <?= e($availability['value']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="grid-column:1/-1">
                <label>Feedback client / verbatim</label>
                <textarea name="customer_feedback"><?= e($reportData['customer_feedback'] ?? '') ?></textarea>
            </div>
            <div>
                <label>Reasons category</label>
                <select name="reason_category" id="reason_category">
                    <?php foreach ($reasonCategories as $category): ?>
                        <option value="<?= e($category['value']) ?>" <?= ($reportData['reason_category'] ?? '') === $category['value'] ? 'selected' : '' ?>><?= e($category['value']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Reason type</label>
                <select name="reason_type" id="reason_type"></select>
            </div>
            <div><label>Reason type2</label><input type="text" name="reason_type2" value="<?= e($reportData['reason_type2'] ?? '') ?>"></div>
            <div><label>Owner</label><input type="text" name="owner_name" value="<?= e($reportData['owner_name'] ?? '') ?>"></div>
            <div><label>Case reference</label><input type="text" name="case_reference" value="<?= e($reportData['case_reference'] ?? '') ?>"></div>
            <div style="grid-column:1/-1"><button type="submit"><?= $report ? 'Mettre a jour' : 'Enregistrer le rapport' ?></button></div>
        </form>
    </div>

    <script>
    const reasonGroups = <?= json_encode($reasonTypes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const reasonCategory = document.getElementById('reason_category');
    const reasonType = document.getElementById('reason_type');
    const selectedReasonType = <?= json_encode($reportData['reason_type'] ?? '') ?>;
    const copyButton = document.querySelector('.copy-btn');

    function renderReasonTypes() {
        const category = reasonCategory.value;
        const options = reasonGroups[category] || [];
        reasonType.innerHTML = '';
        options.forEach((item) => {
            const option = document.createElement('option');
            option.value = item.value;
            option.textContent = item.value;
            if (item.value === selectedReasonType) {
                option.selected = true;
            }
            reasonType.appendChild(option);
        });
    }

    if (copyButton) {
        copyButton.addEventListener('click', () => {
            const value = copyButton.dataset.copy || '';
            const done = () => {
                copyButton.textContent = 'Copie';
                window.setTimeout(() => copyButton.textContent = 'Copier', 1200);
            };
            const fallbackCopy = () => {
                const textarea = document.createElement('textarea');
                textarea.value = value;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.focus();
                textarea.select();
                document.execCommand('copy');
                textarea.remove();
                done();
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(done).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }
        });
    }

    reasonCategory.addEventListener('change', renderReasonTypes);
    renderReasonTypes();
    </script>
<?php endif; ?>
