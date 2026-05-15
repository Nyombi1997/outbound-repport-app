<div class="card">
    <h1>Parametrage des listes</h1>
    <p>Les admins et le super utilisateur peuvent ajouter, modifier ou supprimer les listes utilisees dans les formulaires.</p>
</div>

<div class="grid grid-3">
    <?php
    $sections = [
        'Campagnes' => ['type' => 'campaign', 'rows' => $campaigns, 'showParent' => false],
        'Channels' => ['type' => 'channel', 'rows' => $channels, 'showParent' => false],
        'Packages' => ['type' => 'package', 'rows' => $packages, 'showParent' => false],
        'Areas' => ['type' => 'area', 'rows' => $areas, 'showParent' => false],
        'Customer gender' => ['type' => 'customer_gender', 'rows' => $customerGenders, 'showParent' => false],
    ];

    if ($canManageAllLookups) {
        $sections += [
            "Status d'appel" => ['type' => 'call_status', 'rows' => $callStatuses, 'showParent' => false],
            'Raisons par categorie' => ['type' => 'reason_category', 'rows' => $reasonCategories, 'showParent' => false],
            'Types de raison' => ['type' => 'reason_type', 'rows' => $reasonTypes, 'showParent' => true],
        ];
    }
    ?>
    <?php foreach ($sections as $title => $meta): ?>
        <div class="card">
            <h2><?= e($title) ?></h2>
            <form method="POST" action="<?= url('/lookups/store') ?>">
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="type" value="<?= e($meta['type']) ?>">
                <?php if ($meta['showParent']): ?>
                    <div>
                        <label>Parent (categorie)</label>
                        <input type="text" name="parent_value">
                    </div>
                <?php endif; ?>
                <div>
                    <label><?= $meta['type'] === 'campaign' ? 'Nom de la campagne' : 'Valeur' ?></label>
                    <input type="text" name="value" required>
                </div>
                <div style="margin-top:12px"><button type="submit">Ajouter</button></div>
            </form>
            <hr>
            <?php foreach ($meta['rows'] as $row): ?>
                <div class="actions" style="margin-bottom:10px">
                    <form method="POST" action="<?= url('/lookups/update') ?>" class="actions">
                        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="id" value="<?= e((string) $row['id']) ?>">
                        <?php if ($meta['showParent']): ?>
                            <input type="text" name="parent_value" value="<?= e($row['parent_value']) ?>">
                        <?php endif; ?>
                        <input type="text" name="value" value="<?= e($row['value']) ?>">
                        <button type="submit">Modifier</button>
                    </form>
                    <form method="POST" action="<?= url('/lookups/delete') ?>" onsubmit="return confirm('Supprimer cet element ?')">
                        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="id" value="<?= e((string) $row['id']) ?>">
                        <button type="submit" class="btn-secondary">Supprimer</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>
