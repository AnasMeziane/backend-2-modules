-- ============================================================
-- Script SQL pour MySQL Workbench
-- Création de la base de données et de l'utilisateur admin
-- ============================================================

-- ÉTAPE 1 : Créer la base de données
CREATE DATABASE IF NOT EXISTS backend2mdl 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- ÉTAPE 2 : Créer l'utilisateur admin
CREATE USER IF NOT EXISTS 'admin_mdl'@'localhost' 
IDENTIFIED BY 'Admin@MDL2024!';

-- ÉTAPE 3 : Accorder tous les privilèges
GRANT ALL PRIVILEGES ON backend2mdl.* TO 'admin_mdl'@'localhost';

-- ÉTAPE 4 : Appliquer les changements
FLUSH PRIVILEGES;

-- ÉTAPE 5 : Vérifier la création (optionnel)
SHOW GRANTS FOR 'admin_mdl'@'localhost';

-- ============================================================
-- Informations de connexion :
-- Base de données : backend2mdl
-- Utilisateur     : admin_mdl
-- Mot de passe    : Admin@MDL2024!
-- Host            : localhost
-- ============================================================
