-- Create the new database
CREATE DATABASE IF NOT EXISTS ibth_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ibth_db;

CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    telephone VARCHAR(50),
    adresse TEXT
);

CREATE TABLE fournisseurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    societe VARCHAR(255),
    telephone VARCHAR(50)
);

-- Updated: Added 'type_produit' (e.g., Porte) and 'quantite_stock'
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    type_produit VARCHAR(100), 
    materiau ENUM('Aluminium', 'Bois', 'Fer') NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'default_product.png',
    quantite_stock INT DEFAULT 0
);

-- New: Commandes (Orders)
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(50),
    client_id INT NULL,
    fournisseur_id INT NULL,
    details TEXT,
    etat ENUM('En attente', 'En cours', 'Livrée', 'Annulée') DEFAULT 'En attente',
    date_commande DATE,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL,
    FOREIGN KEY (fournisseur_id) REFERENCES fournisseurs(id) ON DELETE SET NULL
);

-- New: Unified Transactions with states
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_transaction ENUM('Achat', 'Vente') NOT NULL,
    produit_id INT,
    client_id INT NULL,
    fournisseur_id INT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,3) NOT NULL,
    montant_total DECIMAL(10,3) NOT NULL,
    etat_paiement ENUM('Payé', 'Impayé', 'Avance') DEFAULT 'Payé',
    date_transaction DATE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE SET NULL,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL,
    FOREIGN KEY (fournisseur_id) REFERENCES fournisseurs(id) ON DELETE SET NULL
);