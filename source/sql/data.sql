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
    ordre INT NOT NULL DEFAULT 0,
    type VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    unite VARCHAR(30) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL DEFAULT 0,
    date_besoin DATE NOT NULL DEFAULT (CURRENT_DATE),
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
    ordre INT NOT NULL DEFAULT 0,
    type VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    unite VARCHAR(30) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL DEFAULT 0,
    date_besoin DATE NOT NULL DEFAULT (CURRENT_DATE),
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
('Manakara', 'Fitovinany'),
('Nosy Be', 'Diana');

-- Configuration
INSERT INTO config (cle, valeur) VALUES ('reduction_vente', '10');

-- 26 Besoins par defaut
INSERT INTO besoins_defauts (ville_id, ordre, type, nom, quantite, unite, prix_unitaire, date_besoin, est_defaut) VALUES
(9, 17, 'nature', 'Riz', 800, 'kg', 3000, '2026-02-16', 1),
(9, 4, 'nature', 'Eau', 1500, 'L', 1000, '2026-02-15', 1),
(9, 23, 'materiaux', 'Tole', 120, 'piece', 25000, '2026-02-16', 1),
(9, 1, 'materiaux', 'Bache', 200, 'piece', 15000, '2026-02-15', 1),
(9, 12, 'argent', 'Argent', 12000000, 'Ar', 1, '2026-02-16', 1),
(22, 9, 'nature', 'Riz', 500, 'kg', 3000, '2026-02-15', 1),
(22, 25, 'nature', 'Huile', 120, 'L', 6000, '2026-02-16', 1),
(22, 6, 'materiaux', 'Tole', 80, 'piece', 25000, '2026-02-15', 1),
(22, 19, 'materiaux', 'Clous', 60, 'kg', 8000, '2026-02-16', 1),
(22, 3, 'argent', 'Argent', 6000000, 'Ar', 1, '2026-02-15', 1),
(8, 21, 'nature', 'Riz', 600, 'kg', 3000, '2026-02-16', 1),
(8, 14, 'nature', 'Eau', 1000, 'L', 1000, '2026-02-15', 1),
(8, 8, 'materiaux', 'Bache', 150, 'piece', 15000, '2026-02-16', 1),
(8, 26, 'materiaux', 'Bois', 100, 'piece', 10000, '2026-02-15', 1),
(8, 10, 'argent', 'Argent', 8000000, 'Ar', 1, '2026-02-16', 1),
(24, 5, 'nature', 'Riz', 300, 'kg', 3000, '2026-02-15', 1),
(24, 18, 'nature', 'Haricots', 200, 'kg', 4000, '2026-02-16', 1),
(24, 2, 'materiaux', 'Tole', 40, 'piece', 25000, '2026-02-15', 1),
(24, 24, 'materiaux', 'Clous', 30, 'kg', 8000, '2026-02-16', 1),
(24, 7, 'argent', 'Argent', 4000000, 'Ar', 1, '2026-02-15', 1),
(18, 11, 'nature', 'Riz', 700, 'kg', 3000, '2026-02-16', 1),
(18, 20, 'nature', 'Eau', 1200, 'L', 1000, '2026-02-15', 1),
(18, 15, 'materiaux', 'Bache', 180, 'piece', 15000, '2026-02-16', 1),
(18, 22, 'materiaux', 'Bois', 150, 'piece', 10000, '2026-02-15', 1),
(18, 13, 'argent', 'Argent', 10000000, 'Ar', 1, '2026-02-16', 1),
(9, 16, 'materiaux', 'groupe', 3, 'groupe', 6750000, '2026-02-15', 1);

-- 16 Dons par defaut
INSERT INTO dons_defauts (user_id, ville_id, type, nom, quantite, unite, est_defaut, reduction_pourcent, date_don) VALUES
(NULL, NULL, 'argent', 'Argent', 5000000, 'Ar', 1, 0, '2026-02-16'),
(NULL, NULL, 'argent', 'Argent', 3000000, 'Ar', 1, 0, '2026-02-16'),
(NULL, NULL, 'argent', 'Argent', 4000000, 'Ar', 1, 0, '2026-02-17'),
(NULL, NULL, 'argent', 'Argent', 1500000, 'Ar', 1, 0, '2026-02-17'),
(NULL, NULL, 'argent', 'Argent', 6000000, 'Ar', 1, 0, '2026-02-17'),
(NULL, NULL, 'nature', 'Riz', 400, 'kg', 1, 0, '2026-02-16'),
(NULL, NULL, 'nature', 'Eau', 600, 'L', 1, 0, '2026-02-16'),
(NULL, NULL, 'materiaux', 'Tole', 50, 'piece', 1, 0, '2026-02-17'),
(NULL, NULL, 'materiaux', 'Bache', 70, 'piece', 1, 0, '2026-02-17'),
(NULL, NULL, 'nature', 'Haricots', 100, 'kg', 1, 0, '2026-02-17'),
(NULL, NULL, 'nature', 'Riz', 2000, 'kg', 1, 0, '2026-02-18'),
(NULL, NULL, 'materiaux', 'Tole', 300, 'piece', 1, 0, '2026-02-18'),
(NULL, NULL, 'nature', 'Eau', 5000, 'L', 1, 0, '2026-02-18'),
(NULL, NULL, 'argent', 'Argent', 20000000, 'Ar', 1, 0, '2026-02-19'),
(NULL, NULL, 'materiaux', 'Bache', 500, 'piece', 1, 0, '2026-02-19'),
(NULL, NULL, 'nature', 'Haricots', 88, 'kg', 1, 0, '2026-02-17');

INSERT INTO besoins (ville_id, ordre, type, nom, quantite, unite, prix_unitaire, date_besoin, est_defaut)
SELECT ville_id, ordre, type, nom, quantite, unite, prix_unitaire, date_besoin, 1
FROM besoins_defauts;

INSERT INTO dons (user_id, ville_id, type, nom, quantite, unite, est_defaut, reduction_pourcent, date_don)
SELECT user_id, ville_id, type, nom, quantite, unite, 1, reduction_pourcent, date_don
FROM dons_defauts;
