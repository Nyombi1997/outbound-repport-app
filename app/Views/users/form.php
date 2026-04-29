<div class="card">
    <h1>Creer un utilisateur</h1>
    <form method="POST" action="<?= url('/users/store') ?>" class="grid grid-2">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <div><label>Nom complet</label><input type="text" name="full_name" required></div>
        <div><label>Email</label><input type="email" name="email" required></div>
        <div>
            <label>Mot de passe</label>
            <div class="password-row">
                <input type="text" name="password" id="password" required>
                <button type="button" class="btn-light" id="generate-password">Generer</button>
            </div>
            <label class="checkbox-line">
                <input type="checkbox" name="generate_password" value="1" id="generate-password-check">
                Generer automatiquement a l'enregistrement
            </label>
        </div>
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

    generateCheck.addEventListener('change', () => {
        passwordInput.required = !generateCheck.checked;
        if (generateCheck.checked) {
            passwordInput.value = '';
        }
    });
</script>
