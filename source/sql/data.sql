CREATE DATABASE IF NOT EXISTS Dons;
USE Dons;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'utilisateur',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS villes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    region VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS besoins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ville_id INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    unite VARCHAR(30) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL DEFAULT 0,
    est_defaut TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ville_id) REFERENCES villes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS dons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    ville_id INT DEFAULT NULL,
    type VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    unite VARCHAR(30) NOT NULL,
    est_defaut TINYINT(1) NOT NULL DEFAULT 0,
    reduction_pourcent DECIMAL(5,2) NOT NULL DEFAULT 0,
    date_don TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (ville_id) REFERENCES villes(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS besoins_defauts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ville_id INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    unite VARCHAR(30) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL DEFAULT 0,
    est_defaut TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS dons_defauts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    ville_id INT DEFAULT NULL,
    type VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    unite VARCHAR(30) NOT NULL,
    est_defaut TINYINT(1) NOT NULL DEFAULT 1,
    reduction_pourcent DECIMAL(5,2) NOT NULL DEFAULT 0,
    date_don TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS distributions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    besoin_id INT NOT NULL,
    don_id INT NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    date_distribution TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (besoin_id) REFERENCES besoins(id) ON DELETE CASCADE,
    FOREIGN KEY (don_id) REFERENCES dons(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS achats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    besoin_id INT NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL,
    montant_total DECIMAL(12,2) NOT NULL,
    date_achat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (besoin_id) REFERENCES besoins(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS ventes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    don_id INT NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL,
    reduction_pourcent DECIMAL(5,2) NOT NULL DEFAULT 10,
    prix_reduit DECIMAL(12,2) NOT NULL,
    montant_total DECIMAL(12,2) NOT NULL,
    date_vente TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (don_id) REFERENCES dons(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS config (
    cle VARCHAR(50) PRIMARY KEY,
    valeur VARCHAR(255) NOT NULL
);

-- Utilisateurs
INSERT INTO users (nom, email, mot_de_passe, role) VALUES
('Admin BNGRC', 'admin@vonjymaika.mg', '1234', 'admin'),
('Rakoto Jean', 'rakoto@mail.mg', '1234', 'utilisateur'),
('Rasoa Marie', 'rasoa@mail.mg', '1234', 'utilisateur');

-- Villes
INSERT INTO villes (nom, region) VALUES
('Ambatondrazaka', 'Alaotra-Mangoro'),
('Ambositra', 'Amoron_i Mania'),
('Antananarivo', 'Analamanga'),
('Fenoarivo Atsinanana', 'Analanjirofo'),
('Ambovombe', 'Androy'),
('Tolagnaro', 'Anosy'),
('Toliara', 'Atsimo-Andrefana'),
('Farafangana', 'Atsimo-Atsinanana'),
('Toamasina', 'Atsinanana'),
('Maevatanana', 'Betsiboka'),
('Mahajanga', 'Boeny'),
('Tsiroanomandidy', 'Bongolava'),
('Antsiranana', 'Diana'),
('Fianarantsoa', 'Haute Matsiatra'),
('Ihosy', 'Ihorombe'),
('Miarinarivo', 'Itasy'),
('Maintirano', 'Melaky'),
('Morondava', 'Menabe'),
('Sambava', 'Sava'),
('Antsohihy', 'Sofia'),
('Antsirabe', 'Vakinankaratra'),
('Mananjary', 'Vatovavy'),
('Manakara', 'Fitovinany');

-- Configuration
INSERT INTO config (cle, valeur) VALUES ('reduction_vente', '10');

-- 10 Besoins par defaut
INSERT INTO besoins_defauts (ville_id, type, nom, quantite, unite, prix_unitaire, est_defaut) VALUES
(3, 'nature', 'Riz', 1000, 'kg', 2500, 1),
(3, 'materiaux', 'Tole', 150, 'piece', 35000, 1),
(3, 'argent', 'Argent', 2000000, 'Ar', 0, 1),
(9, 'nature', 'Riz', 800, 'kg', 2500, 1),
(9, 'materiaux', 'Tole', 100, 'piece', 35000, 1),
(11, 'nature', 'Riz', 600, 'kg', 2500, 1),
(14, 'nature', 'Riz', 500, 'kg', 2500, 1),
(7, 'materiaux', 'Tole', 120, 'piece', 35000, 1),
(13, 'argent', 'Argent', 1500000, 'Ar', 0, 1),
(21, 'nature', 'Riz', 400, 'kg', 2500, 1);

-- 10 Dons par defaut
INSERT INTO dons_defauts (user_id, ville_id, type, nom, quantite, unite, est_defaut) VALUES
(2, NULL, 'nature', 'Riz', 500, 'kg', 1),
(3, NULL, 'nature', 'Riz', 300, 'kg', 1),
(1, NULL, 'materiaux', 'Tole', 200, 'piece', 1),
(2, 3, 'materiaux', 'Tole', 100, 'piece', 1),
(1, NULL, 'argent', 'Argent', 1000000, 'Ar', 1),
(3, NULL, 'argent', 'Argent', 500000, 'Ar', 1),
(2, NULL, 'nature', 'Huile', 200, 'litre', 1),
(1, NULL, 'materiaux', 'Clou', 100, 'kg', 1),
(3, 9, 'nature', 'Riz', 400, 'kg', 1),
(1, NULL, 'argent', 'Argent', 800000, 'Ar', 1);

INSERT INTO besoins (ville_id, type, nom, quantite, unite, prix_unitaire, est_defaut)
SELECT ville_id, type, nom, quantite, unite, prix_unitaire, 1
FROM besoins_defauts;

INSERT INTO dons (user_id, ville_id, type, nom, quantite, unite, est_defaut, reduction_pourcent)
SELECT user_id, ville_id, type, nom, quantite, unite, 1, reduction_pourcent
FROM dons_defauts;
