<?php
use App\Services\CustomerLifetime;

$todayDate = $today->format('Y-m-d');
$customerPath = '/customers/show?' . http_build_query(['customer_id' => $customer['customer_id']]);
$age = $start ? (new DateTimeImmutable($start))->diff($today) : null;
$points = [];
foreach (array_reverse($reports) as $report) {
    if (!empty($report['satisfaction_level']) && CustomerLifetime::validDate($report['call_date'])) {
        $points[] = ['date' => $report['call_date'], 'level' => (int) $report['satisfaction_level']];
    }
}
$lastLevel = $points ? end($points)['level'] : 0;
$groups = [];
$options = ['campaign' => [], 'agent' => [], 'status' => []];
foreach ($allEvents as $event) {
    foreach ($options as $key => $_) {
        if ($event[$key] !== '') {
            $options[$key][$event[$key]] = $key === 'agent'
                ? ($event['agent_label'] ?: $event[$key]) : $event[$key];
        }
    }
}
foreach ($events as $event) {
    $groups[substr($event['date'], 0, 10)][] = $event;
}
$todayGroup = $groups[$todayDate] ?? [];
unset($groups[$todayDate]);
if ($start && $start !== $todayDate && !isset($groups[$start])) {
    $groups[$start] = [];
    ksort($groups);
}
?>

<section class="card">
    <div class="section-heading">
        <div>
            <h1><?= e($customer['customer_name'] ?: 'Fiche client') ?></h1>
            <p>Identifiant client <?= e($customer['customer_id']) ?></p>
        </div>
        <a class="btn btn-light" href="<?= e(url('/customers')) ?>">Retour aux clients</a>
    </div>
    <dl class="info-grid">
        <?php foreach ([
            'Début de la relation' => $start,
            'Ancienneté' => $age ? $age->format('%y an(s), %m mois et %d jour(s)') : null,
            'Statut actuel' => $customer['customer_status'],
            'Package actuel' => $customer['gpon_plan'],
            'Dernière interaction' => $reports[0]['call_date'] ?? null,
            'Dernier rapport enregistré' => $reports ? max(array_column($reports, 'created_at')) : null,
            'Interactions enregistrées' => count($reports),
            'Dernière appréciation connue' => CustomerLifetime::SATISFACTION[$lastLevel],
        ] as $label => $value): ?>
            <div><dt><?= e($label) ?></dt><dd><?= e((string) ($value ?? '')) ?: ($value === 0 ? '0' : '—') ?></dd></div>
        <?php endforeach; ?>
    </dl>
    <?php if ($canCorrect): ?>
        <details>
            <summary>Corriger la date de début</summary>
            <form class="actions inline-form" method="POST" action="<?= e(url('/customers/start-date')) ?>" data-loading-form>
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="customer_id" value="<?= e($customer['customer_id']) ?>">
                <label>Date de début <input type="date" name="start_date" value="<?= e($start) ?>" max="<?= e($todayDate) ?>" required></label>
                <button type="submit">Enregistrer</button>
            </form>
        </details>
    <?php endif; ?>
    <details>
        <summary>Coordonnées et abonnement</summary>
        <dl class="info-grid">
        <?php foreach ([
            'Clé client' => $customer['customer_key'], 'Numéro de série ONT' => $customer['ont_serial_number'],
            'Campagne actuelle' => $customer['campaign'], 'Identifiant du service' => $customer['service_id'], 'Téléphone' => $customer['contact_number'],
            'Adresse e-mail' => $customer['email_address'], 'Adresse' => $customer['customer_address'],
            'Échéance connue' => $customer['last_top_up_expiry'], 'Dernière importation' => $customer['last_loaded_at'],
        ] as $label => $value): ?>
            <div><dt><?= e($label) ?></dt><dd><?= e($value) ?: '—' ?></dd></div>
        <?php endforeach; ?>
        </dl>
    </details>
</section>

<section class="card" aria-labelledby="lifetime-title">
    <h2 id="lifetime-title">Évolution du client</h2>
    <form class="grid grid-3 timeline-filters" method="GET" action="<?= e(url('/customers/show')) ?>" data-loading-form>
        <?= get_form_route('/customers/show') ?>
        <input type="hidden" name="customer_id" value="<?= e($customer['customer_id']) ?>">
        <?php foreach ([
            'period' => ['Période', ['' => 'Toute la relation', '30' => '30 derniers jours', '3' => '3 derniers mois', '6' => '6 derniers mois', '12' => '12 derniers mois', 'custom' => 'Période personnalisée']],
            'type' => ['Type d’événement', ['' => 'Tous'] + CustomerLifetime::TYPES],
            'campaign' => ['Campagne', ['' => 'Toutes'] + $options['campaign']],
            'agent' => ['Agent', ['' => 'Tous'] + $options['agent']],
            'level' => ['Appréciation', ['' => 'Toutes'] + CustomerLifetime::SATISFACTION],
            'status' => ['Statut du client', ['' => 'Tous'] + $options['status']],
        ] as $name => [$label, $choices]): ?>
            <label><?= e($label) ?>
                <select name="<?= e($name) ?>">
                    <?php foreach ($choices as $value => $text): ?>
                        <option value="<?= e((string) $value) ?>" <?= (string) $value === $filters[$name] ? 'selected' : '' ?>><?= e((string) $text) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endforeach; ?>
        <label>Du <input type="date" name="from" value="<?= e($filters['from']) ?>"></label>
        <label>Au <input type="date" name="to" value="<?= e($filters['to']) ?>"></label>
        <div class="actions filter-actions">
            <button type="submit">Filtrer</button>
            <a class="btn btn-light" href="<?= e(url($customerPath)) ?>">Réinitialiser</a>
        </div>
    </form>
    <div class="actions timeline-controls" aria-label="Navigation dans la chronologie">
        <button type="button" class="btn-light" data-timeline-scroll="start">Début</button>
        <button type="button" class="btn-light" data-timeline-scroll="left" aria-label="Événements précédents"><i class="fa fa-chevron-left" aria-hidden="true"></i></button>
        <button type="button" class="btn-light" data-timeline-scroll="right" aria-label="Événements suivants"><i class="fa fa-chevron-right" aria-hidden="true"></i></button>
        <button type="button" class="btn-light" data-timeline-scroll="end">Aujourd’hui</button>
    </div>
    <?php if (!$events): ?><p>Aucun événement pour ces critères.</p><?php endif; ?>
    <div class="timeline-scroll" tabindex="0" aria-label="Chronologie horizontale">
        <ol class="lifetime-track">
            <?php foreach ($groups + [$todayDate => $todayGroup] as $day => $dayEvents): ?>
                <li<?= $day === $start ? ' data-timeline-start' : '' ?>>
                    <time datetime="<?= e($day) ?>"><?= $day === $todayDate ? 'Aujourd’hui · ' : ($day === $start ? 'Début · ' : '') ?><?= e((new DateTimeImmutable($day))->format('d/m/Y')) ?></time>
                    <?php foreach ($dayEvents as $event): ?>
                        <?php $label = CustomerLifetime::TYPES[$event['type']]; ?>
                        <button type="button" class="timeline-event level-<?= e($event['level']) ?>" data-event-dialog>
                            <strong><?= e($label) ?></strong>
                            <?php if ($event['campaign'] !== ''): ?><small><?= e($event['campaign']) ?></small><?php endif; ?>
                        </button>
                        <template>
                            <h3><?= e($label) ?></h3>
                            <dl>
                                <?php foreach (['Date' => $event['date'], 'Campagne' => $event['campaign'], 'Agent' => $event['agent_label'], 'Statut du client' => $event['status']] + $event['details'] as $key => $value): ?>
                                    <?php if ($value !== null && $value !== ''): ?><dt><?= e($key) ?></dt><dd><?= e((string) $value) ?></dd><?php endif; ?>
                                <?php endforeach; ?>
                            </dl>
                        </template>
                    <?php endforeach; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
    <dialog class="timeline-dialog" aria-labelledby="event-dialog-title">
        <div id="event-dialog-title" data-event-detail></div>
        <form method="dialog"><button>Fermer</button></form>
    </dialog>
</section>

<section class="card">
    <h2>Évolution de l’appréciation</h2>
    <?php if (!$points): ?>
        <p>Aucune appréciation renseignée.</p>
    <?php else: ?>
        <?php
        $trend = count($points) < 2 ? 'Données insuffisantes' : match ($lastLevel <=> $points[0]['level']) {
            1 => 'En amélioration', -1 => 'En baisse', default => 'Stable entre la première et la dernière mesure',
        };
        ?>
        <p><span class="badge level-<?= $lastLevel ?>"><?= e(CustomerLifetime::SATISFACTION[$lastLevel]) ?></span> · <?= e($trend) ?></p>
        <canvas class="satisfaction-chart" role="img" aria-label="Appréciation de 1 à 5 au fil du temps"
            data-satisfaction="<?= e(json_encode($points, JSON_THROW_ON_ERROR)) ?>"></canvas>
        <details>
            <summary>Afficher les mesures</summary>
            <div class="table-wrap">
                <table><thead><tr><th>Date</th><th>Appréciation</th></tr></thead><tbody>
                <?php foreach ($points as $point): ?>
                    <tr><td><?= e($point['date']) ?></td><td><span class="badge level-<?= $point['level'] ?>"><?= e(CustomerLifetime::SATISFACTION[$point['level']]) ?></span></td></tr>
                <?php endforeach; ?>
                </tbody></table>
            </div>
        </details>
    <?php endif; ?>
</section>
