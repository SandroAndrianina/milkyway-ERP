<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changer le mot de passe - Milky Way</title>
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
                <h1 class="auth-title">Nouveau mot de passe</h1>
                <p class="auth-subtitle">Milky Way · Laiterie d'Antsirabe</p>
            </div>

            <div class="auth-panel">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>

                <p class="auth-intro">Vous devez changer votre mot de passe avant de continuer.</p>

                <form action="/auth/doChangePassword" method="POST">
                    <?= csrf_field() ?>
                    <div class="auth-field">
                        <label for="new_password" class="auth-label">Nouveau mot de passe</label>
                        <div class="pw-wrap">
                            <input type="password" name="new_password" id="new_password" class="auth-input" placeholder="Minimum 4 caractères" required>
                            <button type="button" class="pw-toggle" data-toggle-pw="new_password" aria-label="Afficher le mot de passe">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>
                    <div class="auth-field">
                        <label for="confirm_password" class="auth-label">Confirmer le mot de passe</label>
                        <div class="pw-wrap">
                            <input type="password" name="confirm_password" id="confirm_password" class="auth-input" placeholder="Retapez le mot de passe" required>
                            <button type="button" class="pw-toggle" data-toggle-pw="confirm_password" aria-label="Afficher le mot de passe">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="auth-btn">Changer le mot de passe</button>
                </form>

                <div class="auth-footer">
                    <a href="/logout">Se déconnecter</a>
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