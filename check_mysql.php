<?php

echo "=== VÉRIFICATION DE LA CONNEXION MYSQL ===\n\n";

// Essayer différentes configurations
$configs = [
    ['host' => '127.0.0.1', 'user' => 'root', 'password' => '', 'port' => 3306],
    ['host' => 'localhost', 'user' => 'root', 'password' => '', 'port' => 3306],
    ['host' => '127.0.0.1', 'user' => 'root', 'password' => 'root', 'port' => 3306],
    ['host' => 'localhost', 'user' => 'root', 'password' => 'root', 'port' => 3306],
];

foreach ($configs as $config) {
    echo "Essai: " . $config['host'] . " (user: " . $config['user'] . ", password: " . ($config['password'] ? '***' : 'vide') . ")\n";
    
    try {
        $pdo = new PDO(
            "mysql:host=" . $config['host'] . ";port=" . $config['port'],
            $config['user'],
            $config['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        echo "✅ Connexion réussie!\n";
        
        // Vérifier si la base de données existe
        $result = $pdo->query("SHOW DATABASES LIKE 'quiz_manager'");
        if ($result->rowCount() > 0) {
            echo "✅ Base de données 'quiz_manager' existe\n";
        } else {
            echo "❌ Base de données 'quiz_manager' n'existe pas\n";
        }
        
        echo "\n";
        break;
    } catch (PDOException $e) {
        echo "❌ Erreur: " . $e->getMessage() . "\n\n";
    }
}
