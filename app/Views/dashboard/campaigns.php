<div class="card">
    <h1>Campagnes</h1>
    <p>Les admins et le super utilisateur peuvent voir, créer et modifier les campagnes utilisées par les agents.</p>
    <form method="GET" action="<?= e(url('/campaigns')) ?>" class="actions inline-form" data-loading-form>
        <?= get_form_route('/campaigns') ?>
        <label>Nom de la campagne <input type="search" name="search" value="<?= e($search) ?>"></label>
        <button type="submit">Rechercher</button>
        <a class="btn btn-light" href="<?= e(url('/campaigns')) ?>">Réinitialiser</a>
    </form>
</div>

<div class="grid grid-2">
    <div class="card">
        <h2>Nouvelle campagne</h2>
        <form method="POST" action="<?= url('/campaigns/store') ?>">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <div>
                <label>Nom de la campagne</label>
                <input type="text" name="value" required>
            </div>
            <div style="margin-top:12px"><button type="submit">Ajouter</button></div>
        </form>
    </div>

    <div class="card">
        <h2>Campagnes existantes</h2>
        <?php foreach ($campaigns as $campaign): ?>
            <div class="actions" style="margin-bottom:10px">
                <form method="POST" action="<?= url('/campaigns/update') ?>" class="actions">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= e((string) $campaign['id']) ?>">
                    <input type="text" name="value" value="<?= e($campaign['value']) ?>" required>
                    <button type="submit">Modifier</button>
                </form>
                <form method="POST" action="<?= url('/campaigns/delete') ?>" onsubmit="return confirm('Supprimer cette campagne et tous ses rapports liés ?')">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= e((string) $campaign['id']) ?>">
                    <button type="submit" class="btn-secondary">Supprimer</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
