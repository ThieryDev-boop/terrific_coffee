-- ================================================
-- Sauvegarde Terrific Coffee
-- Date : 27/03/2026 à 12:17:26
-- Tables : 6
-- ================================================

SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------
-- Table : categories
-- -----------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id_categorie` int(11) NOT NULL AUTO_INCREMENT,
  `nom_categorie` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_categorie`),
  UNIQUE KEY `nom_categorie` (`nom_categorie`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id_categorie`, `nom_categorie`, `description`, `created_at`) VALUES
('1', 'Boissons chaudes', 'Cafés, thés, chocolats chauds', '2026-03-20 01:49:45'),
('2', 'Boissons froides', 'Jus, sodas, eaux minérales', '2026-03-20 01:49:45'),
('3', 'Pâtisseries', 'Viennoiseries et gâteaux', '2026-03-20 01:49:45'),
('4', 'Snacks salés', 'Sandwichs, quiches, tartes salées', '2026-03-20 01:49:45'),
('5', 'nouveau', 'pour produit particuliers', '2026-03-21 17:40:12');

-- -----------------------------------------------
-- Table : clients
-- -----------------------------------------------
DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id_client` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` text COLLATE utf8mb4_unicode_ci,
  `date_inscription` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_client`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `clients` (`id_client`, `nom`, `prenom`, `telephone`, `email`, `adresse`, `date_inscription`, `created_at`) VALUES
('1', 'Mbarga', 'Jean-Paul', '699123456', 'jean.mbarga@email.cm', 'Yaoundé, Bastos', '2026-03-20 01:49:45', '2026-03-20 01:49:45'),
('2', 'Essomba', 'Marie', '677654321', 'marie.essomba@email.cm', 'Yaoundé, Biyem-assi', '2026-03-20 01:49:45', '2026-03-20 01:49:45'),
('3', 'Nguema', 'Paul', '655789012', NULL, 'Yaoundé, Mvog-ada', '2026-03-20 01:49:45', '2026-03-20 01:49:45'),
('4', 'Mouncharou', 'Thiery', '659877980', 'mouncharout@gmail.com', 'Logpom Douala Cameroun', '2026-03-21 00:21:41', '2026-03-21 00:21:41');

-- -----------------------------------------------
-- Table : lignes_vente
-- -----------------------------------------------
DROP TABLE IF EXISTS `lignes_vente`;
CREATE TABLE `lignes_vente` (
  `id_ligne` int(11) NOT NULL AUTO_INCREMENT,
  `id_vente` int(11) NOT NULL,
  `id_produit` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `sous_total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_ligne`),
  KEY `id_vente` (`id_vente`),
  KEY `id_produit` (`id_produit`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lignes_vente` (`id_ligne`, `id_vente`, `id_produit`, `quantite`, `prix_unitaire`, `sous_total`) VALUES
('1', '1', '2', '1', '700.00', '700.00'),
('2', '2', '5', '1', '600.00', '600.00'),
('3', '2', '9', '1', '900.00', '900.00'),
('4', '3', '8', '1', '550.00', '550.00'),
('5', '4', '4', '1', '400.00', '400.00'),
('6', '5', '3', '23', '1000.00', '23000.00'),
('7', '5', '1', '1', '500.00', '500.00'),
('8', '5', '2', '1', '1000.00', '1000.00'),
('9', '6', '8', '3', '550.00', '1650.00'),
('10', '6', '1', '1', '500.00', '500.00'),
('11', '6', '3', '1', '1000.00', '1000.00'),
('12', '7', '1', '2', '500.00', '1000.00'),
('13', '7', '6', '2', '200.00', '400.00'),
('14', '8', '1', '1', '500.00', '500.00'),
('15', '8', '9', '1', '900.00', '900.00'),
('16', '9', '1', '2', '500.00', '1000.00'),
('17', '9', '7', '1', '450.00', '450.00'),
('18', '10', '1', '1', '500.00', '500.00'),
('19', '10', '4', '1', '400.00', '400.00'),
('20', '11', '1', '1', '500.00', '500.00'),
('21', '12', '1', '1', '500.00', '500.00'),
('22', '12', '6', '1', '200.00', '200.00');

-- -----------------------------------------------
-- Table : produits
-- -----------------------------------------------
DROP TABLE IF EXISTS `produits`;
CREATE TABLE `produits` (
  `id_produit` int(11) NOT NULL AUTO_INCREMENT,
  `nom_produit` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `quantite_stock` int(11) NOT NULL DEFAULT '0',
  `seuil_alerte` int(11) NOT NULL DEFAULT '5',
  `id_categorie` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_produit`),
  KEY `id_categorie` (`id_categorie`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `produits` (`id_produit`, `nom_produit`, `description`, `prix_unitaire`, `quantite_stock`, `seuil_alerte`, `id_categorie`, `created_at`) VALUES
('1', 'Café Espresso', 'Café court et fort', '500.00', '5', '10', '1', '2026-03-20 01:49:45'),
('2', 'Café Latte', 'Café au lait onctueux', '1000.00', '39', '10', '1', '2026-03-20 01:49:45'),
('3', 'Cappuccino', 'Espresso + mousse de lait', '1000.00', '11', '10', '1', '2026-03-20 01:49:45'),
('4', 'Thé Vert', 'Thé importé premium', '400.00', '28', '5', '1', '2026-03-20 01:49:45'),
('5', 'Jus d\'Orange', 'Jus pressé frais', '600.00', '24', '5', '2', '2026-03-20 01:49:45'),
('6', 'Eau Minérale', 'Eau minérale 50cl', '200.00', '57', '5', '2', '2026-03-20 01:49:45'),
('7', 'Croissant', 'Croissant au beurre', '450.00', '19', '5', '3', '2026-03-20 01:49:45'),
('8', 'Muffin Chocolat', 'Muffin artisanal', '550.00', '10', '5', '3', '2026-03-20 01:49:45'),
('9', 'Sandwich Poulet', 'Sandwich poulet grillé', '900.00', '8', '3', '4', '2026-03-20 01:49:45'),
('10', 'chocolat chaud', '', '1000.00', '15', '5', '1', '2026-03-21 17:37:06');

-- -----------------------------------------------
-- Table : utilisateurs
-- -----------------------------------------------
DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE `utilisateurs` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','caissier') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'caissier',
  `actif` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `login` (`login`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `utilisateurs` (`id_user`, `nom`, `prenom`, `login`, `mot_de_passe`, `role`, `actif`, `created_at`) VALUES
('1', 'Terrific', 'Admin', 'admin', '$2y$10$aCMkXKM7Pe8VzAzYms0jWuq5NXVA3KW7SEgs0ipbtJdHIcqNkhqHO', 'admin', '1', '2026-03-20 01:49:45'),
('2', 'Kamga', 'Rodrigue', 'rodrigue', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'caissier', '1', '2026-03-20 01:49:45'),
('3', 'Bello', 'Aissatou', 'aissatou', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'caissier', '1', '2026-03-20 01:49:45');

-- -----------------------------------------------
-- Table : ventes
-- -----------------------------------------------
DROP TABLE IF EXISTS `ventes`;
CREATE TABLE `ventes` (
  `id_vente` int(11) NOT NULL AUTO_INCREMENT,
  `date_vente` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `montant_total` decimal(10,2) DEFAULT '0.00',
  `statut` enum('validee','annulee') COLLATE utf8mb4_unicode_ci DEFAULT 'validee',
  `id_client` int(11) DEFAULT NULL,
  `id_user` int(11) NOT NULL,
  PRIMARY KEY (`id_vente`),
  KEY `id_client` (`id_client`),
  KEY `id_user` (`id_user`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `ventes` (`id_vente`, `date_vente`, `montant_total`, `statut`, `id_client`, `id_user`) VALUES
('1', '2026-03-20 01:55:27', '700.00', 'annulee', NULL, '1'),
('2', '2026-03-20 01:57:13', '1500.00', 'validee', NULL, '1'),
('3', '2026-03-20 01:57:40', '550.00', 'validee', '2', '1'),
('4', '2026-03-20 02:02:59', '400.00', 'validee', NULL, '2'),
('5', '2026-03-20 22:52:01', '24500.00', 'validee', NULL, '1'),
('6', '2026-03-20 23:09:36', '3150.00', 'validee', '3', '1'),
('7', '2026-03-21 00:22:30', '1400.00', 'validee', '4', '1'),
('8', '2026-03-21 12:58:24', '1400.00', 'validee', '1', '1'),
('9', '2026-03-21 17:42:34', '1450.00', 'validee', NULL, '1'),
('10', '2026-03-21 17:43:41', '900.00', 'validee', NULL, '1'),
('11', '2026-03-21 23:41:01', '500.00', 'validee', NULL, '2'),
('12', '2026-03-27 13:04:03', '700.00', 'validee', '4', '1');

SET FOREIGN_KEY_CHECKS = 1;
