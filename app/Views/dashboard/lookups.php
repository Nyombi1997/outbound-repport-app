<div class="card">
    <h1>Paramétrage des listes</h1>
    <p>Choisis une liste, puis ajoute, modifie ou supprime ses valeurs.</p>
    <div class="lookup-links">
        <?php foreach ($sections as $type => $section): ?>
            <a class="<?= $selectedType === $type ? 'active' : '' ?>" href="<?= url('/lookups?type=' . urlencode($type)) ?>">
                <?= e($section['title']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($selectedType): ?>
    <?php $section = $sections[$selectedType]; ?>
    <div class="card">
        <h2><?= e($section['title']) ?></h2>
        <form method="POST" action="<?= url('/lookups/store') ?>" class="grid grid-3">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="type" value="<?= e($selectedType) ?>">
            <?php if ($section['showParent']): ?>
                <div>
                    <label>Parent / Categorie</label>
                    <select name="parent_value">
                        <option value="">Choisir une catégorie</option>
                        <?php foreach ($reasonCategories as $category): ?>
                            <option value="<?= e($category['value']) ?>"><?= e($category['value']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div>
                <label>Valeur</label>
                <input type="text" name="value" required>
            </div>
            <div style="align-self:end"><button type="submit">Ajouter</button></div>
        </form>
    </div>

    <div class="card">
        <form method="GET" action="<?= e(url('/lookups')) ?>" class="actions inline-form" data-loading-form>
        <?= get_form_route('/lookups') ?>
        <input type="hidden" name="type" value="<?= e($selectedType) ?>">
        <label>Valeur <input type="search" name="search" value="<?= e($search) ?>"></label>
        <button type="submit">Rechercher</button>
        <a class="btn btn-light" href="<?= e(url('/lookups?' . http_build_query(['type' => $selectedType]))) ?>">Réinitialiser</a>
    </form>
    <?php foreach ($selectedRows as $row): ?>
            <div class="actions" style="margin-bottom:10px">
                <form method="POST" action="<?= url('/lookups/update') ?>" class="actions">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= e((string) $row['id']) ?>">
                    <?php if ($section['showParent']): ?>
                        <select name="parent_value">
                            <option value="">Choisir une catégorie</option>
                            <?php foreach ($reasonCategories as $category): ?>
                                <option value="<?= e($category['value']) ?>" <?= (string) $row['parent_value'] === (string) $category['value'] ? 'selected' : '' ?>>
                                    <?= e($category['value']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                    <input type="text" name="value" value="<?= e($row['value']) ?>" required>
                    <button type="submit">Modifier</button>
                </form>
                <form method="POST" action="<?= url('/lookups/delete') ?>" onsubmit="return confirm('Supprimer cet élément ?')">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= e((string) $row['id']) ?>">
                    <button type="submit" class="btn-secondary">Supprimer</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
