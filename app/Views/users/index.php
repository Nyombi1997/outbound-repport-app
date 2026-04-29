<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Utilisateurs</h1>
            <p>Gestion des comptes selon les permissions du role connecte.</p>
        </div>
        <a class="btn" href="<?= url('/users/create') ?>">Nouvel utilisateur</a>
    </div>
</div>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actif</th>
                <th>Premier login</th>
                <th>Permissions agent</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= e($user['full_name']) ?></td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['role']) ?></td>
                    <td><?= $user['is_active'] ? 'Oui' : 'Non' ?></td>
                    <td><?= e($user['first_login_at'] ?? '-') ?></td>
                    <td>
                        <?php if ($user['role'] === 'agent'): ?>
                            <form method="POST" action="<?= url('/users/permissions') ?>">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="user_id" value="<?= e((string) $user['id']) ?>">
                                <?php foreach ([
                                    'view_dashboard' => 'Dashboard',
                                    'view_reports' => 'Rapports',
                                    'create_reports' => 'Saisie',
                                    'edit_reports' => 'Modification',
                                    'export_reports' => 'Export',
                                ] as $key => $label): ?>
                                    <label style="display:block;font-weight:400">
                                        <input type="checkbox" name="permissions[<?= e($key) ?>]" value="1" <?= !empty($user['permissions'][$key]) ? 'checked' : '' ?>>
                                        <?= e($label) ?>
                                    </label>
                                <?php endforeach; ?>
                                <button type="submit" style="margin-top:8px">Enregistrer</button>
                            </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ((int) $user['id'] !== (int) auth()['id'] && $user['role'] !== 'super_user' && (auth()['role'] === 'super_user' || $user['role'] === 'agent')): ?>
                            <form method="POST" action="<?= url('/users/delete') ?>" onsubmit="return confirm('Supprimer cet utilisateur sans supprimer ses rapports ?')">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="user_id" value="<?= e((string) $user['id']) ?>">
                                <button type="submit" class="btn-danger">Supprimer</button>
                            </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
