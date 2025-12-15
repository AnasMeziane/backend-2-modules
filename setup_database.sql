-- Script pour créer la base de données et l'utilisateur admin pour Laravel
-- Exécutez ce script en tant que root MySQL

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS backend2mdl CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Créer l'utilisateur admin
CREATE USER IF NOT EXISTS 'admin_mdl'@'localhost' IDENTIFIED BY 'Admin@MDL2024!';

-- Accorder tous les privilèges sur la base de données
GRANT ALL PRIVILEGES ON backend2mdl.* TO 'admin_mdl'@'localhost';

-- Accorder les privilèges pour créer/modifier des bases de données (pour les migrations)
GRANT CREATE, ALTER, DROP, INDEX, REFERENCES ON backend2mdl.* TO 'admin_mdl'@'localhost';

-- Appliquer les changements
FLUSH PRIVILEGES;

-- Afficher les privilèges accordés
SHOW GRANTS FOR 'admin_mdl'@'localhost';
