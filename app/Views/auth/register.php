<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Milky Way</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@400,0&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">

            <div class="auth-hero">
                <div class="logo-badge">
                    <img src="/assets/images/logo-remove.png" alt="Milky Way" class="logo-img">
                </div>
                <h1 class="auth-title">Créer un compte</h1>
                <p class="auth-subtitle">Milky Way · Laiterie d'Antsirabe</p>
            </div>

            <div class="auth-panel">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>

                <form action="/auth/doRegister" method="POST">
                    <?= csrf_field() ?>
                    <div class="auth-field">
                        <label for="nom" class="auth-label">Nom d'utilisateur</label>
                        <input type="text" name="nom" id="nom" class="auth-input" placeholder="Entrez votre nom" required>
                    </div>
                    <div class="auth-field">
                        <label for="password" class="auth-label">Mot de passe</label>
                        <div class="pw-wrap">
                            <input type="password" name="password" id="password" class="auth-input" placeholder="Choisissez un mot de passe" required>
                            <button type="button" class="pw-toggle" data-toggle-pw="password" aria-label="Afficher le mot de passe">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>
                    <div class="auth-field">
                        <label for="password_confirm" class="auth-label">Confirmer le mot de passe</label>
                        <div class="pw-wrap">
                            <input type="password" name="password_confirm" id="password_confirm" class="auth-input" placeholder="Retapez le mot de passe" required>
                            <button type="button" class="pw-toggle" data-toggle-pw="password_confirm" aria-label="Afficher le mot de passe">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Sélection du rôle -->
                    <div class="auth-field">
                        <label for="role_id" class="auth-label">Rôle souhaité</label>
                        <select name="role_id" id="role_id" class="auth-input" required>
                            <option value="">-- Choisissez un rôle --</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>"><?= ucfirst($role['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="auth-note">L'administrateur devra valider votre compte avant de pouvoir vous connecter.</p>
                    </div>

                    <button type="submit" class="auth-btn">S'inscrire</button>
                </form>

                <div class="auth-footer">
                    Déjà un compte ? <a href="/login">Connectez-vous</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.togglePw);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('span').textContent = show ? 'visibility_off' : 'visibility';
            });
        });
    </script>
</body>
</html>