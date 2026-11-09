<?php
$role = session('role');
$seg  = service('uri')->getSegment(1);

// [segment, url, icône, libellé, rôles autorisés (sinon ceux de la section)]
$sections = [
    ['label' => 'Gestion DLC', 'roles' => ['admin'], 'items' => [
        ['dlc', '/dlc/catalogue', 'calendar_today', 'Gestion DLC'],
    ]],
    ['label' => 'Écoulement', 'roles' => ['vente', 'stocks', 'admin'], 'items' => [
        ['ventes', '/ventes', 'sell', 'Ventes', ['vente', 'admin']],
        ['clients', '/clients', 'group', 'Clients', ['vente', 'admin']],
        ['produits-ecoulement', '/produits-ecoulement', 'inventory_2', 'Produits', ['stocks', 'admin']],
        ['etat-stock', '/etat-stock', 'assessment', 'État de stock'],
        ['recapitulation', '/recapitulation', 'summarize', 'Récapitulation', ['vente', 'admin']],
        ['stock-gestion', '/stock-gestion', 'inventory', 'Gestion de stock', ['stocks', 'admin']],
    ]],
    ['label' => 'Administration', 'roles' => ['admin'], 'items' => [
        ['admin', '/admin/users', 'admin_panel_settings', 'Utilisateurs'],
    ]],
];
?>
<aside class="sticky top-0 h-screen p-4 z-50 flex-shrink-0">
    <nav id="sidebar" class="relative bg-surface-container rounded-3xl w-[272px] h-full flex flex-col py-6 transition-all duration-300 ease-in-out">

        <button id="sidebar-toggle" class="absolute -right-3 top-8 w-7 h-7 rounded-full bg-primary text-brand flex items-center justify-center shadow-md z-50">
            <span class="material-symbols-outlined text-[18px]">chevron_left</span>
        </button>

        <!-- Marque -->
        <div class="brand-wrap px-5 mb-6 flex items-center gap-3">
            <img class="w-12 h-12 object-contain flex-shrink-0" src="/assets/images/logo-remove.png" alt="Milky Way">
            <div class="transition-opacity duration-200 whitespace-nowrap" id="brand-text">
                <h1 class="text-headline-sm font-bold text-primary leading-tight">Milky Way</h1>
                <p class="text-label-sm text-on-surface-variant">Laiterie d'Antsirabe</p>
            </div>
        </div>

        <ul class="flex flex-col flex-1 gap-1.5 px-3 overflow-y-auto">
            <?php foreach ($sections as $s):
                if (!in_array($role, $s['roles'])) continue; ?>
                <li class="px-3 pt-4 pb-1">
                    <span class="section-label text-[11px] uppercase tracking-wider text-on-surface-variant/70 font-bold"><?= $s['label'] ?></span>
                </li>
                <?php foreach ($s['items'] as $it):
                    if (!in_array($role, $it[4] ?? $s['roles'])) continue;
                    $active = ($seg === $it[0]); ?>
                    <li>
                        <a href="<?= $it[1] ?>" class="nav-link flex items-center gap-3 rounded-full p-1.5 pr-5 transition-all <?= $active ? 'font-bold text-primary' : 'text-on-surface-variant hover:bg-white/70' ?>">
                            <span class="w-11 h-11 rounded-full flex items-center justify-center flex-shrink-0 <?= $active ? 'bg-primary text-brand' : 'bg-white text-primary' ?>">
                                <span class="material-symbols-outlined"><?= $it[2] ?></span>
                            </span>
                            <span class="nav-text text-body-md whitespace-nowrap"><?= $it[3] ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endforeach; ?>

            <li class="flex-1"></li>

            <li>
                <a href="/logout" class="nav-link flex items-center gap-3 rounded-full p-1.5 pr-5 text-on-surface-variant hover:bg-white/70 transition-all">
                    <span class="w-11 h-11 rounded-full bg-white flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">logout</span>
                    </span>
                    <span class="nav-text text-body-md">Déconnexion</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>