<?php

// Lire le fichier .env
$envFile = __DIR__ . '/.env';
$envContent = file_get_contents($envFile);

echo "=== VÉRIFICATION ET CORRECTION DU FICHIER .env ===\n\n";

// Vérifier la configuration actuelle
echo "Configuration actuelle:\n";
if (preg_match('/DB_CONNECTION=(\w+)/', $envContent, $matches)) {
    echo "DB_CONNECTION=" . $matches[1] . "\n";
} else {
    echo "DB_CONNECTION non trouvé\n";
}

if (preg_match('/DB_HOST=(.+)/', $envContent, $matches)) {
    echo "DB_HOST=" . trim($matches[1]) . "\n";
} else {
    echo "DB_HOST non trouvé\n";
}

if (preg_match('/DB_DATABASE=(.+)/', $envContent, $matches)) {
    echo "DB_DATABASE=" . trim($matches[1]) . "\n";
} else {
    echo "DB_DATABASE non trouvé\n";
}

// Corriger la configuration
echo "\n=== CORRECTION ===\n";

// Remplacer ou ajouter DB_CONNECTION
if (strpos($envContent, 'DB_CONNECTION=') !== false) {
    $envContent = preg_replace('/DB_CONNECTION=\w+/', 'DB_CONNECTION=mysql', $envContent);
    echo "✅ DB_CONNECTION changé en mysql\n";
} else {
    $envContent .= "\nDB_CONNECTION=mysql\n";
    echo "✅ DB_CONNECTION ajouté\n";
}

// Remplacer ou ajouter DB_HOST
if (strpos($envContent, 'DB_HOST=') !== false) {
    $envContent = preg_replace('/DB_HOST=.+/', 'DB_HOST=127.0.0.1', $envContent);
    echo "✅ DB_HOST configuré\n";
} else {
    $envContent .= "DB_HOST=127.0.0.1\n";
    echo "✅ DB_HOST ajouté\n";
}

// Remplacer ou ajouter DB_PORT
if (strpos($envContent, 'DB_PORT=') !== false) {
    $envContent = preg_replace('/DB_PORT=\d+/', 'DB_PORT=3306', $envContent);
    echo "✅ DB_PORT configuré\n";
} else {
    $envContent .= "DB_PORT=3306\n";
    echo "✅ DB_PORT ajouté\n";
}

// Remplacer ou ajouter DB_DATABASE
if (strpos($envContent, 'DB_DATABASE=') !== false) {
    $envContent = preg_replace('/DB_DATABASE=.+/', 'DB_DATABASE=quiz_manager', $envContent);
    echo "✅ DB_DATABASE configuré\n";
} else {
    $envContent .= "DB_DATABASE=quiz_manager\n";
    echo "✅ DB_DATABASE ajouté\n";
}

// Remplacer ou ajouter DB_USERNAME
if (strpos($envContent, 'DB_USERNAME=') !== false) {
    $envContent = preg_replace('/DB_USERNAME=.+/', 'DB_USERNAME=root', $envContent);
    echo "✅ DB_USERNAME configuré\n";
} else {
    $envContent .= "DB_USERNAME=root\n";
    echo "✅ DB_USERNAME ajouté\n";
}

// Remplacer ou ajouter DB_PASSWORD
if (strpos($envContent, 'DB_PASSWORD=') !== false) {
    $envContent = preg_replace('/DB_PASSWORD=.+/', 'DB_PASSWORD=', $envContent);
    echo "✅ DB_PASSWORD configuré\n";
} else {
    $envContent .= "DB_PASSWORD=\n";
    echo "✅ DB_PASSWORD ajouté\n";
}

// Écrire le fichier .env
file_put_contents($envFile, $envContent);

echo "\n=== CONFIGURATION FINALE ===\n";
echo "✅ Fichier .env mis à jour avec succès!\n";
echo "\nVeuillez redémarrer le serveur Laravel pour appliquer les changements.\n";
