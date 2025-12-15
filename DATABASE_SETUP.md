# Configuration de la Base de Données MySQL

## Étape 1 : Créer l'utilisateur admin MySQL

### Option A : Utiliser le script SQL fourni
```bash
# Connectez-vous à MySQL en tant que root
mysql -u root -p

# Exécutez le script
source setup_database.sql
```

### Option B : Commandes manuelles
```bash
# Connectez-vous à MySQL en tant que root
mysql -u root -p

# Puis exécutez ces commandes :
CREATE DATABASE IF NOT EXISTS backend2mdl CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'admin_mdl'@'localhost' IDENTIFIED BY 'Admin@MDL2024!';
GRANT ALL PRIVILEGES ON backend2mdl.* TO 'admin_mdl'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## Étape 2 : Configurer le fichier .env

Modifiez votre fichier `.env` avec ces paramètres :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=backend2mdl
DB_USERNAME=admin_mdl
DB_PASSWORD=Admin@MDL2024!
```

## Étape 3 : Exécuter les migrations

```bash
# Effacer le cache de configuration
php artisan config:clear

# Exécuter les migrations
php artisan migrate

# Si vous voulez réinitialiser complètement la base de données
php artisan migrate:fresh
```

## Étape 4 : Exécuter les seeders

```bash
# Exécuter tous les seeders
php artisan db:seed

# Ou exécuter un seeder spécifique
php artisan db:seed --class=NomDuSeeder
```

## Vérification

Pour vérifier que tout fonctionne :

```bash
# Vérifier la connexion à la base de données
php artisan tinker
>>> DB::connection()->getPdo();

# Lister les tables
php artisan db:show

# Voir le statut des migrations
php artisan migrate:status
```

## Informations de connexion

- **Base de données** : backend2mdl
- **Utilisateur** : admin_mdl
- **Mot de passe** : Admin@MDL2024!
- **Host** : 127.0.0.1
- **Port** : 3306

## Sécurité

⚠️ **Important** : Changez le mot de passe par défaut en production !

Pour changer le mot de passe :
```sql
ALTER USER 'admin_mdl'@'localhost' IDENTIFIED BY 'VotreNouveauMotDePasse';
FLUSH PRIVILEGES;
```
