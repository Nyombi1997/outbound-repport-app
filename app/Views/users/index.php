<div class="card">
    <div class="actions" style="justify-content:space-between">
        <div>
            <h1>Utilisateurs</h1>
            <p>Gestion des comptes selon les permissions du rôle connecté.</p>
        </div>
        <a class="btn" href="<?= url('/users/create') ?>">Nouvel utilisateur</a>
    </div>
    <form method="GET" action="<?= e(url('/users')) ?>" class="actions inline-form" data-loading-form>
        <?= get_form_route('/users') ?>
        <label>Nom ou adresse e-mail <input type="search" name="search" value="<?= e($search) ?>"></label>
        <button type="submit">Rechercher</button>
        <a class="btn btn-light" href="<?= e(url('/users')) ?>">Réinitialiser</a>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Adresse e-mail</th>
                <th>Rôle</th>
                <th>Actif</th>
                <th>Première connexion</th>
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
                        <?php if ($user['role'] !== 'super_user' && (auth()['role'] === 'super_user' || $user['role'] === 'agent')): ?>
                            <div class="actions">
                                <a class="btn btn-light" href="<?= url('/users/edit?id=' . (int) $user['id']) ?>">Edit</a>
                            </div>
                        <?php endif; ?>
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
