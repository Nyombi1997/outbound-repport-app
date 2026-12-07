<div class="card">
    <?php
    $isEdit = ($mode ?? 'create') === 'edit';
    $permissions = $user['permissions'] ?? [
        'view_dashboard' => true,
        'view_reports' => true,
        'create_reports' => true,
        'edit_reports' => true,
        'export_reports' => true,
    ];
    ?>
    <h1><?= $isEdit ? 'Modifier l’utilisateur' : 'Créer un utilisateur' ?></h1>
    <form method="POST" action="<?= url($isEdit ? '/users/update' : '/users/store') ?>" class="grid grid-2">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="user_id" value="<?= e((string) $user['id']) ?>">
        <?php endif; ?>
        <div><label>Nom complet</label><input type="text" name="full_name" value="<?= e($user['full_name'] ?? '') ?>" required></div>
        <div><label>Adresse e-mail</label><input type="email" name="email" value="<?= e($user['email'] ?? '') ?>" required></div>
        <div>
            <label>Mot de passe</label>
            <div class="password-row">
                <input type="text" name="password" id="password" <?= $isEdit ? '' : 'required' ?>>
                <button type="button" class="btn-light" id="generate-password">Générer</button>
            </div>
            <?php if ($isEdit): ?>
                <small>Laisser vide pour conserver le mot de passe actuel.</small>
            <?php else: ?>
                <label class="checkbox-line">
                    <input type="checkbox" name="generate_password" value="1" id="generate-password-check">
                    Générer automatiquement à l’enregistrement
                </label>
            <?php endif; ?>
        </div>
        <div>
            <label>Rôle</label>
            <select name="role">
                <?php if (auth()['role'] === 'super_user'): ?>
                    <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                <?php endif; ?>
                <option value="agent" <?= ($user['role'] ?? 'agent') === 'agent' ? 'selected' : '' ?>>Agent</option>
            </select>
        </div>
        <div>
            <label><input type="checkbox" name="is_active" value="1" <?= (int) ($user['is_active'] ?? 1) === 1 ? 'checked' : '' ?>> Actif</label>
        </div>
        <div style="grid-column:1/-1">
            <strong>Permissions du compte</strong>
            <div class="grid grid-3" style="margin-top:10px">
                <label><input type="checkbox" name="permissions[view_dashboard]" value="1" <?= !empty($permissions['view_dashboard']) ? 'checked' : '' ?>> Voir dashboard</label>
                <label><input type="checkbox" name="permissions[view_reports]" value="1" <?= !empty($permissions['view_reports']) ? 'checked' : '' ?>> Voir rapports</label>
                <label><input type="checkbox" name="permissions[create_reports]" value="1" <?= !empty($permissions['create_reports']) ? 'checked' : '' ?>> Saisir rapports</label>
                <label><input type="checkbox" name="permissions[edit_reports]" value="1" <?= !empty($permissions['edit_reports']) ? 'checked' : '' ?>> Modifier ses rapports</label>
                <label><input type="checkbox" name="permissions[export_reports]" value="1" <?= !empty($permissions['export_reports']) ? 'checked' : '' ?>> Exporter rapports</label>
                <?php if (auth()['role'] === 'super_user'): ?>
                    <label><input type="checkbox" name="permissions[edit_customer_start_date]" value="1" <?= ($permissions['edit_customer_start_date'] ?? true) ? 'checked' : '' ?>> Corriger la date de début client (administrateurs)</label>
                <?php endif; ?>
            </div>
        </div>
        <div class="actions" style="grid-column:1/-1">
            <button type="submit"><?= $isEdit ? 'Enregistrer' : 'Créer' ?></button>
            <a class="btn btn-light" href="<?= url('/users') ?>">Annuler</a>
        </div>
    </form>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const generateButton = document.getElementById('generate-password');
    const generateCheck = document.getElementById('generate-password-check');
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@$';

    function makePassword() {
        let password = '';
        const values = new Uint32Array(12);
        crypto.getRandomValues(values);

        values.forEach((value) => {
            password += chars[value % chars.length];
        });

        return password;
    }

    generateButton.addEventListener('click', () => {
        passwordInput.value = makePassword();
        generateCheck.checked = false;
    });

    if (generateCheck) {
        generateCheck.addEventListener('change', () => {
            passwordInput.required = !generateCheck.checked;
            if (generateCheck.checked) {
                passwordInput.value = '';
            }
        });
    }
</script>
