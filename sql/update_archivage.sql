-- =============================================
-- MISE À JOUR : Terrific Coffee
-- Ajout du statut 'archivee' dans la table ventes
-- À exécuter si la BDD est déjà créée
-- =============================================

USE terrific_coffee;

-- Modifier l'ENUM pour ajouter 'archivee'
ALTER TABLE ventes
  MODIFY COLUMN statut ENUM('validee','annulee','archivee') DEFAULT 'validee';
