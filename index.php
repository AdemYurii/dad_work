<?php
require_once 'db.php';

// Financial Queries
$totalVentes = (float)$pdo->query("SELECT COALESCE(SUM(montant_total), 0) FROM transactions WHERE type_transaction='Vente'")->fetchColumn();
$totalAchats = (float)$pdo->query("SELECT COALESCE(SUM(montant_total), 0) FROM transactions WHERE type_transaction='Achat'")->fetchColumn();
$netProfit = $totalVentes - $totalAchats;

// Stock Queries
$stockBois = (int)$pdo->query("SELECT COALESCE(SUM(quantite_stock), 0) FROM produits WHERE materiau='Bois'")->fetchColumn();
$stockAlum = (int)$pdo->query("SELECT COALESCE(SUM(quantite_stock), 0) FROM produits WHERE materiau='Aluminium'")->fetchColumn();
$stockFer = (int)$pdo->query("SELECT COALESCE(SUM(quantite_stock), 0) FROM produits WHERE materiau='Fer'")->fetchColumn();

// Fetch Records
$clients = $pdo->query("SELECT * FROM clients ORDER BY id DESC")->fetchAll();
$fournisseurs = $pdo->query("SELECT * FROM fournisseurs ORDER BY id DESC")->fetchAll();
$produits = $pdo->query("SELECT * FROM produits ORDER BY id DESC")->fetchAll();
$transactions = $pdo->query("SELECT t.*, p.nom as produit_nom, p.image as produit_image, c.nom as client_nom, f.nom as fournisseur_nom FROM transactions t LEFT JOIN produits p ON t.produit_id=p.id LEFT JOIN clients c ON t.client_id=c.id LEFT JOIN fournisseurs f ON t.fournisseur_id=f.id ORDER BY t.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IBTH Aluminium & Bois & Fer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script> tailwind.config = { darkMode: 'class' } </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .nav-btn { border: 1px solid #333; margin-bottom: 5px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        .nav-btn:hover, .nav-btn.active { background-color: #1f2937; border-color: #4b5563; }
        .panel { border: 1px solid #333; border-radius: 8px; background-color: #1a1a1a; padding: 20px; }
        input, select, textarea { background-color: #262626 !important; color: #fff !important; border: 1px solid #404040 !important; padding: 8px; border-radius: 4px; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <header class="panel mx-4 mt-4 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-full border-2 border-gray-400 flex items-center justify-center font-bold">IBTH</div>
            <h1 class="text-xl font-bold tracking-widest">IBTH Aluminium & Bois & Fer</h1>
        </div>
    </header>

    <div class="flex flex-1 p-4 space-x-4">
        <!-- SIDEBAR -->
        <nav class="w-64 flex flex-col">
            <button onclick="switchTab('dashboard')" class="nav-btn p-3 text-left">Tableau de bord</button>
            <button onclick="switchTab('stockage')" class="nav-btn p-3 text-left">Stockage</button>
            <button onclick="switchTab('marge')" class="nav-btn p-3 text-left text-emerald-400 border-emerald-900">Calculateur Marge</button>
            <button onclick="switchTab('fournisseur')" class="nav-btn p-3 text-left">Fournisseur</button>
            <button onclick="switchTab('client')" class="nav-btn p-3 text-left">Client</button>
            <button onclick="switchTab('transactions')" class="nav-btn p-3 text-left">Transactions</button>
            <button onclick="switchTab('pdf')" class="nav-btn p-3 text-left text-red-400 border-red-900">journaux -> PDF</button>
        </nav>

        <main class="flex-1 overflow-auto">
            
            <!-- DASHBOARD -->
            <div id="sec-dashboard" class="tab-content hidden flex-col space-y-4">
                <div class="panel">
                    <h2 class="text-center text-gray-400 mb-4 uppercase tracking-widest border-b border-gray-700 pb-2">Tronçon d'argent & Bénéfices</h2>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div><p class="text-sm text-gray-500">Profit Net Total</p><p class="text-2xl font-bold text-green-500"><?= number_format($netProfit, 3) ?> DT</p></div>
                        <div><p class="text-sm text-gray-500">Ventes</p><p class="text-2xl font-bold text-blue-500"><?= number_format($totalVentes, 3) ?> DT</p></div>
                        <div><p class="text-sm text-gray-500">Achats</p><p class="text-2xl font-bold text-yellow-500"><?= number_format($totalAchats, 3) ?> DT</p></div>
                    </div>
                </div>

                <div class="panel">
                    <h2 class="text-center text-gray-400 mb-4 uppercase tracking-widest border-b border-gray-700 pb-2">Tronçon de stockage</h2>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="border-r border-gray-700"><h3 class="font-bold text-amber-600 mb-2">Bois</h3><p class="text-3xl"><?= $stockBois ?> Unités</p></div>
                        <div class="border-r border-gray-700"><h3 class="font-bold text-blue-400 mb-2">Alum</h3><p class="text-3xl"><?= $stockAlum ?> Unités</p></div>
                        <div><h3 class="font-bold text-gray-400 mb-2">Fer</h3><p class="text-3xl"><?= $stockFer ?> Unités</p></div>
                    </div>
                </div>
            </div>

            <!-- CALCULATEUR DE MARGE -->
            <div id="sec-marge" class="tab-content hidden panel">
                <h2 class="text-xl mb-4 border-b border-gray-700 pb-2 text-emerald-400">Calculateur de Marge de Gain (25% - 30%)</h2>
                
                <div class="max-w-md mx-auto my-6 space-y-4">
                    <label class="block text-sm font-medium text-gray-300">Prix d'achat (DT) :</label>
                    <input type="number" id="prixAchat" step="0.001" placeholder="Exemple: 100.000" oninput="calculerMarge()" class="w-full text-lg p-3">
                </div>

                <div class="grid grid-cols-2 gap-6 my-8">
                    <div class="bg-gray-900 border border-teal-800 p-6 rounded-lg text-center space-y-3">
                        <h3 class="text-lg font-bold text-teal-400 uppercase">Marge Minimum (25%)</h3>
                        <p class="text-sm text-gray-400">Bénéfice estimé :</p>
                        <p class="text-2xl font-bold text-teal-300"><span id="benefMin">0.000</span> DT</p>
                        <hr class="border-gray-800 my-2">
                        <p class="text-xs text-gray-400">Prix de Vente Conseillé :</p>
                        <p class="text-xl font-bold text-white"><span id="prixVenteMin">0.000</span> DT</p>
                    </div>

                    <div class="bg-gray-900 border border-emerald-800 p-6 rounded-lg text-center space-y-3">
                        <h3 class="text-lg font-bold text-emerald-400 uppercase">Marge Maximum (30%)</h3>
                        <p class="text-sm text-gray-400">Bénéfice estimé :</p>
                        <p class="text-2xl font-bold text-emerald-300"><span id="benefMax">0.000</span> DT</p>
                        <hr class="border-gray-800 my-2">
                        <p class="text-xs text-gray-400">Prix de Vente Conseillé :</p>
                        <p class="text-xl font-bold text-white"><span id="prixVenteMax">0.000</span> DT</p>
                    </div>
                </div>
            </div>

            <!-- STOCKAGE -->
            <div id="sec-stockage" class="tab-content hidden panel">
                <h2 class="text-xl mb-4 border-b border-gray-700 pb-2">Ajouter un produit</h2>
                <form action="actions.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="action" value="add_produit">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="nom" placeholder="Nom du produit" required>
                        <select name="type_produit"><option value="Porte">Porte</option><option value="Fenêtre">Fenêtre</option></select>
                        <select name="materiau"><option value="Aluminium">Aluminium</option><option value="Bois">Bois</option><option value="Fer">Fer</option></select>
                        <input type="number" name="quantite_stock" placeholder="Quantité Initiale" required>
                    </div>
                    <textarea name="description" placeholder="Description" class="w-full"></textarea>
                    <input type="file" name="image" class="w-full">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Ajouter Produit</button>
                </form>

                <div class="flex justify-between items-center mt-8 mb-2 border-b border-gray-700 pb-2">
                    <h3 class="text-lg font-bold">Liste des Produits</h3>
                    <input type="text" id="searchProduit" onkeyup="filterTable('searchProduit', 'tableProduit')" placeholder="🔍 Rechercher un produit..." class="w-64">
                </div>

                <table id="tableProduit" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="p-2">Image</th>
                            <th class="p-2">Nom</th>
                            <th class="p-2">Matériau</th>
                            <th class="p-2">Type</th>
                            <th class="p-2">Description</th>
                            <th class="p-2">Stock</th>
                            <th class="p-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($produits as $p): ?>
                        <tr class="border-b border-gray-800">
                            <td class="p-2">
                                <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="Produit" class="w-12 h-12 object-cover rounded border border-gray-700" onerror="this.src='uploads/default_product.png'">
                            </td>
                            <td class="p-2"><?= htmlspecialchars($p['nom']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($p['materiau']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($p['type_produit']) ?></td>
                            <td class="p-2 text-sm text-gray-400"><?= htmlspecialchars($p['description'] ?? '') ?></td>
                            <td class="p-2"><?= $p['quantite_stock'] ?></td>
                            <td class="p-2 space-x-2">
                                <button onclick='openEditModal("produit", <?= json_encode($p) ?>)' class="text-yellow-400 hover:underline">Éditer</button>
                                <a href="actions.php?action=delete&type=produit&id=<?= $p['id'] ?>" class="text-red-500 hover:underline" onclick="return confirm('Supprimer ce produit?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- CLIENTS -->
            <div id="sec-client" class="tab-content hidden panel">
                <h2 class="text-xl mb-4 border-b border-gray-700 pb-2">Ajouter un client</h2>
                <form action="actions.php" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="add_client">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="nom" placeholder="Nom Complet" required>
                        <input type="text" name="telephone" placeholder="Téléphone">
                    </div>
                    <textarea name="adresse" placeholder="Adresse" class="w-full"></textarea>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Ajouter Client</button>
                </form>

                <div class="flex justify-between items-center mt-8 mb-2 border-b border-gray-700 pb-2">
                    <h3 class="text-lg font-bold">Liste des Clients</h3>
                    <input type="text" id="searchClient" onkeyup="filterTable('searchClient', 'tableClient')" placeholder="🔍 Rechercher un client..." class="w-64">
                </div>

                <table id="tableClient" class="w-full text-left border-collapse">
                    <thead><tr class="border-b border-gray-700"><th class="p-2">Nom</th><th class="p-2">Téléphone</th><th class="p-2">Adresse</th><th class="p-2">Action</th></tr></thead>
                    <tbody>
                        <?php foreach($clients as $c): ?>
                        <tr class="border-b border-gray-800">
                            <td class="p-2"><?= htmlspecialchars($c['nom']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($c['telephone']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($c['adresse']) ?></td>
                            <td class="p-2 space-x-2">
                                <button onclick='openEditModal("client", <?= json_encode($c) ?>)' class="text-yellow-400 hover:underline">Éditer</button>
                                <a href="actions.php?action=delete&type=client&id=<?= $c['id'] ?>" class="text-red-500 hover:underline" onclick="return confirm('Supprimer ce client?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- FOURNISSEURS -->
            <div id="sec-fournisseur" class="tab-content hidden panel">
                <h2 class="text-xl mb-4 border-b border-gray-700 pb-2">Ajouter un Fournisseur</h2>
                <form action="actions.php" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="add_fournisseur">
                    <div class="grid grid-cols-3 gap-4">
                        <input type="text" name="nom" placeholder="Nom Contact" required>
                        <input type="text" name="societe" placeholder="Société">
                        <input type="text" name="telephone" placeholder="Téléphone">
                    </div>
                    <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded">Ajouter Fournisseur</button>
                </form>

                <div class="flex justify-between items-center mt-8 mb-2 border-b border-gray-700 pb-2">
                    <h3 class="text-lg font-bold">Liste des Fournisseurs</h3>
                    <input type="text" id="searchFournisseur" onkeyup="filterTable('searchFournisseur', 'tableFournisseur')" placeholder="🔍 Rechercher un fournisseur..." class="w-64">
                </div>

                <table id="tableFournisseur" class="w-full text-left border-collapse">
                    <thead><tr class="border-b border-gray-700"><th class="p-2">Nom</th><th class="p-2">Société</th><th class="p-2">Téléphone</th><th class="p-2">Action</th></tr></thead>
                    <tbody>
                        <?php foreach($fournisseurs as $f): ?>
                        <tr class="border-b border-gray-800">
                            <td class="p-2"><?= htmlspecialchars($f['nom']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($f['societe']) ?></td>
                            <td class="p-2"><?= htmlspecialchars($f['telephone']) ?></td>
                            <td class="p-2 space-x-2">
                                <button onclick='openEditModal("fournisseur", <?= json_encode($f) ?>)' class="text-yellow-400 hover:underline">Éditer</button>
                                <a href="actions.php?action=delete&type=fournisseur&id=<?= $f['id'] ?>" class="text-red-500 hover:underline" onclick="return confirm('Supprimer ce fournisseur?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TRANSACTIONS -->
            <div id="sec-transactions" class="tab-content hidden panel">
                <h2 class="text-xl mb-4 border-b border-gray-700 pb-2">Ajouter une Transaction</h2>
                <form action="actions.php" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="add_transaction">
                    <div class="grid grid-cols-3 gap-4">
                        <select name="type_transaction" required><option value="Vente">Vente (Client)</option><option value="Achat">Achat (Fournisseur)</option></select>
                        
                        <div>
                            <select name="produit_id" id="add_tx_produit" onchange="updateProductPreview('add_tx_produit', 'add_tx_preview')" required class="w-full">
                                <option value="" data-image="default_product.png">Sélectionner Produit</option>
                                <?php foreach($produits as $p): ?>
                                    <option value="<?= $p['id'] ?>" data-image="<?= htmlspecialchars($p['image']) ?>"><?= htmlspecialchars($p['nom']) ?> (Stock: <?= $p['quantite_stock'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <select name="etat_paiement"><option value="Payé">Payé</option><option value="Impayé">Impayé</option><option value="Avance">Avance</option></select>
                        <select name="client_id"><option value="">Sélectionner Client (Si Vente)</option><?php foreach($clients as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option><?php endforeach; ?></select>
                        <select name="fournisseur_id"><option value="">Sélectionner Fournisseur (Si Achat)</option><?php foreach($fournisseurs as $f): ?><option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option><?php endforeach; ?></select>
                        <input type="number" name="quantite" placeholder="Quantité" required>
                        <input type="number" step="0.001" name="prix_unitaire" placeholder="Prix Unitaire (DT)" required>
                    </div>

                    <div class="flex items-center space-x-3 bg-gray-900 p-3 rounded border border-gray-800">
                        <span class="text-sm text-gray-400">Aperçu Produit:</span>
                        <img id="add_tx_preview" src="uploads/default_product.png" class="w-12 h-12 object-cover rounded border border-gray-700" alt="Aperçu">
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Enregistrer Transaction</button>
                </form>

                <div class="flex justify-between items-center mt-8 mb-2 border-b border-gray-700 pb-2">
                    <h3 class="text-lg font-bold">Historique des Transactions</h3>
                    <input type="text" id="searchTransaction" onkeyup="filterTable('searchTransaction', 'tableTransaction')" placeholder="🔍 Rechercher une transaction..." class="w-64">
                </div>

                <table id="tableTransaction" class="w-full text-left border-collapse">
                    <thead><tr class="border-b border-gray-700"><th class="p-2">Image</th><th class="p-2">Type</th><th class="p-2">Produit</th><th class="p-2">Partie</th><th class="p-2">Quantité</th><th class="p-2">Total (DT)</th><th class="p-2">État</th><th class="p-2">Action</th></tr></thead>
                    <tbody>
                        <?php foreach($transactions as $t): ?>
                        <tr class="border-b border-gray-800">
                            <td class="p-2">
                                <img src="uploads/<?= htmlspecialchars($t['produit_image'] ?? 'default_product.png') ?>" alt="Aperçu" class="w-10 h-10 object-cover rounded border border-gray-700" onerror="this.src='uploads/default_product.png'">
                            </td>
                            <td class="p-2 font-bold <?= $t['type_transaction'] === 'Vente' ? 'text-blue-400' : 'text-yellow-400' ?>"><?= $t['type_transaction'] ?></td>
                            <td class="p-2"><?= htmlspecialchars($t['produit_nom'] ?? 'N/A') ?></td>
                            <td class="p-2"><?= htmlspecialchars($t['client_nom'] ?? $t['fournisseur_nom'] ?? 'N/A') ?></td>
                            <td class="p-2"><?= $t['quantite'] ?></td>
                            <td class="p-2"><?= number_format($t['montant_total'], 3) ?></td>
                            <td class="p-2"><?= $t['etat_paiement'] ?></td>
                            <td class="p-2 space-x-2">
                                <button onclick='openEditModal("transaction", <?= json_encode($t) ?>)' class="text-yellow-400 hover:underline">Éditer</button>
                                <a href="actions.php?action=delete&type=transaction&id=<?= $t['id'] ?>" class="text-red-500 hover:underline" onclick="return confirm('Supprimer cette transaction?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- PDF TAB -->
            <div id="sec-pdf" class="tab-content hidden panel text-center py-10">
                <h2 class="text-2xl font-bold mb-4">Générer le rapport PDF</h2>
                <p class="text-gray-400 mb-6">Téléchargez les journaux des transactions et le bilan financier sous format PDF.</p>
                <a href="pdf.php" target="_blank" class="bg-red-700 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-bold inline-flex items-center space-x-2">
                    <i class="fas fa-file-pdf"></i>
                    <span>Ouvrir & Télécharger PDF</span>
                </a>
            </div>

        </main>
    </div>

    <!-- UNIVERSAL EDIT MODAL -->
    <div id="editModal" class="fixed inset-0 bg-black/80 flex items-center justify-center hidden z-50 p-4">
        <div class="bg-gray-900 border border-gray-700 rounded-lg p-6 w-full max-w-lg relative text-white">
            <button onclick="closeEditModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white text-xl font-bold">&times;</button>
            <h2 id="modalTitle" class="text-xl font-bold mb-4 border-b border-gray-700 pb-2 text-yellow-400">Modifier Record</h2>
            <form id="editForm" action="actions.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" id="modalAction">
                <input type="hidden" name="id" id="modalId">
                <input type="hidden" name="current_image" id="modalCurrentImage">
                
                <div id="modalFields" class="space-y-3"></div>

                <div class="flex justify-end space-x-2 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-500">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const produitsData = <?= json_encode($produits) ?>;
        const clientsData = <?= json_encode($clients) ?>;
        const fournisseursData = <?= json_encode($fournisseurs) ?>;

        function switchTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            const target = document.getElementById('sec-' + tabId);
            if (target) target.classList.remove('hidden');
        }

        function filterTable(inputId, tableId) {
            const input = document.getElementById(inputId);
            const filter = input.value.toLowerCase();
            const table = document.getElementById(tableId);
            const tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let rowText = tr[i].textContent || tr[i].innerText;
                if (rowText.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }

        function calculerMarge() {
            const val = parseFloat(document.getElementById('prixAchat').value) || 0;
            const minBenef = val * 0.25;
            const maxBenef = val * 0.30;
            
            document.getElementById('benefMin').innerText = minBenef.toFixed(3);
            document.getElementById('prixVenteMin').innerText = (val + minBenef).toFixed(3);
            
            document.getElementById('benefMax').innerText = maxBenef.toFixed(3);
            document.getElementById('prixVenteMax').innerText = (val + maxBenef).toFixed(3);
        }

        function updateProductPreview(selectId, imgId) {
            const sel = document.getElementById(selectId);
            const img = document.getElementById(imgId);
            if (sel && img) {
                const opt = sel.options[sel.selectedIndex];
                const file = opt ? opt.getAttribute('data-image') : 'default_product.png';
                img.src = 'uploads/' + (file || 'default_product.png');
            }
        }

        function openEditModal(type, data) {
            const modal = document.getElementById('editModal');
            const fields = document.getElementById('modalFields');
            const modalAction = document.getElementById('modalAction');
            const modalId = document.getElementById('modalId');
            const modalTitle = document.getElementById('modalTitle');

            modalId.value = data.id;
            fields.innerHTML = '';

            if (type === 'client') {
                modalAction.value = 'edit_client';
                modalTitle.innerText = 'Modifier Client';
                fields.innerHTML = `
                    <input type="text" name="nom" value="${data.nom || ''}" placeholder="Nom" class="w-full" required>
                    <input type="text" name="telephone" value="${data.telephone || ''}" placeholder="Téléphone" class="w-full">
                    <textarea name="adresse" placeholder="Adresse" class="w-full">${data.adresse || ''}</textarea>
                `;
            } else if (type === 'fournisseur') {
                modalAction.value = 'edit_fournisseur';
                modalTitle.innerText = 'Modifier Fournisseur';
                fields.innerHTML = `
                    <input type="text" name="nom" value="${data.nom || ''}" placeholder="Nom Contact" class="w-full" required>
                    <input type="text" name="societe" value="${data.societe || ''}" placeholder="Société" class="w-full">
                    <input type="text" name="telephone" value="${data.telephone || ''}" placeholder="Téléphone" class="w-full">
                `;
            } else if (type === 'produit') {
                modalAction.value = 'edit_produit';
                modalTitle.innerText = 'Modifier Produit';
                document.getElementById('modalCurrentImage').value = data.image || 'default_product.png';
                fields.innerHTML = `
                    <input type="text" name="nom" value="${data.nom || ''}" placeholder="Nom" class="w-full" required>
                    <select name="type_produit" class="w-full">
                        <option value="Porte" ${data.type_produit === 'Porte' ? 'selected' : ''}>Porte</option>
                        <option value="Fenêtre" ${data.type_produit === 'Fenêtre' ? 'selected' : ''}>Fenêtre</option>
                    </select>
                    <select name="materiau" class="w-full">
                        <option value="Aluminium" ${data.materiau === 'Aluminium' ? 'selected' : ''}>Aluminium</option>
                        <option value="Bois" ${data.materiau === 'Bois' ? 'selected' : ''}>Bois</option>
                        <option value="Fer" ${data.materiau === 'Fer' ? 'selected' : ''}>Fer</option>
                    </select>
                    <input type="number" name="quantite_stock" value="${data.quantite_stock || 0}" placeholder="Quantité Stock" class="w-full" required>
                    <textarea name="description" placeholder="Description" class="w-full">${data.description || ''}</textarea>
                    <div class="flex items-center space-x-3">
                        <img src="uploads/${data.image || 'default_product.png'}" class="w-12 h-12 object-cover rounded border border-gray-700">
                        <input type="file" name="image" class="w-full">
                    </div>
                `;
            } else if (type === 'transaction') {
                modalAction.value = 'edit_transaction';
                modalTitle.innerText = 'Modifier Transaction';

                let pOpts = produitsData.map(p => `<option value="${p.id}" ${p.id == data.produit_id ? 'selected' : ''} data-image="${p.image}">${p.nom}</option>`).join('');
                let cOpts = `<option value="">Sélectionner Client</option>` + clientsData.map(c => `<option value="${c.id}" ${c.id == data.client_id ? 'selected' : ''}>${c.nom}</option>`).join('');
                let fOpts = `<option value="">Sélectionner Fournisseur</option>` + fournisseursData.map(f => `<option value="${f.id}" ${f.id == data.fournisseur_id ? 'selected' : ''}>${f.nom}</option>`).join('');

                fields.innerHTML = `
                    <select name="type_transaction" class="w-full" required>
                        <option value="Vente" ${data.type_transaction === 'Vente' ? 'selected' : ''}>Vente</option>
                        <option value="Achat" ${data.type_transaction === 'Achat' ? 'selected' : ''}>Achat</option>
                    </select>
                    <select name="produit_id" id="edit_tx_produit" onchange="updateProductPreview('edit_tx_produit', 'edit_tx_preview')" class="w-full" required>${pOpts}</select>
                    <select name="etat_paiement" class="w-full">
                        <option value="Payé" ${data.etat_paiement === 'Payé' ? 'selected' : ''}>Payé</option>
                        <option value="Impayé" ${data.etat_paiement === 'Impayé' ? 'selected' : ''}>Impayé</option>
                        <option value="Avance" ${data.etat_paiement === 'Avance' ? 'selected' : ''}>Avance</option>
                    </select>
                    <select name="client_id" class="w-full">${cOpts}</select>
                    <select name="fournisseur_id" class="w-full">${fOpts}</select>
                    <input type="number" name="quantite" value="${data.quantite}" placeholder="Quantité" class="w-full" required>
                    <input type="number" step="0.001" name="prix_unitaire" value="${data.prix_unitaire}" placeholder="Prix Unitaire" class="w-full" required>
                    <div class="flex items-center space-x-3 bg-gray-900 p-2 rounded">
                        <span class="text-sm text-gray-400">Aperçu Produit:</span>
                        <img id="edit_tx_preview" src="uploads/${data.produit_image || 'default_product.png'}" class="w-10 h-10 object-cover rounded border border-gray-700">
                    </div>
                `;
            }

            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        const urlParams = new URLSearchParams(window.location.search);
        const currentTab = urlParams.get('tab') || 'dashboard';
        switchTab(currentTab);
    </script>
</body>
</html>