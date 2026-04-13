-- =============================================
-- BASE DE DONNÉES : Terrific Coffee
-- Version finale — 6 tables
-- =============================================

CREATE DATABASE IF NOT EXISTS terrific_coffee
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE terrific_coffee;

-- -----------------------------------------------
-- TABLE : categories
-- -----------------------------------------------
CREATE TABLE categories (
    id_categorie  INT AUTO_INCREMENT PRIMARY KEY,
    nom_categorie VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- TABLE : utilisateurs
-- -----------------------------------------------
CREATE TABLE utilisateurs (
    id_user      INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL,
    prenom       VARCHAR(100) NOT NULL,
    login        VARCHAR(80)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role         ENUM('admin','caissier') NOT NULL DEFAULT 'caissier',
    actif        TINYINT(1) DEFAULT 1,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- TABLE : clients
-- -----------------------------------------------
CREATE TABLE clients (
    id_client        INT AUTO_INCREMENT PRIMARY KEY,
    nom              VARCHAR(100) NOT NULL,
    prenom           VARCHAR(100) NOT NULL,
    telephone        VARCHAR(20),
    email            VARCHAR(150) UNIQUE,
    adresse          TEXT,
    date_inscription DATE DEFAULT (CURRENT_DATE),
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- TABLE : produits
-- -----------------------------------------------
CREATE TABLE produits (
    id_produit     INT AUTO_INCREMENT PRIMARY KEY,
    nom_produit    VARCHAR(150) NOT NULL,
    description    TEXT,
    prix_unitaire  DECIMAL(10,2) NOT NULL,
    quantite_stock INT NOT NULL DEFAULT 0,
    seuil_alerte   INT NOT NULL DEFAULT 5,
    id_categorie   INT NOT NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categorie) REFERENCES categories(id_categorie) ON DELETE RESTRICT
);

-- -----------------------------------------------
-- TABLE : ventes
-- -----------------------------------------------
CREATE TABLE ventes (
    id_vente      INT AUTO_INCREMENT PRIMARY KEY,
    date_vente    DATETIME DEFAULT CURRENT_TIMESTAMP,
    montant_total DECIMAL(10,2) DEFAULT 0.00,
    statut        ENUM('validee','annulee','archivee') DEFAULT 'validee',
    id_client     INT,
    id_user       INT NOT NULL,
    FOREIGN KEY (id_client) REFERENCES clients(id_client)      ON DELETE SET NULL,
    FOREIGN KEY (id_user)   REFERENCES utilisateurs(id_user)   ON DELETE RESTRICT
);

-- -----------------------------------------------
-- TABLE : lignes_vente
-- -----------------------------------------------
CREATE TABLE lignes_vente (
    id_ligne      INT AUTO_INCREMENT PRIMARY KEY,
    id_vente      INT           NOT NULL,
    id_produit    INT           NOT NULL,
    quantite      INT           NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    sous_total    DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_vente)   REFERENCES ventes(id_vente)     ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES produits(id_produit) ON DELETE RESTRICT
);

-- =============================================
-- DONNÉES DE TEST
-- =============================================

INSERT INTO categories (nom_categorie, description) VALUES
('Boissons chaudes',  'Cafés, thés, chocolats chauds'),
('Boissons froides',  'Jus, sodas, eaux minérales'),
('Pâtisseries',       'Viennoiseries et gâteaux'),
('Snacks salés',      'Sandwichs, quiches, tartes salées');

-- Mot de passe : admin123 (hashé avec password_hash)
INSERT INTO utilisateurs (nom, prenom, login, mot_de_passe, role) VALUES
('Terrific', 'Admin',   'admin',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Kamga',    'Rodrigue','rodrigue', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'caissier'),
('Bello',    'Aissatou','aissatou', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'caissier');

INSERT INTO clients (nom, prenom, telephone, email, adresse) VALUES
('Mbarga',  'Jean-Paul', '699123456', 'jean.mbarga@email.cm',  'Yaoundé, Bastos'),
('Essomba', 'Marie',     '677654321', 'marie.essomba@email.cm','Yaoundé, Biyem-assi'),
('Nguema',  'Paul',      '655789012', NULL,                    'Yaoundé, Mvog-ada');

INSERT INTO produits (nom_produit, description, prix_unitaire, quantite_stock, seuil_alerte, id_categorie) VALUES
('Café Espresso',    'Café court et fort',         500.00, 50, 10, 1),
('Café Latte',       'Café au lait onctueux',      700.00, 40, 10, 1),
('Cappuccino',       'Espresso + mousse de lait',  750.00, 35, 10, 1),
('Thé Vert',         'Thé importé premium',        400.00, 30,  5, 1),
('Jus d''Orange',    'Jus pressé frais',           600.00, 25,  5, 2),
('Eau Minérale',     'Eau minérale 50cl',          200.00, 60,  5, 2),
('Croissant',        'Croissant au beurre',        450.00, 20,  5, 3),
('Muffin Chocolat',  'Muffin artisanal',           550.00,  4,  5, 3),
('Sandwich Poulet',  'Sandwich poulet grillé',     900.00, 10,  3, 4);
