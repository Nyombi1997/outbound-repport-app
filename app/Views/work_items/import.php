<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Importer une base de travail</h1>
        </div>
        <a class="btn btn-light" href="<?= url('/work-items/template') ?>">Telecharger le modele</a>
    </div>

    <form method="POST" action="<?= url('/work-items/import') ?>" enctype="multipart/form-data" class="grid grid-3" data-loading-form data-work-import-form>
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <div>
            <label class="required">Campagne</label>
            <select name="campaign" required>
                <option value="">Choisir une campagne</option>
                <?php foreach ($campaigns as $campaign): ?>
                    <option value="<?= e($campaign['value']) ?>"><?= e($campaign['value']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="required">Agent assigne</label>
            <select name="assigned_user_id" required>
                <option value="">Choisir un agent</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?= e((string) $user['id']) ?>"><?= e($user['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="required">Fichier Excel</label>
            <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required>
        </div>
        <div style="align-self:end">
            <button type="submit">Importer</button>
        </div>
    </form>
</div>
