<?php
require_once 'db.php';

$action = $_REQUEST['action'] ?? '';
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// --- 1. DELETE HANDLER ---
if ($action === 'delete') {
    $type = $_GET['type'] ?? '';
    $id = (int)($_GET['id'] ?? 0);
    $tables = [
        'client'      => 'clients',
        'fournisseur' => 'fournisseurs',
        'produit'     => 'produits',
        'commande'    => 'commandes',
        'transaction' => 'transactions'
    ];

    if (isset($tables[$type]) && $id > 0) {
        $table = $tables[$type];
        if ($type === 'produit') {
            $p = $pdo->prepare("SELECT image FROM produits WHERE id = ?");
            $p->execute([$id]);
            $img = $p->fetchColumn();
            if ($img && $img !== 'default_product.png' && file_exists($uploadDir . $img)) {
                unlink($uploadDir . $img);
            }
        }
        $stmt = $pdo->prepare("DELETE FROM `$table` WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: index.php?tab=" . urlencode($type));
    exit;
}

// --- 2. CLIENT HANDLERS ---
elseif ($action === 'add_client') {
    $stmt = $pdo->prepare("INSERT INTO clients (nom, telephone, adresse) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['nom'], $_POST['telephone'], $_POST['adresse']]);
    header("Location: index.php?tab=client");
    exit;
}
elseif ($action === 'edit_client') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare("UPDATE clients SET nom = ?, telephone = ?, adresse = ? WHERE id = ?");
    $stmt->execute([$_POST['nom'], $_POST['telephone'], $_POST['adresse'], $id]);
    header("Location: index.php?tab=client");
    exit;
}

// --- 3. FOURNISSEUR HANDLERS ---
elseif ($action === 'add_fournisseur') {
    $stmt = $pdo->prepare("INSERT INTO fournisseurs (nom, societe, telephone) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['nom'], $_POST['societe'], $_POST['telephone']]);
    header("Location: index.php?tab=fournisseur");
    exit;
}
elseif ($action === 'edit_fournisseur') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare("UPDATE fournisseurs SET nom = ?, societe = ?, telephone = ? WHERE id = ?");
    $stmt->execute([$_POST['nom'], $_POST['societe'], $_POST['telephone'], $id]);
    header("Location: index.php?tab=fournisseur");
    exit;
}

// --- 4. PRODUIT HANDLERS ---
elseif ($action === 'add_produit') {
    $imageName = 'default_product.png';
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }
    $stmt = $pdo->prepare("INSERT INTO produits (nom, type_produit, materiau, description, image, quantite_stock) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['nom'], $_POST['type_produit'], $_POST['materiau'], $_POST['description'], $imageName, (int)$_POST['quantite_stock']]);
    header("Location: index.php?tab=stockage");
    exit;
}
elseif ($action === 'edit_produit') {
    $id = (int)$_POST['id'];
    $imageName = $_POST['current_image'] ?? 'default_product.png';

    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        if (!empty($_POST['current_image']) && $_POST['current_image'] !== 'default_product.png' && file_exists($uploadDir . $_POST['current_image'])) {
            unlink($uploadDir . $_POST['current_image']);
        }
    }

    $stmt = $pdo->prepare("UPDATE produits SET nom = ?, type_produit = ?, materiau = ?, description = ?, image = ?, quantite_stock = ? WHERE id = ?");
    $stmt->execute([$_POST['nom'], $_POST['type_produit'], $_POST['materiau'], $_POST['description'], $imageName, (int)$_POST['quantite_stock'], $id]);
    header("Location: index.php?tab=stockage");
    exit;
}

// --- 5. TRANSACTION HANDLERS ---
elseif ($action === 'add_transaction') {
    $type = $_POST['type_transaction'];
    $produit_id = (int)$_POST['produit_id'];
    $quantite = (int)$_POST['quantite'];
    $prix_unitaire = (float)$_POST['prix_unitaire'];
    $montant_total = $quantite * $prix_unitaire;
    $client_id = !empty($_POST['client_id']) ? (int)$_POST['client_id'] : null;
    $fournisseur_id = !empty($_POST['fournisseur_id']) ? (int)$_POST['fournisseur_id'] : null;
    $etat_paiement = $_POST['etat_paiement'];
    $date_transaction = date('Y-m-d');

    $stmt = $pdo->prepare("INSERT INTO transactions (type_transaction, produit_id, client_id, fournisseur_id, quantite, prix_unitaire, montant_total, etat_paiement, date_transaction) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$type, $produit_id, $client_id, $fournisseur_id, $quantite, $prix_unitaire, $montant_total, $etat_paiement, $date_transaction]);

    if ($type === 'Achat') {
        $updateStock = $pdo->prepare("UPDATE produits SET quantite_stock = quantite_stock + ? WHERE id = ?");
        $updateStock->execute([$quantite, $produit_id]);
    } else if ($type === 'Vente') {
        $updateStock = $pdo->prepare("UPDATE produits SET quantite_stock = GREATEST(0, quantite_stock - ?) WHERE id = ?");
        $updateStock->execute([$quantite, $produit_id]);
    }

    header("Location: index.php?tab=transactions");
    exit;
}
elseif ($action === 'edit_transaction') {
    $id = (int)$_POST['id'];
    $type = $_POST['type_transaction'];
    $produit_id = (int)$_POST['produit_id'];
    $quantite = (int)$_POST['quantite'];
    $prix_unitaire = (float)$_POST['prix_unitaire'];
    $montant_total = $quantite * $prix_unitaire;
    $client_id = !empty($_POST['client_id']) ? (int)$_POST['client_id'] : null;
    $fournisseur_id = !empty($_POST['fournisseur_id']) ? (int)$_POST['fournisseur_id'] : null;
    $etat_paiement = $_POST['etat_paiement'];

    $stmt = $pdo->prepare("UPDATE transactions SET type_transaction = ?, produit_id = ?, client_id = ?, fournisseur_id = ?, quantite = ?, prix_unitaire = ?, montant_total = ?, etat_paiement = ? WHERE id = ?");
    $stmt->execute([$type, $produit_id, $client_id, $fournisseur_id, $quantite, $prix_unitaire, $montant_total, $etat_paiement, $id]);

    header("Location: index.php?tab=transactions");
    exit;
}

header("Location: index.php");
exit;