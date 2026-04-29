<?php
$reportData = $report ?? [];
if (!$report && !empty($workItem)) {
    $reportData = [
        'customer_id' => $workItem['customer_id'] ?? '',
        'customer_name' => $workItem['customer_name'] ?? '',
        'package_name' => $workItem['gpon_plan'] ?? '',
        'area' => $workItem['customer_address'] ?? '',
        'contact' => $workItem['contact_number'] ?? '',
        'customer_feedback' => '',
        'ont_serial_number' => $workItem['ont_serial_number'] ?? '',
        'extra_column_2' => $workItem['campaign'] ?? '',
    ];
}
?>
<div class="card">
    <h1><?= $report ? 'Modifier le rapport' : 'Saisir un rapport' ?></h1>
    <form method="POST" action="<?= url($report ? '/reports/update' : '/reports/store') ?>" class="grid grid-3">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <?php if ($report): ?><input type="hidden" name="id" value="<?= e((string) $report['id']) ?>"><?php endif; ?>
        <?php if (!$report && !empty($workItem)): ?><input type="hidden" name="work_item_id" value="<?= e((string) $workItem['id']) ?>"><?php endif; ?>
        <div>
            <label>Campagne</label>
            <?php if (!$report && !empty($workItem)): ?>
                <input type="hidden" name="extra_column_2" value="<?= e($reportData['extra_column_2'] ?? '') ?>">
            <?php endif; ?>
            <select name="extra_column_2" required <?= (!$report && !empty($workItem)) ? 'disabled' : '' ?>>
                <option value="">Choisir une campagne</option>
                <?php foreach ($campaigns as $campaign): ?>
                    <option value="<?= e($campaign['value']) ?>" <?= ($reportData['extra_column_2'] ?? '') === $campaign['value'] ? 'selected' : '' ?>>
                        <?= e($campaign['value']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div><label>Date appel</label><input type="date" name="call_date" value="<?= e($reportData['call_date'] ?? date('Y-m-d')) ?>" required></div>
        <div><label>Annee</label><input type="number" name="year" value="<?= e((string) ($reportData['year'] ?? date('Y'))) ?>"></div>
        <div><label>Mois numero</label><input type="number" name="month_number" value="<?= e((string) ($reportData['month_number'] ?? date('n'))) ?>"></div>
        <div><label>Mois libelle</label><input type="text" name="month_label" value="<?= e($reportData['month_label'] ?? '') ?>"></div>
        <div><label>Agent name</label><input type="text" name="agent_name" value="<?= e($reportData['agent_name'] ?? auth()['full_name']) ?>"></div>
        <div><label>Customer ID</label><input type="text" name="customer_id" value="<?= e($reportData['customer_id'] ?? '') ?>"></div>
        <div><label>Customer name</label><input type="text" name="customer_name" value="<?= e($reportData['customer_name'] ?? '') ?>"></div>
        <div><label>Package</label><input type="text" name="package_name" value="<?= e($reportData['package_name'] ?? '') ?>"></div>
        <div><label>Area</label><input type="text" name="area" value="<?= e($reportData['area'] ?? '') ?>"></div>
        <div><label>Category</label><input type="text" name="category" value="<?= e($reportData['category'] ?? '') ?>"></div>
        <div><label>Month code</label><input type="text" name="month_code" value="<?= e($reportData['month_code'] ?? '') ?>"></div>
        <div><label>Contact</label><input type="text" name="contact" value="<?= e($reportData['contact'] ?? '') ?>"></div>
        <div>
            <label>Status appel</label>
            <select name="call_status">
                <?php foreach ($callStatuses as $status): ?>
                    <option value="<?= e($status['value']) ?>" <?= ($reportData['call_status'] ?? '') === $status['value'] ? 'selected' : '' ?>><?= e($status['value']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div><label>Channel</label><input type="text" name="channel" value="<?= e($reportData['channel'] ?? '') ?>"></div>
        <div><label>Customer gender</label><input type="text" name="customer_gender" value="<?= e($reportData['customer_gender'] ?? '') ?>"></div>
        <div><label>Calls tentative</label><input type="number" name="call_attempts" value="<?= e((string) ($reportData['call_attempts'] ?? 1)) ?>"></div>
        <div><label>Month of churn</label><input type="text" name="month_of_churn" value="<?= e($reportData['month_of_churn'] ?? '') ?>"></div>
        <div><label>Customer availability</label><input type="text" name="customer_availability" value="<?= e($reportData['customer_availability'] ?? '') ?>"></div>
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
        <div><label>ONT serial number</label><input type="text" name="ont_serial_number" value="<?= e($reportData['ont_serial_number'] ?? '') ?>"></div>
        <div><label>Colonne3</label><input type="text" name="extra_column_3" value="<?= e($reportData['extra_column_3'] ?? '') ?>"></div>
        <div style="grid-column:1/-1"><button type="submit"><?= $report ? 'Mettre a jour' : 'Enregistrer' ?></button></div>
    </form>
</div>

<script>
const reasonGroups = <?= json_encode($reasonTypes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const reasonCategory = document.getElementById('reason_category');
const reasonType = document.getElementById('reason_type');
const selectedReasonType = <?= json_encode($reportData['reason_type'] ?? '') ?>;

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

reasonCategory.addEventListener('change', renderReasonTypes);
renderReasonTypes();
</script>
