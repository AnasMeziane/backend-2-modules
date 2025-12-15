<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Vérification des Données dans MySQL ===\n\n";

echo "1. Nombre d'utilisateurs: " . DB::table('users')->count() . "\n";
echo "2. Nombre de modules: " . DB::table('modules')->count() . "\n";
echo "3. Nombre de groupes: " . DB::table('groupes')->count() . "\n";
echo "4. Nombre de quiz: " . DB::table('quizzes')->count() . "\n";
echo "5. Nombre de questions: " . DB::table('questions')->count() . "\n";
echo "6. Nombre de réponses: " . DB::table('reponses')->count() . "\n";
echo "7. Nombre de tentatives: " . DB::table('tentatives')->count() . "\n\n";

echo "=== Utilisateurs ===\n";
$users = DB::table('users')->select('id', 'name', 'email', 'role')->get();
foreach ($users as $user) {
    echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}\n";
}

echo "\n=== Modules ===\n";
$modules = DB::table('modules')->get();
foreach ($modules as $module) {
    echo "ID: {$module->id}, Nom: {$module->nom}, Code: {$module->code}\n";
}

echo "\n=== Groupes ===\n";
$groupes = DB::table('groupes')->get();
foreach ($groupes as $groupe) {
    echo "ID: {$groupe->id}, Nom: {$groupe->nom}, Année: {$groupe->annee_scolaire}\n";
}

echo "\n=== Quiz ===\n";
$quizzes = DB::table('quizzes')->get();
foreach ($quizzes as $quiz) {
    echo "ID: {$quiz->id}, Titre: {$quiz->titre}, Module: {$quiz->module_id}, Groupe: {$quiz->groupe_id}\n";
}

echo "\n✅ Données vérifiées avec succès!\n";
