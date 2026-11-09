<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Milky Way d\'Antsirabe' ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/favicon.ico">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        /* ---- Marque et pastels ---- */
                        "brand": "#FFC001",
                        "on-brand": "#111111",
                        "pastel-rose": "#F4C6C6",
                        "pastel-lavande": "#D5D0FA",
                        "pastel-menthe": "#BDEFD8",
                        "pastel-sable": "#FFE9A8",

                        /* ---- Tokens existants (valeurs modifiées) ---- */
                        "primary": "#111111",
                        "on-primary": "#ffffff",
                        "primary-container": "#2b2b2b",
                        "on-primary-container": "#f1f1f1",
                        "primary-fixed-dim": "#d9d9d9",
                        "surface": "#FBF7F4",
                        "background": "#FBF7F4",
                        "surface-bright": "#FBF7F4",
                        "surface-container-low": "#F5EFEA",
                        "surface-container": "#F1E8E1",
                        "surface-container-high": "#EBE2DB",
                        "surface-container-highest": "#E6DDD6",
                        "surface-variant": "#E9E0D9",
                        "outline-variant": "#E0D6CE",
                        "secondary-container": "#BDEFD8",
                        "on-secondary-container": "#1d5a45",

                        /* ---- Tokens existants (inchangés) ---- */
                        "on-tertiary": "#ffffff",
                        "on-secondary": "#ffffff",
                        "on-error": "#ffffff",
                        "inverse-surface": "#303030",
                        "inverse-on-surface": "#f2f0f0",
                        "primary-fixed": "#cbe6ff",
                        "on-error-container": "#93000a",
                        "error-container": "#ffdad6",
                        "secondary-fixed-dim": "#8fd5b6",
                        "on-primary-fixed-variant": "#154b6d",
                        "on-tertiary-fixed-variant": "#474743",
                        "on-secondary-fixed": "#002115",
                        "tertiary-fixed-dim": "#c9c6c1",
                        "error": "#ba1a1a",
                        "tertiary": "#40403c",
                        "on-secondary-fixed-variant": "#00513a",
                        "on-surface-variant": "#41474e",
                        "tertiary-fixed": "#e5e2dc",
                        "secondary-fixed": "#abf1d1",
                        "secondary": "#246a51",
                        "on-tertiary-fixed": "#1c1c18",
                        "on-surface": "#1b1c1c",
                        "surface-tint": "#336386",
                        "on-tertiary-container": "#cfcdc7",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-container-old": "#296e55",
                        "inverse-primary": "#9dccf4",
                        "on-primary-fixed": "#001e31",
                        "surface-dim": "#dbd9d9",
                        "on-background": "#1b1c1c",
                        "tertiary-container": "#585753",
                        "outline": "#72787e"
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                        lg: "0.75rem",
                        xl: "1.25rem",
                        "2xl": "1.5rem",
                        "3xl": "2rem",
                        full: "9999px"
                    },
                    spacing: {
                        "margin-desktop": "48px",
                        base: "8px",
                        lg: "40px",
                        sm: "12px",
                        "margin-mobile": "16px",
                        gutter: "24px",
                        xl: "64px",
                        xs: "4px",
                        md: "24px"
                    },
                    fontFamily: {
                        "display-lg": ["DM Sans"],
                        "headline-md": ["DM Sans"],
                        "headline-sm": ["DM Sans"],
                        "body-lg": ["DM Sans"],
                        "label-sm": ["DM Sans"],
                        "label-md": ["DM Sans"],
                        "body-md": ["DM Sans"]
                    },
                    fontSize: {
                        "display-lg": ["40px", { lineHeight: "48px", letterSpacing: "-0.02em", fontWeight: "600" }],
                        "headline-md": ["28px", { lineHeight: "36px", fontWeight: "600" }],
                        "headline-sm": ["22px", { lineHeight: "28px", fontWeight: "500" }],
                        "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
                        "label-sm": ["12px", { lineHeight: "16px", fontWeight: "500" }],
                        "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "600" }],
                        "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }]
                    }
                }
            }
        }
    </script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="flex flex-row min-h-screen text-on-surface font-body-md">

    <!-- Écran de bienvenue (affiché une seule fois, juste après la connexion) -->
    <script>
    (function () {
        try {
            var t = parseInt(sessionStorage.getItem('mw_welcome') || '0', 10);
            sessionStorage.removeItem('mw_welcome');
            if (!t || Date.now() - t > 30000) return;
        } catch (e) { return; }
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var name = <?= json_encode((string) (session('nom') ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var el = document.createElement('div');
        el.className = 'welcome-overlay';
        el.innerHTML = '<div class="welcome-box">'
            + '<div class="welcome-logo"><img src="/assets/images/logo-remove.png" alt=""></div>'
            + '<h1>Bienvenue</h1><p></p></div>';
        el.querySelector('p').textContent = name;
        document.body.appendChild(el);

        setTimeout(function () { el.classList.add('is-leaving'); }, 1400);
        setTimeout(function () { el.remove(); }, 2150);
    })();
    </script>

    <!-- Sidebar en premier -->
    <?= $this->include('partials/sidebar') ?>

    <!-- Ici s'affiche le contenu des pages filles -->
    <?= $this->renderSection('content') ?>

    <!-- Footer commun (scripts) -->
    <?= $this->include('partials/footer') ?>
</body>
</html>