<div class="card">
    <h1>Importer un fichier Excel</h1>
    <p>Le fichier doit avoir sur sa premiere feuille les memes entetes que la base du systeme.</p>
    <form method="POST" action="<?= url('/reports/import') ?>" enctype="multipart/form-data" data-loading-form>
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <div>
            <label class="required">Fichier Excel</label>
            <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required>
        </div>
        <div style="margin-top:12px">
            <button type="submit">Importer</button>
        </div>
    </form>
</div>
