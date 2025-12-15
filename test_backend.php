<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Forcer MySQL
\Illuminate\Support\Facades\DB::setDefaultConnection('mysql');

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

echo "\n=== TEST COMPLET DU BACKEND ===\n\n";

// Test 1: Vérifier les données dans la base de données
echo "1️⃣ VÉRIFICATION DES DONNÉES\n";
echo "   Utilisateurs: " . User::count() . "\n";
echo "   Modules: " . DB::table('modules')->count() . "\n";
echo "   Groupes: " . DB::table('groupes')->count() . "\n";
echo "   Quiz: " . DB::table('quizzes')->count() . "\n";
echo "   Questions: " . DB::table('questions')->count() . "\n";
echo "   Réponses: " . DB::table('reponses')->count() . "\n";
echo "   Tentatives: " . DB::table('tentatives')->count() . "\n";

// Test 2: Vérifier que le modèle User a la trait HasApiTokens
echo "\n2️⃣ VÉRIFICATION DU MODÈLE USER\n";
$user = User::first();
if ($user) {
    echo "   ✅ Utilisateur trouvé: " . $user->name . "\n";
    
    // Vérifier que la trait HasApiTokens est présente
    $traits = class_uses($user);
    if (isset($traits['Laravel\Sanctum\HasApiTokens'])) {
        echo "   ✅ Trait HasApiTokens présent\n";
    } else {
        echo "   ❌ Trait HasApiTokens MANQUANT\n";
    }
    
    // Tester la création d'un token
    try {
        $token = $user->createToken('test-token');
        echo "   ✅ Token créé avec succès: " . substr($token->plainTextToken, 0, 20) . "...\n";
        
        // Supprimer le token de test
        $token->accessToken->delete();
        echo "   ✅ Token supprimé\n";
    } catch (Exception $e) {
        echo "   ❌ Erreur lors de la création du token: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ❌ Aucun utilisateur trouvé\n";
}

// Test 3: Vérifier les contrôleurs
echo "\n3️⃣ VÉRIFICATION DES CONTRÔLEURS\n";
$controllers = [
    'App\Http\Controllers\Api\AuthController',
    'App\Http\Controllers\Api\QuizController',
    'App\Http\Controllers\Api\QuestionController',
    'App\Http\Controllers\Api\ReponseController',
    'App\Http\Controllers\Api\TentativeController',
    'App\Http\Controllers\Api\StatisticsController',
    'App\Http\Controllers\Api\ModuleController',
    'App\Http\Controllers\Api\GroupeController',
];

foreach ($controllers as $controller) {
    if (class_exists($controller)) {
        echo "   ✅ " . class_basename($controller) . "\n";
    } else {
        echo "   ❌ " . class_basename($controller) . " MANQUANT\n";
    }
}

// Test 4: Vérifier les modèles
echo "\n4️⃣ VÉRIFICATION DES MODÈLES\n";
$models = [
    'App\Models\User',
    'App\Models\Quiz',
    'App\Models\Question',
    'App\Models\Reponse',
    'App\Models\Tentative',
    'App\Models\Module',
    'App\Models\Groupe',
];

foreach ($models as $model) {
    if (class_exists($model)) {
        echo "   ✅ " . class_basename($model) . "\n";
    } else {
        echo "   ❌ " . class_basename($model) . " MANQUANT\n";
    }
}

// Test 5: Vérifier les relations
echo "\n5️⃣ VÉRIFICATION DES RELATIONS\n";
try {
    $user = User::with('tentatives', 'modules', 'quizzesCrees', 'groupe')->first();
    if ($user) {
        echo "   ✅ Relations chargées avec succès\n";
        echo "      - Tentatives: " . $user->tentatives()->count() . "\n";
        echo "      - Modules: " . $user->modules()->count() . "\n";
        echo "      - Quiz créés: " . $user->quizzesCrees()->count() . "\n";
        echo "      - Groupe: " . ($user->groupe ? $user->groupe->nom : 'Aucun') . "\n";
    }
} catch (Exception $e) {
    echo "   ❌ Erreur lors du chargement des relations: " . $e->getMessage() . "\n";
}

// Test 6: Vérifier les migrations
echo "\n6️⃣ VÉRIFICATION DES MIGRATIONS\n";
$migrations = DB::table('migrations')->pluck('migration')->toArray();
echo "   Migrations exécutées: " . count($migrations) . "\n";
if (in_array('2025_12_13_084700_create_personal_access_tokens_table', $migrations)) {
    echo "   ✅ Migration Sanctum présente\n";
} else {
    echo "   ❌ Migration Sanctum MANQUANTE\n";
}

// Test 7: Vérifier la table personal_access_tokens
echo "\n7️⃣ VÉRIFICATION DE LA TABLE TOKENS\n";
try {
    $count = DB::table('personal_access_tokens')->count();
    echo "   ✅ Table personal_access_tokens existe\n";
    echo "   Tokens actuels: " . $count . "\n";
} catch (Exception $e) {
    echo "   ❌ Table personal_access_tokens MANQUANTE: " . $e->getMessage() . "\n";
}

// Test 8: Vérifier les routes
echo "\n8️⃣ VÉRIFICATION DES ROUTES\n";
$routes = \Illuminate\Support\Facades\Route::getRoutes();
$apiRoutes = [];
foreach ($routes as $route) {
    if (strpos($route->uri, 'api/') === 0) {
        $apiRoutes[] = $route->uri;
    }
}
echo "   Routes API trouvées: " . count($apiRoutes) . "\n";
if (count($apiRoutes) > 0) {
    echo "   ✅ Routes API présentes\n";
    echo "   Exemples:\n";
    foreach (array_slice($apiRoutes, 0, 5) as $route) {
        echo "      - " . $route . "\n";
    }
} else {
    echo "   ❌ Aucune route API trouvée\n";
}

echo "\n=== FIN DES TESTS ===\n\n";
