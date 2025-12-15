<?php

// Lire le fichier .env
$envFile = __DIR__ . '/.env';
$envContent = file_get_contents($envFile);

echo "=== CHANGEMENT VERS SQLITE ===\n\n";

// Remplacer DB_CONNECTION par sqlite
$envContent = preg_replace('/DB_CONNECTION=\w+/', 'DB_CONNECTION=sqlite', $envContent);

// Écrire le fichier .env
file_put_contents($envFile, $envContent);

echo "✅ Configuration changée en SQLite\n";
echo "✅ Fichier .env mis à jour\n";
