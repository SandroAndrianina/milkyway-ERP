<?= $this->extend('partials/header') ?>

<?= $this->section('content') ?>
<main class="flex-1 flex flex-col relative w-full overflow-x-hidden">
    <!-- TopAppBar -->
    <header class="bg-surface w-full h-20 sticky top-0 z-40 flex justify-between items-center px-margin-desktop ml-auto">
        <div class="flex items-center gap-4">
            <h2 class="font-headline-sm text-headline-sm font-semibold text-primary">Ventes et pertes</h2>
        </div>
        <div class="flex items-center gap-3">
            <button class="w-11 h-11 rounded-full bg-white hover:bg-surface-container transition-colors flex items-center justify-center text-primary">
                <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
            </button>
            <button class="w-11 h-11 rounded-full bg-white hover:bg-surface-container transition-colors flex items-center justify-center text-primary">
                <span class="material-symbols-outlined" data-icon="account_circle">account_circle</span>
            </button>
        </div>
    </header>

    <div class="p-margin-desktop pt-4 flex-1">
        <!-- Boutons d'action -->
        <div class="flex flex-wrap justify-end items-center gap-3 mb-6">
            <button class="bg-white hover:bg-surface-container text-primary font-label-md px-5 py-2.5 rounded-full shadow-sm transition-all flex items-center gap-2" id="btnMultipleMvmts">
                <span class="material-symbols-outlined text-[20px]">library_add</span>
                Ajouter plusieurs sorties
            </button>
            <button class="bg-brand hover:opacity-90 text-on-brand font-label-md font-semibold px-5 py-2.5 rounded-full shadow-sm transition-all flex items-center gap-2" id="btnNewMvmt">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Ajouter une sortie
            </button>
        </div>

        <!-- Filtres -->
        <div class="bg-surface-container-lowest rounded-3xl shadow-sm p-5 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Du</label>
                    <input class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-sm text-on-surface" type="date" id="filter-date-debut">
                </div>
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Au</label>
                    <input class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-sm text-on-surface" type="date" id="filter-date-fin">
                </div>
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Cause</label>
                    <select class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-sm text-on-surface" id="filter-cause">
                        <option value="toutes">Toutes</option>
                        <option value="vente">Vente</option>
                        <option value="non_conforme">Non conforme</option>
                    </select>
                </div>
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Produit</label>
                    <select class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-sm text-on-surface" id="filter-produit">
                        <option value="">Tous</option>
                    </select>
                </div>
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Client</label>
                    <select class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-sm text-on-surface" id="filter-client">
                        <option value="">Tous</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end mt-4">
                <button class="bg-brand hover:opacity-90 text-on-brand font-label-md font-semibold px-6 py-2 rounded-full shadow-sm transition-all duration-200 flex items-center gap-2" id="btnFilter">
                    <span class="material-symbols-outlined text-[20px]">filter_list</span>
                    Filtrer
                </button>
            </div>
        </div>

        <!-- Tableau -->
        <div class="bg-surface-container-lowest rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="vente-table">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-surface-variant">
                            <th class="py-3 px-4 font-label-md text-on-surface-variant">Date</th>
                            <th class="py-3 px-4 font-label-md text-on-surface-variant">Produit</th>
                            <th class="py-3 px-4 font-label-md text-on-surface-variant text-right">Quantité</th>
                            <th class="py-3 px-4 font-label-md text-on-surface-variant">Cause</th>
                            <th class="py-3 px-4 font-label-md text-on-surface-variant">Client</th>
                        </tr>
                    </thead>
                    <tbody id="vente-tbody">
                        <tr><td colspan="5" class="text-center py-8 text-on-surface-variant">Chargement...</td></tr>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="px-4 py-3 border-t border-surface-variant flex flex-wrap gap-3 items-center justify-between bg-surface-container-lowest">
                <span class="font-body-md text-sm text-on-surface-variant" id="pagination-info">Affichage 0-0 sur 0</span>
                <div class="flex items-center gap-2">
                    <button class="w-9 h-9 flex items-center justify-center bg-surface-container hover:bg-surface-container-high rounded-full disabled:opacity-40 transition-colors" id="prev-page" disabled>
                        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                    </button>
                    <span class="font-label-md px-2" id="page-indic">1</span>
                    <button class="w-9 h-9 flex items-center justify-center bg-surface-container hover:bg-surface-container-high rounded-full disabled:opacity-40 transition-colors" id="next-page">
                        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                    </button>
                    <button class="ml-4 flex items-center gap-2 px-4 py-2 bg-surface-container hover:bg-surface-container-high text-primary rounded-full font-label-md transition-colors" id="export-btn">
                        <span class="material-symbols-outlined text-[20px]">file_download</span> Exporter
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- === MODAL AJOUT UNIQUE === -->
<div class="fixed inset-0 z-50 flex items-center justify-center hidden" id="modalMvmt">
    <div class="absolute inset-0 bg-on-background/30 backdrop-blur-sm" id="modalBackdrop"></div>
    <div class="relative bg-surface rounded-3xl shadow-[0_8px_32px_rgba(0,0,0,0.12)] w-full max-w-lg mx-4 flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-surface-variant flex justify-between items-center">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Enregistrer une sortie</h3>
            <button class="text-outline hover:text-on-surface p-1 rounded-full hover:bg-surface-container transition-colors" id="closeModal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto">
            <form id="formVente" class="flex flex-col gap-4">
                <?= csrf_field() ?>
                <!-- Produit -->
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Produit</label>
                    <select class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-on-surface" id="modal-produit" required>
                        <option value="">Sélectionner un produit...</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Quantité</label>
                        <input class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-on-surface" type="number" step="1" placeholder="0" id="modal-quantite" min="1" required>
                    </div>
                    <div>
                        <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Date</label>
                        <input class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-on-surface" type="date" id="modal-date" required>
                    </div>
                </div>
                <!-- Cause -->
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Cause</label>
                    <select class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-on-surface" id="modal-cause" required>
                        <option value="">Sélectionner...</option>
                        <option value="vente">Vente</option>
                        <option value="non_conforme">Non conforme</option>
                    </select>
                </div>
                <!-- Client (conditionnel) -->
                <div id="modal-client-group">
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Client (obligatoire pour une vente)</label>
                    <select class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-on-surface" id="modal-client">
                        <option value="">Sélectionner un client...</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-surface-variant">
                    <button type="button" class="px-5 py-2 font-label-md text-primary hover:bg-surface-container rounded-full transition-colors" id="cancelModal">Annuler</button>
                    <button type="submit" class="bg-brand hover:opacity-90 text-on-brand font-label-md font-semibold px-6 py-2 rounded-full shadow-sm transition-all">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- === MODAL AJOUT MULTIPLE === -->
<div class="fixed inset-0 z-50 flex items-center justify-center hidden" id="modalMultipleMvmts">
    <div class="absolute inset-0 bg-on-background/30 backdrop-blur-sm" id="modalMultipleBackdrop"></div>
    <div class="relative bg-surface rounded-3xl shadow-[0_8px_32px_rgba(0,0,0,0.12)] w-full max-w-4xl mx-4 flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b border-surface-variant flex justify-between items-center">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Ajouter plusieurs sorties</h3>
            <button class="text-outline hover:text-on-surface p-1 rounded-full hover:bg-surface-container transition-colors" id="closeMultipleModal">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <!-- Champs communs -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 p-4 bg-surface-container-low rounded-2xl">
                <!-- Type (toujours sortie) -->
                <input type="hidden" name="type" value="sortie" id="modal-type">
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Date</label>
                    <input class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-sm" type="date" id="batch-date">
                </div>
                <div id="batch-cause-group">
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Cause</label>
                    <select class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-sm" id="batch-cause">
                        <option value="">Sélectionner...</option>
                        <option value="vente">Vente</option>
                        <option value="non_conforme">Non conforme</option>
                    </select>
                </div>
                <div id="batch-client-group" class="col-span-1">
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Client (pour vente)</label>
                    <select class="w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-4 py-2 text-sm" id="batch-client">
                        <option value="">Sélectionner un client...</option>
                    </select>
                </div>
            </div>
            <!-- Tableau des lignes -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="multipleMvmtsTable">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-surface-variant text-sm font-label-md text-on-surface-variant">
                            <th class="py-2 px-3">Produit</th>
                            <th class="py-2 px-3 w-40">Quantité</th>
                            <th class="py-2 px-3 text-center w-16">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="multipleMvmtsBody">
                        <tr class="border-b border-surface-variant">
                            <td class="py-2 px-2">
                                <select class="row-produit w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-3 py-1.5 text-sm">
                                    <option value="">Choisir...</option>
                                </select>
                            </td>
                            <td class="py-2 px-2">
                                <input class="row-quantite w-full bg-white border border-outline-variant focus:border-brand focus:ring-brand rounded-full px-3 py-1.5 text-sm" type="number" step="1" placeholder="0" min="1" required>
                            </td>
                            <td class="py-2 px-2 text-center">
                                <button class="text-outline hover:text-error p-1 rounded-full transition-colors remove-row-btn">
                                    <span class="material-symbols-outlined text-[20px]">close</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button class="mt-4 flex items-center gap-2 text-primary font-label-md bg-surface-container hover:bg-surface-container-high px-4 py-2 rounded-full transition-colors" id="addRowBtn">
                <span class="material-symbols-outlined">add</span> Ajouter une ligne
            </button>
        </div>
        <div class="px-6 py-4 border-t border-surface-variant bg-surface-container-lowest flex justify-end gap-3 rounded-b-3xl">
            <button class="px-5 py-2 font-label-md text-primary hover:bg-surface-container rounded-full transition-colors" id="cancelMultipleModal">Annuler</button>
            <button class="bg-brand hover:opacity-90 text-on-brand font-label-md font-semibold px-6 py-2 rounded-full shadow-sm transition-all" id="submitBatch">Enregistrer tout</button>
        </div>
    </div>
</div>

<!-- === MODAL EXPORT === -->
<div class="fixed inset-0 z-50 flex items-center justify-center hidden" id="export-modal">
    <div class="absolute inset-0 bg-on-background/30 backdrop-blur-sm" onclick="document.getElementById('export-modal').classList.add('hidden')"></div>
    <div class="relative bg-surface rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-surface-variant flex justify-between items-center bg-surface">
            <h3 class="font-headline-sm text-headline-sm text-on-surface">Exporter les sorties</h3>
            <button class="text-outline hover:text-on-surface p-1 rounded-full hover:bg-surface-container transition-colors" onclick="document.getElementById('export-modal').classList.add('hidden')">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Nom du fichier</label>
                    <input class="w-full px-4 py-2 border border-outline-variant rounded-full focus:ring-brand focus:border-brand bg-white" id="export-filename" type="text" value="sorties_export">
                </div>
                <div>
                    <label class="block font-label-sm text-on-surface-variant mb-1 ml-2">Exporter</label>
                    <select class="w-full px-4 py-2 border border-outline-variant rounded-full focus:ring-brand focus:border-brand bg-white" id="export-type">
                        <option value="current">Page actuelle</option>
                        <option value="all">Toutes les pages</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="export-preview-table">
                    <thead><tr class="bg-surface-container-low border-b"><th class="p-2 font-label-md">Date</th><th class="p-2 font-label-md">Produit</th><th class="p-2 font-label-md text-right">Qté</th><th class="p-2 font-label-md">Cause</th><th class="p-2 font-label-md">Client</th></tr></thead>
                    <tbody id="export-preview-body"><tr><td colspan="5" class="text-center py-4">Chargement...</td></tr></tbody>
                </table>
            </div>
            <div class="mt-4 flex justify-end gap-3">
                <button id="export-csv-btn" class="bg-brand text-on-brand font-semibold px-6 py-2 rounded-full hover:opacity-90 transition-opacity flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">download</span> CSV
                </button>
                <button id="export-pdf-btn" class="bg-primary text-on-primary px-6 py-2 rounded-full hover:bg-primary-container transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span> PDF
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>