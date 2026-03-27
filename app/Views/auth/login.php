<div class="card login">
    <h1>Connexion</h1>
    <p>Connecte-toi pour acceder au systeme de reporting.</p>
    <form method="POST" action="<?= url('/login') ?>">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= e(old('email')) ?>" required>
        </div>
        <div style="margin-top:12px">
            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div style="margin-top:16px">
            <button type="submit">Se connecter</button>
        </div>
    </form>
</div>
