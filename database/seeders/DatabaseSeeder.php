<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Module;
use App\Models\Groupe;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Reponse;
use App\Models\Tentative;
use App\Models\ReponseEtudiant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer des groupes
        $groupeA = Groupe::create(['nom' => 'Groupe A', 'annee_scolaire' => '2024-2025']);
        $groupeB = Groupe::create(['nom' => 'Groupe B', 'annee_scolaire' => '2024-2025']);

        // Créer un administrateur (utiliser PROF comme admin temporaire)
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@quiz.fr',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'PROF',
            'groupe_id' => null,
        ]);

        // Créer des professeurs
        $prof1 = User::create([
            'name' => 'Prof Mathématiques',
            'email' => 'prof.math@quiz.fr',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'PROF',
            'groupe_id' => null,
        ]);

        $prof2 = User::create([
            'name' => 'Prof Informatique',
            'email' => 'prof.info@quiz.fr',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'PROF',
            'groupe_id' => null,
        ]);

        // Créer des étudiants
        $etudiant1 = User::create([
            'name' => 'Etudiant 1',
            'email' => 'etudiant1@quiz.fr',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'ETUDIANT',
            'matricule' => 'ETU001',
            'groupe_id' => $groupeA->id,
        ]);

        $etudiant2 = User::create([
            'name' => 'Etudiant 2',
            'email' => 'etudiant2@quiz.fr',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'ETUDIANT',
            'matricule' => 'ETU002',
            'groupe_id' => $groupeA->id,
        ]);

        $etudiant3 = User::create([
            'name' => 'Etudiant 3',
            'email' => 'etudiant3@quiz.fr',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'ETUDIANT',
            'matricule' => 'ETU003',
            'groupe_id' => $groupeB->id,
        ]);

        // Créer des modules
        $mathModule = Module::create([
            'nom' => 'Mathématiques',
            'code' => 'MATH101',
        ]);

        $infoModule = Module::create([
            'nom' => 'Informatique',
            'code' => 'INFO101',
        ]);

        // Associer les profs aux modules
        $prof1->modules()->attach($mathModule->id);
        $prof2->modules()->attach($infoModule->id);

        // Créer un quiz de mathématiques
        $quizMath = Quiz::create([
            'titre' => 'Quiz Algèbre Linéaire',
            'description' => 'Quiz sur les bases de l\'algèbre linéaire',
            'duree_minutes' => 45,
            'date_creation' => now(),
            'est_publie' => true,
            'module_id' => $mathModule->id,
            'groupe_id' => $groupeA->id,
            'auteur_id' => $prof1->id,
        ]);

        // Créer des questions pour le quiz de math
        $q1 = Question::create([
            'enonce' => 'Qu\'est-ce qu\'une matrice ?',
            'points' => 2,
            'type' => 'QCM',
            'quiz_id' => $quizMath->id,
        ]);

        Reponse::create(['contenu' => 'Un tableau de nombres', 'est_correcte' => true, 'question_id' => $q1->id]);
        Reponse::create(['contenu' => 'Une fonction mathématique', 'est_correcte' => false, 'question_id' => $q1->id]);
        Reponse::create(['contenu' => 'Un vecteur', 'est_correcte' => false, 'question_id' => $q1->id]);

        $q2 = Question::create([
            'enonce' => 'Quel est le déterminant d\'une matrice identité 2x2 ?',
            'points' => 3,
            'type' => 'QCU',
            'quiz_id' => $quizMath->id,
        ]);

        Reponse::create(['contenu' => '0', 'est_correcte' => false, 'question_id' => $q2->id]);
        Reponse::create(['contenu' => '1', 'est_correcte' => true, 'question_id' => $q2->id]);
        Reponse::create(['contenu' => '2', 'est_correcte' => false, 'question_id' => $q2->id]);

        // Créer un quiz d'informatique
        $quizInfo = Quiz::create([
            'titre' => 'Quiz Programmation Web',
            'description' => 'Quiz sur les bases du développement web',
            'duree_minutes' => 30,
            'date_creation' => now(),
            'est_publie' => true,
            'module_id' => $infoModule->id,
            'groupe_id' => $groupeA->id,
            'auteur_id' => $prof2->id,
        ]);

        // Créer des questions pour le quiz d'info
        $q3 = Question::create([
            'enonce' => 'HTML est un langage de ?',
            'points' => 2,
            'type' => 'QCM',
            'quiz_id' => $quizInfo->id,
        ]);

        Reponse::create(['contenu' => 'Programmation', 'est_correcte' => false, 'question_id' => $q3->id]);
        Reponse::create(['contenu' => 'Balisage', 'est_correcte' => true, 'question_id' => $q3->id]);
        Reponse::create(['contenu' => 'Stylisation', 'est_correcte' => false, 'question_id' => $q3->id]);

        $q4 = Question::create([
            'enonce' => 'Quelle balise crée un lien hypertexte ?',
            'points' => 2,
            'type' => 'QCU',
            'quiz_id' => $quizInfo->id,
        ]);

        Reponse::create(['contenu' => '<a>', 'est_correcte' => true, 'question_id' => $q4->id]);
        Reponse::create(['contenu' => '<link>', 'est_correcte' => false, 'question_id' => $q4->id]);
        Reponse::create(['contenu' => '<href>', 'est_correcte' => false, 'question_id' => $q4->id]);

        // Créer des tentatives pour les étudiants
        $tentative1 = Tentative::create([
            'user_id' => $etudiant1->id,
            'quiz_id' => $quizMath->id,
            'date_debut' => now()->subDays(2),
            'date_fin' => now()->subDays(2)->addMinutes(25),
            'score_final' => 4,
            'est_termine' => true,
        ]);

        ReponseEtudiant::create([
            'tentative_id' => $tentative1->id,
            'question_id' => $q1->id,
            'reponse_id' => Reponse::where('question_id', $q1->id)->where('est_correcte', true)->first()->id,
        ]);

        ReponseEtudiant::create([
            'tentative_id' => $tentative1->id,
            'question_id' => $q2->id,
            'reponse_id' => Reponse::where('question_id', $q2->id)->where('est_correcte', true)->first()->id,
        ]);

        $tentative2 = Tentative::create([
            'user_id' => $etudiant2->id,
            'quiz_id' => $quizInfo->id,
            'date_debut' => now()->subDays(1),
            'date_fin' => now()->subDays(1)->addMinutes(20),
            'score_final' => 3,
            'est_termine' => true,
        ]);

        ReponseEtudiant::create([
            'tentative_id' => $tentative2->id,
            'question_id' => $q3->id,
            'reponse_id' => Reponse::where('question_id', $q3->id)->where('est_correcte', true)->first()->id,
        ]);

        ReponseEtudiant::create([
            'tentative_id' => $tentative2->id,
            'question_id' => $q4->id,
            'reponse_id' => Reponse::where('question_id', $q4->id)->where('est_correcte', false)->first()->id,
        ]);
    }
}
