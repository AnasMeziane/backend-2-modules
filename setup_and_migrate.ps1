# Script PowerShell pour configurer la base de données et exécuter les migrations
# Exécutez ce script depuis le répertoire du projet Laravel

Write-Host "=== Configuration de la Base de Données MySQL ===" -ForegroundColor Cyan
Write-Host ""

# Vérifier si MySQL est installé
Write-Host "Vérification de MySQL..." -ForegroundColor Yellow
$mysqlPath = Get-Command mysql -ErrorAction SilentlyContinue

if (-not $mysqlPath) {
    Write-Host "ERREUR: MySQL n'est pas installé ou n'est pas dans le PATH" -ForegroundColor Red
    Write-Host "Veuillez installer MySQL et réessayer." -ForegroundColor Red
    exit 1
}

Write-Host "MySQL trouvé: $($mysqlPath.Source)" -ForegroundColor Green
Write-Host ""

# Demander le mot de passe root MySQL
Write-Host "Étape 1: Création de la base de données et de l'utilisateur admin" -ForegroundColor Cyan
$rootPassword = Read-Host "Entrez le mot de passe root MySQL" -AsSecureString
$rootPasswordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($rootPassword))

# Exécuter le script SQL
Write-Host "Exécution du script SQL..." -ForegroundColor Yellow
$sqlScript = Get-Content "setup_database.sql" -Raw
$sqlScript | mysql -u root -p"$rootPasswordPlain" 2>&1

if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Base de données et utilisateur créés avec succès!" -ForegroundColor Green
} else {
    Write-Host "✗ Erreur lors de la création de la base de données" -ForegroundColor Red
    exit 1
}

Write-Host ""

# Mettre à jour le fichier .env
Write-Host "Étape 2: Configuration du fichier .env" -ForegroundColor Cyan

if (Test-Path ".env") {
    Write-Host "Mise à jour du fichier .env existant..." -ForegroundColor Yellow
    
    $envContent = Get-Content ".env"
    $envContent = $envContent -replace '^DB_CONNECTION=.*', 'DB_CONNECTION=mysql'
    $envContent = $envContent -replace '^#?\s*DB_HOST=.*', 'DB_HOST=127.0.0.1'
    $envContent = $envContent -replace '^#?\s*DB_PORT=.*', 'DB_PORT=3306'
    $envContent = $envContent -replace '^#?\s*DB_DATABASE=.*', 'DB_DATABASE=backend2mdl'
    $envContent = $envContent -replace '^#?\s*DB_USERNAME=.*', 'DB_USERNAME=admin_mdl'
    $envContent = $envContent -replace '^#?\s*DB_PASSWORD=.*', 'DB_PASSWORD=Admin@MDL2024!'
    
    $envContent | Set-Content ".env"
    Write-Host "✓ Fichier .env mis à jour!" -ForegroundColor Green
} else {
    Write-Host "Copie de .env.example vers .env..." -ForegroundColor Yellow
    Copy-Item ".env.example" ".env"
    
    $envContent = Get-Content ".env"
    $envContent = $envContent -replace '^DB_CONNECTION=.*', 'DB_CONNECTION=mysql'
    $envContent = $envContent -replace '^#?\s*DB_HOST=.*', 'DB_HOST=127.0.0.1'
    $envContent = $envContent -replace '^#?\s*DB_PORT=.*', 'DB_PORT=3306'
    $envContent = $envContent -replace '^#?\s*DB_DATABASE=.*', 'DB_DATABASE=backend2mdl'
    $envContent = $envContent -replace '^#?\s*DB_USERNAME=.*', 'DB_USERNAME=admin_mdl'
    $envContent = $envContent -replace '^#?\s*DB_PASSWORD=.*', 'DB_PASSWORD=Admin@MDL2024!'
    
    $envContent | Set-Content ".env"
    Write-Host "✓ Fichier .env créé et configuré!" -ForegroundColor Green
}

Write-Host ""

# Générer la clé d'application si nécessaire
Write-Host "Étape 3: Génération de la clé d'application" -ForegroundColor Cyan
php artisan key:generate
Write-Host ""

# Effacer le cache
Write-Host "Étape 4: Nettoyage du cache" -ForegroundColor Cyan
php artisan config:clear
php artisan cache:clear
Write-Host "✓ Cache nettoyé!" -ForegroundColor Green
Write-Host ""

# Exécuter les migrations
Write-Host "Étape 5: Exécution des migrations" -ForegroundColor Cyan
$response = Read-Host "Voulez-vous exécuter les migrations maintenant? (O/N)"

if ($response -eq "O" -or $response -eq "o") {
    Write-Host "Exécution des migrations..." -ForegroundColor Yellow
    php artisan migrate
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✓ Migrations exécutées avec succès!" -ForegroundColor Green
    } else {
        Write-Host "✗ Erreur lors de l'exécution des migrations" -ForegroundColor Red
        exit 1
    }
} else {
    Write-Host "Migrations ignorées. Vous pouvez les exécuter plus tard avec: php artisan migrate" -ForegroundColor Yellow
}

Write-Host ""

# Exécuter les seeders
Write-Host "Étape 6: Exécution des seeders" -ForegroundColor Cyan
$response = Read-Host "Voulez-vous exécuter les seeders maintenant? (O/N)"

if ($response -eq "O" -or $response -eq "o") {
    Write-Host "Exécution des seeders..." -ForegroundColor Yellow
    php artisan db:seed
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✓ Seeders exécutés avec succès!" -ForegroundColor Green
    } else {
        Write-Host "✗ Erreur lors de l'exécution des seeders" -ForegroundColor Red
        exit 1
    }
} else {
    Write-Host "Seeders ignorés. Vous pouvez les exécuter plus tard avec: php artisan db:seed" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "=== Configuration terminée! ===" -ForegroundColor Green
Write-Host ""
Write-Host "Informations de connexion:" -ForegroundColor Cyan
Write-Host "  Base de données: backend2mdl" -ForegroundColor White
Write-Host "  Utilisateur: admin_mdl" -ForegroundColor White
Write-Host "  Mot de passe: Admin@MDL2024!" -ForegroundColor White
Write-Host ""
Write-Host "Comptes de test créés par les seeders:" -ForegroundColor Cyan
Write-Host "  Professeur: prof@quiz.fr / password" -ForegroundColor White
Write-Host "  Étudiant: etudiant@quiz.fr / password" -ForegroundColor White
Write-Host ""
Write-Host "Pour vérifier l'état des migrations:" -ForegroundColor Yellow
Write-Host "  php artisan migrate:status" -ForegroundColor White
Write-Host ""
