<?php
require_once 'db.php';

// Fetch summary metrics
$totalVentes = (float)$pdo->query("SELECT COALESCE(SUM(montant_total), 0) FROM transactions WHERE type_transaction='Vente'")->fetchColumn();
$totalAchats = (float)$pdo->query("SELECT COALESCE(SUM(montant_total), 0) FROM transactions WHERE type_transaction='Achat'")->fetchColumn();
$netProfit = $totalVentes - $totalAchats;
$share30 = $netProfit * 0.30;
$share25 = $netProfit * 0.25;

// Fetch transaction logs
$transactions = $pdo->query("SELECT t.*, p.nom as produit_nom, c.nom as client_nom, f.nom as fournisseur_nom 
                            FROM transactions t 
                            LEFT JOIN produits p ON t.produit_id=p.id 
                            LEFT JOIN clients c ON t.client_id=c.id 
                            LEFT JOIN fournisseurs f ON t.fournisseur_id=f.id 
                            ORDER BY t.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journaux & Statistiques - IBTH</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; margin: 30px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .grid { display: flex; justify-content: space-between; margin-bottom: 20px; background: #f4f4f4; padding: 15px; border-radius: 6px; }
        .card { text-align: center; }
        .card p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; font-size: 13px; }
        th { background: #e5e5e5; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            🖨️ Imprimer / Télécharger PDF
        </button>
        <a href="index.php" style="margin-left: 15px; text-decoration: none; color: #555;">← Retour au tableau de bord</a>
    </div>

    <div class="header">
        <h1>IBTH Aluminium & Bois & Fer</h1>
        <p>Rapport Financier & Journaux des Transactions</p>
        <small>Généré le <?= date('d/m/Y à H:i') ?></small>
    </div>

    <div class="grid">
        <div class="card">
            <strong>Profit Net</strong>
            <p><?= number_format($netProfit, 3) ?> DT</p>
        </div>
        <div class="card">
            <strong>Part 30%</strong>
            <p><?= number_format($share30, 3) ?> DT</p>
        </div>
        <div class="card">
            <strong>Part 25%</strong>
            <p><?= number_format($share25, 3) ?> DT</p>
        </div>
        <div class="card">
            <strong>Total Ventes</strong>
            <p><?= number_format($totalVentes, 3) ?> DT</p>
        </div>
        <div class="card">
            <strong>Total Achats</strong>
            <p><?= number_format($totalAchats, 3) ?> DT</p>
        </div>
    </div>

    <h2>Historique des Transactions</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Type</th>
                <th>Produit</th>
                <th>Client / Fournisseur</th>
                <th>Quantité</th>
                <th>Prix Unit.</th>
                <th>Total</th>
                <th>État</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($transactions as $t): ?>
            <tr>
                <td>#<?= $t['id'] ?></td>
                <td><?= $t['date_transaction'] ?></td>
                <td><?= $t['type_transaction'] ?></td>
                <td><?= htmlspecialchars($t['produit_nom'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($t['client_nom'] ?? $t['fournisseur_nom'] ?? 'N/A') ?></td>
                <td><?= $t['quantite'] ?></td>
                <td><?= number_format($t['prix_unitaire'], 3) ?> DT</td>
                <td><strong><?= number_format($t['montant_total'], 3) ?> DT</strong></td>
                <td><?= $t['etat_paiement'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>