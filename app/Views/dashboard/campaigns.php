<div class="card">
    <h1>Campagnes</h1>
    <p>Les admins et le super utilisateur peuvent voir, creer et modifier les campagnes utilisees par les agents.</p>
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
                <form method="POST" action="<?= url('/campaigns/delete') ?>" onsubmit="return confirm('Supprimer cette campagne et tous ses rapports lies ?')">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= e((string) $campaign['id']) ?>">
                    <button type="submit" class="btn-secondary">Supprimer</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
