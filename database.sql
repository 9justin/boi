CREATE DATABASE IF NOT EXISTS boissons_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boissons_db;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('client','gerant','comptable','chauffeur') DEFAULT 'client',
    telephone VARCHAR(20),
    adresse TEXT,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
    actif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS boissons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    prix_casier DECIMAL(10,2) NOT NULL DEFAULT 0,
    prix_demi_casier DECIMAL(10,2) NOT NULL DEFAULT 0,
    unite_par_casier INT NOT NULL DEFAULT 24,
    categorie VARCHAR(100),
    stock_casiers INT DEFAULT 0,
    stock_demi_casiers INT DEFAULT 0,
    actif TINYINT(1) DEFAULT 1,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    chauffeur_id INT,
    statut ENUM('en_attente','approuvee','refusee','en_livraison','livree') DEFAULT 'en_attente',
    mode_paiement ENUM('om','espece') NOT NULL,
    montant_total DECIMAL(10,2) NOT NULL DEFAULT 0,
    note_client TEXT,
    note_gerant TEXT,
    adresse_livraison TEXT,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_traitement DATETIME,
    date_livraison DATETIME,
    traite_par INT,
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (chauffeur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (traite_par) REFERENCES utilisateurs(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS details_commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    boisson_id INT NOT NULL,
    quantite_casiers INT DEFAULT 0,
    quantite_demi_casiers INT DEFAULT 0,
    prix_casier DECIMAL(10,2) NOT NULL DEFAULT 0,
    prix_demi_casier DECIMAL(10,2) NOT NULL DEFAULT 0,
    sous_total DECIMAL(10,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (boisson_id) REFERENCES boissons(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expediteur_id INT NOT NULL,
    destinataire_id INT,
    contenu TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    commande_id INT,
    FOREIGN KEY (expediteur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (destinataire_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (commande_id) REFERENCES commandes(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    mode_paiement ENUM('om','espece') NOT NULL,
    statut ENUM('en_attente','confirme','annule') DEFAULT 'confirme',
    date_transaction DATETIME DEFAULT CURRENT_TIMESTAMP,
    note TEXT,
    FOREIGN KEY (commande_id) REFERENCES commandes(id)
) ENGINE=InnoDB;

-- Comptes par défaut
INSERT INTO utilisateurs (nom,prenom,email,mot_de_passe,role,telephone) VALUES
('Mbaindig','Dieudonne','mbaindigssemdieudonne@gmail.com',SHA2('inconnue',256),'gerant','+235600000001'),
('Dieudonne','Comptable','dieudonne@gmail.com',SHA2('123456',256),'comptable','+235600000002');

-- Boissons par défaut
INSERT INTO boissons (nom,description,prix_casier,prix_demi_casier,unite_par_casier,categorie,stock_casiers,stock_demi_casiers) VALUES
('Coca-Cola','Boisson gazeuse au cola',8400,4200,24,'Sodas',50,25),
('Fanta Orange','Boisson gazeuse à l''orange',8400,4200,24,'Sodas',40,20),
('Sprite','Boisson gazeuse citron-lime',8400,4200,24,'Sodas',35,17),
('Eau Minérale 50cl','Eau minérale naturelle',4800,2400,24,'Eaux',100,50),
('Eau Minérale 1.5L','Grande bouteille eau minérale',6000,3000,12,'Eaux',60,30),
('Bière Gala','Bière locale légère',14400,7200,24,'Bières',30,15),
('Castel Beer','Bière blonde rafraîchissante',15600,7800,24,'Bières',25,12),
('Malta Guinness','Boisson maltée sans alcool',9600,4800,24,'Maltes',45,22),
('Jus d''Orange','Jus d''orange naturel 25cl',10800,5400,24,'Jus',20,10),
('Jus de Mangue','Jus de mangue tropical',10800,5400,24,'Jus',20,10),
('Lipton Ice Tea','Thé glacé au citron',9600,4800,24,'Thés',30,15),
('Red Bull','Boisson énergisante 25cl',28800,14400,24,'Énergisants',15,7);
