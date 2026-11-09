<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Milky Way</title>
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
                <h1 class="auth-title">Connexion</h1>
                <p class="auth-subtitle">Milky Way · Laiterie d'Antsirabe</p>
            </div>

            <div class="auth-panel">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>

                <form action="/auth/doLogin" method="POST" id="loginForm">
                    <?= csrf_field() ?>
                    <div class="auth-field">
                        <label for="nom" class="auth-label">Nom d'utilisateur</label>
                        <input type="text" name="nom" id="nom" class="auth-input" placeholder="Entrez votre nom" required autofocus>
                    </div>
                    <div class="auth-field">
                        <label for="password" class="auth-label">Mot de passe</label>
                        <div class="pw-wrap">
                            <input type="password" name="password" id="password" class="auth-input" placeholder="Entrez votre mot de passe" required>
                            <button type="button" class="pw-toggle" data-toggle-pw="password" aria-label="Afficher le mot de passe">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="auth-btn">Se connecter</button>
                </form>

                <div class="auth-footer">
                    Pas encore de compte ? <a href="/register">Créer un compte</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Afficher / masquer le mot de passe
        document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.togglePw);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('span').textContent = show ? 'visibility_off' : 'visibility';
            });
        });

        // Écran de bienvenue : on arme le drapeau à l'envoi du formulaire.
        // Si la connexion échoue, on revient ici et le drapeau est effacé.
        try { sessionStorage.removeItem('mw_welcome'); } catch (e) {}
        document.getElementById('loginForm').addEventListener('submit', function () {
            try { sessionStorage.setItem('mw_welcome', String(Date.now())); } catch (e) {}
        });
    </script>
</body>
</html>