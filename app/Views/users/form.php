<div class="card">
    <h1>Creer un utilisateur</h1>
    <form method="POST" action="<?= url('/users/store') ?>" class="grid grid-2">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <div><label>Nom complet</label><input type="text" name="full_name" required></div>
        <div><label>Email</label><input type="email" name="email" required></div>
        <div><label>Mot de passe</label><input type="password" name="password" required></div>
        <div>
            <label>Role</label>
            <select name="role">
                <?php if (auth()['role'] === 'super_user'): ?>
                    <option value="admin">Admin</option>
                <?php endif; ?>
                <option value="agent">Utilisateur simple</option>
            </select>
        </div>
        <div>
            <label><input type="checkbox" name="is_active" value="1" checked> Actif</label>
        </div>
        <div style="grid-column:1/-1">
            <strong>Permissions du compte simple</strong>
            <div class="grid grid-3" style="margin-top:10px">
                <label><input type="checkbox" name="permissions[view_dashboard]" value="1" checked> Voir dashboard</label>
                <label><input type="checkbox" name="permissions[view_reports]" value="1" checked> Voir rapports</label>
                <label><input type="checkbox" name="permissions[create_reports]" value="1" checked> Saisir rapports</label>
                <label><input type="checkbox" name="permissions[edit_reports]" value="1" checked> Modifier ses rapports</label>
                <label><input type="checkbox" name="permissions[export_reports]" value="1" checked> Exporter rapports</label>
            </div>
        </div>
        <div style="grid-column:1/-1"><button type="submit">Creer</button></div>
    </form>
</div>
