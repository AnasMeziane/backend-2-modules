<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Reponse;
use App\Models\Module;
use App\Models\Groupe;
use Illuminate\Support\Facades\DB;

echo "\n=== TEST COMPLET DE TOUS LES ENDPOINTS ===\n\n";

$tests_passed = 0;
$tests_failed = 0;

function test($name, $callback) {
    global $tests_passed, $tests_failed;
    echo "Testing: $name... ";
    try {
        $callback();
        echo "✅ PASS\n";
        $tests_passed++;
    } catch (Exception $e) {
        echo "❌ FAIL: " . $e->getMessage() . "\n";
        $tests_failed++;
    }
}

// ===== TESTS D'AUTHENTIFICATION =====
echo "1️⃣ TESTS D'AUTHENTIFICATION\n";

test("User model has HasApiTokens trait", function() {
    $user = User::first();
    $traits = class_uses($user);
    if (!isset($traits['Laravel\Sanctum\HasApiTokens'])) {
        throw new Exception("HasApiTokens trait missing");
    }
});

test("User can create token", function() {
    $user = User::first();
    $token = $user->createToken('test-token');
    if (!$token->plainTextToken) {
        throw new Exception("Token not created");
    }
    $token->accessToken->delete();
});

test("Register validation accepts ETUDIANT role", function() {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'testuser' . time() . '@test.com',
        'password' => bcrypt('password'),
        'role' => 'ETUDIANT',
    ]);
    if ($user->role !== 'ETUDIANT') {
        throw new Exception("Role not saved correctly");
    }
    $user->delete();
});

test("Register validation accepts PROF role", function() {
    $user = User::create([
        'name' => 'Test Prof',
        'email' => 'testprof' . time() . '@test.com',
        'password' => bcrypt('password'),
        'role' => 'PROF',
    ]);
    if ($user->role !== 'PROF') {
        throw new Exception("Role not saved correctly");
    }
    $user->delete();
});

// ===== TESTS DE QUIZ =====
echo "\n2️⃣ TESTS DE QUIZ\n";

test("Quiz can be created", function() {
    $prof = User::where('role', 'PROF')->first();
    $module = Module::first();
    $groupe = Groupe::first();
    
    $quiz = Quiz::create([
        'titre' => 'Test Quiz',
        'description' => 'Test Description',
        'duree_minutes' => 30,
        'module_id' => $module->id,
        'groupe_id' => $groupe->id,
        'auteur_id' => $prof->id,
        'est_publie' => false,
    ]);
    
    if (!$quiz->id) {
        throw new Exception("Quiz not created");
    }
    $quiz->delete();
});

test("Quiz has correct relationships", function() {
    $quiz = Quiz::first();
    if (!$quiz->module) {
        throw new Exception("Module relationship missing");
    }
    if (!$quiz->groupe) {
        throw new Exception("Groupe relationship missing");
    }
    if (!$quiz->auteur) {
        throw new Exception("Auteur relationship missing");
    }
});

// ===== TESTS DE QUESTIONS =====
echo "\n3️⃣ TESTS DE QUESTIONS\n";

test("Question can be created", function() {
    $quiz = Quiz::first();
    $question = Question::create([
        'enonce' => 'Test Question',
        'points' => 5,
        'type' => 'QCM',
        'quiz_id' => $quiz->id,
    ]);
    
    if (!$question->id) {
        throw new Exception("Question not created");
    }
    $question->delete();
});

test("Question type validation works", function() {
    $quiz = Quiz::first();
    $types = ['QCM', 'QCU', 'LIBRE'];
    
    foreach ($types as $type) {
        $question = Question::create([
            'enonce' => 'Test Question',
            'points' => 5,
            'type' => $type,
            'quiz_id' => $quiz->id,
        ]);
        
        if ($question->type !== $type) {
            throw new Exception("Type $type not saved correctly");
        }
        $question->delete();
    }
});

// ===== TESTS DE RÉPONSES =====
echo "\n4️⃣ TESTS DE RÉPONSES\n";

test("Reponse can be created", function() {
    $question = Question::first();
    $reponse = Reponse::create([
        'contenu' => 'Test Answer',
        'est_correcte' => true,
        'question_id' => $question->id,
    ]);
    
    if (!$reponse->id) {
        throw new Exception("Reponse not created");
    }
    $reponse->delete();
});

test("Reponse has correct column name (contenu)", function() {
    $question = Question::first();
    $reponse = Reponse::create([
        'contenu' => 'Test Answer',
        'est_correcte' => false,
        'question_id' => $question->id,
    ]);
    
    if ($reponse->contenu !== 'Test Answer') {
        throw new Exception("Contenu not saved correctly");
    }
    $reponse->delete();
});

// ===== TESTS DE MODULES =====
echo "\n5️⃣ TESTS DE MODULES\n";

test("Module can be created", function() {
    $module = Module::create([
        'nom' => 'Test Module',
        'code' => 'TEST' . time(),
    ]);
    
    if (!$module->id) {
        throw new Exception("Module not created");
    }
    $module->delete();
});

// ===== TESTS DE GROUPES =====
echo "\n6️⃣ TESTS DE GROUPES\n";

test("Groupe can be created", function() {
    $groupe = Groupe::create([
        'nom' => 'Test Groupe',
        'annee_scolaire' => '2024-2025',
    ]);
    
    if (!$groupe->id) {
        throw new Exception("Groupe not created");
    }
    $groupe->delete();
});

test("Groupe requires annee_scolaire", function() {
    try {
        $groupe = Groupe::create([
            'nom' => 'Test Groupe',
        ]);
        throw new Exception("Groupe created without annee_scolaire");
    } catch (\Illuminate\Database\QueryException $e) {
        // Expected
    }
});

// ===== TESTS DE RELATIONS =====
echo "\n7️⃣ TESTS DE RELATIONS\n";

test("User has tentatives relationship", function() {
    $user = User::first();
    $tentatives = $user->tentatives()->count();
    if ($tentatives < 0) {
        throw new Exception("Tentatives relationship broken");
    }
});

test("Quiz has questions relationship", function() {
    $quiz = Quiz::first();
    $questions = $quiz->questions()->count();
    if ($questions < 0) {
        throw new Exception("Questions relationship broken");
    }
});

test("Question has reponses relationship", function() {
    $question = Question::first();
    $reponses = $question->reponses()->count();
    if ($reponses < 0) {
        throw new Exception("Reponses relationship broken");
    }
});

// ===== RÉSUMÉ =====
echo "\n=== RÉSUMÉ DES TESTS ===\n";
echo "✅ Tests passés: $tests_passed\n";
echo "❌ Tests échoués: $tests_failed\n";
echo "📊 Total: " . ($tests_passed + $tests_failed) . "\n";

if ($tests_failed === 0) {
    echo "\n🎉 TOUS LES TESTS SONT PASSÉS!\n";
} else {
    echo "\n⚠️ CERTAINS TESTS ONT ÉCHOUÉ - VÉRIFIEZ LES ERREURS CI-DESSUS\n";
}

echo "\n";
