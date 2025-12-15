# Configuration MySQL Workbench - Guide Pas à Pas

## Étape 1 : Créer la Base de Données

1. Ouvrez **MySQL Workbench**
2. Connectez-vous à votre serveur MySQL local (généralement `localhost`)
3. Cliquez sur l'icône **SQL** (ou ouvrez un nouvel onglet de requête)
4. Copiez et exécutez ce script :

```sql
-- Créer la base de données
CREATE DATABASE IF NOT EXISTS backend2mdl 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

5. Cliquez sur l'icône **⚡ Execute** (ou appuyez sur `Ctrl+Shift+Enter`)

## Étape 2 : Créer l'Utilisateur Admin

Dans le même onglet de requête, exécutez :

```sql
-- Créer l'utilisateur admin
CREATE USER IF NOT EXISTS 'admin_mdl'@'localhost' 
IDENTIFIED BY 'Admin@MDL2024!';

-- Accorder tous les privilèges sur la base de données
GRANT ALL PRIVILEGES ON backend2mdl.* TO 'admin_mdl'@'localhost';

-- Appliquer les changements
FLUSH PRIVILEGES;
```

## Étape 3 : Vérifier l'Utilisateur (Optionnel)

Pour vérifier que l'utilisateur a été créé correctement :

```sql
-- Voir les privilèges de l'utilisateur
SHOW GRANTS FOR 'admin_mdl'@'localhost';

-- Lister tous les utilisateurs
SELECT User, Host FROM mysql.user WHERE User = 'admin_mdl';
```

## Étape 4 : Tester la Connexion dans Workbench

1. Dans MySQL Workbench, cliquez sur le **+** à côté de "MySQL Connections"
2. Configurez la nouvelle connexion :
   - **Connection Name** : `Backend2MDL - Admin`
   - **Hostname** : `127.0.0.1`
   - **Port** : `3306`
   - **Username** : `admin_mdl`
   - **Password** : Cliquez sur "Store in Vault..." et entrez `Admin@MDL2024!`
   - **Default Schema** : `backend2mdl`

3. Cliquez sur **Test Connection** pour vérifier
4. Si tout est OK, cliquez sur **OK** pour sauvegarder

## Étape 5 : Configurer Laravel (.env)

Modifiez votre fichier `.env` avec ces paramètres :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=backend2mdl
DB_USERNAME=admin_mdl
DB_PASSWORD=Admin@MDL2024!
```

## Étape 6 : Exécuter les Migrations Laravel

Ouvrez PowerShell dans le dossier de votre projet et exécutez :

```powershell
# Nettoyer le cache
php artisan config:clear
php artisan cache:clear

# Exécuter les migrations
php artisan migrate

# Exécuter les seeders pour créer les données de test
php artisan db:seed
```

## Étape 7 : Vérifier dans MySQL Workbench

1. Connectez-vous avec la connexion `Backend2MDL - Admin`
2. Dans le panneau de gauche, développez le schéma `backend2mdl`
3. Développez **Tables** - vous devriez voir :
   - `cache`
   - `cache_locks`
   - `failed_jobs`
   - `groupes`
   - `jobs`
   - `migrations`
   - `modules`
   - `module_user`
   - `questions`
   - `quizzes`
   - `reponses`
   - `reponse_etudiants`
   - `sessions`
   - `tentatives`
   - `users`

4. Pour voir les données, faites un clic droit sur une table → **Select Rows - Limit 1000**

## Informations de Connexion

### Base de Données
- **Nom** : `backend2mdl`
- **Charset** : `utf8mb4`
- **Collation** : `utf8mb4_unicode_ci`

### Utilisateur Admin
- **Username** : `admin_mdl`
- **Password** : `Admin@MDL2024!`
- **Host** : `localhost`
- **Privilèges** : ALL sur `backend2mdl.*`

### Comptes de Test (créés par les seeders)
- **Professeur** : `prof@quiz.fr` / `password`
- **Étudiant** : `etudiant@quiz.fr` / `password`

## Commandes Utiles

### Vérifier l'état des migrations
```powershell
php artisan migrate:status
```

### Réinitialiser la base de données (⚠️ Supprime toutes les données)
```powershell
php artisan migrate:fresh --seed
```

### Voir les tables
```powershell
php artisan db:show
```

### Tester la connexion
```powershell
php artisan tinker
# Puis dans tinker :
DB::connection()->getPdo();
```

## Dépannage

### Erreur "Access denied"
- Vérifiez que l'utilisateur a bien été créé
- Vérifiez le mot de passe dans le `.env`
- Exécutez `FLUSH PRIVILEGES;` dans MySQL Workbench

### Erreur "Unknown database"
- Vérifiez que la base de données `backend2mdl` existe
- Utilisez `SHOW DATABASES;` pour lister toutes les bases

### Les tables ne s'affichent pas
- Rafraîchissez le schéma dans Workbench (clic droit → Refresh All)
- Vérifiez que les migrations ont bien été exécutées avec `php artisan migrate:status`

## Sécurité

⚠️ **Important** : 
- Ce mot de passe est pour le développement local uniquement
- En production, utilisez un mot de passe fort et unique
- Ne commitez JAMAIS le fichier `.env` dans Git

Pour changer le mot de passe en production :
```sql
ALTER USER 'admin_mdl'@'localhost' IDENTIFIED BY 'VotreMotDePasseSecurise123!';
FLUSH PRIVILEGES;
```
