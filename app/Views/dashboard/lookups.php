<div class="card">
    <h1>Parametrage des listes</h1>
    <p>Les admins et le super utilisateur peuvent ajouter ou modifier les campagnes. Le super utilisateur garde aussi les autres listes metier.</p>
</div>

<div class="grid grid-3">
    <?php
    $sections = [
        'Campagnes' => ['type' => 'campaign', 'rows' => $campaigns, 'showParent' => false],
        'Channels' => ['type' => 'channel', 'rows' => $channels, 'showParent' => false],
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
                <form method="POST" action="<?= url('/lookups/update') ?>" style="margin-bottom:10px">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= e((string) $row['id']) ?>">
                    <?php if ($meta['showParent']): ?>
                        <input type="text" name="parent_value" value="<?= e($row['parent_value']) ?>" style="margin-bottom:6px">
                    <?php endif; ?>
                    <input type="text" name="value" value="<?= e($row['value']) ?>">
                    <button type="submit" style="margin-top:6px">Modifier</button>
                </form>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>
