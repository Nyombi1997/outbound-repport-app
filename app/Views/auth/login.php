<div class="card login">
    <h1>Connexion</h1>
    <p>Connecte-toi pour acceder au systeme de reporting.</p>
    <form method="POST" action="<?= url('/login') ?>" data-loading-form>
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <div>
            <label for="email">Adresse e-mail</label>
            <input type="email" name="email" id="email" value="<?= e(old('email')) ?>" required>
        </div>
        <div style="margin-top:12px">
            <label for="password">Mot de passe</label>
            <div class="password-field">
                <input type="password" name="password" id="password" required>
                <button type="button" class="btn-light password-toggle" data-password-toggle="password" aria-label="Afficher le mot de passe">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div style="margin-top:16px">
            <button type="submit">Se connecter</button>
        </div>
    </form>
</div>
