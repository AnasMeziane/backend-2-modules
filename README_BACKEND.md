# Quiz Manager - Backend API

Une API REST complète pour la gestion des quiz et QCM destinée aux étudiants, développée avec Laravel et documentée avec Swagger/OpenAPI.

## 🎯 Objectif du Projet

Concevoir une plateforme permettant aux professeurs de créer des quiz ou QCM en ligne, et aux étudiants de les passer pour s'évaluer. Le système gère la correction automatique et affiche les résultats.

## 🏗️ Architecture

### Structure du Backend

```
app/
├── Http/
│   └── Controllers/
│       └── Api/
│           ├── AuthController.php          # Authentification
│           ├── QuizController.php          # Gestion des quiz
│           ├── QuestionController.php      # Gestion des questions
│           ├── ReponseController.php       # Gestion des réponses
│           ├── TentativeController.php     # Gestion des tentatives
│           ├── StatisticsController.php    # Statistiques et résultats
│           ├── ModuleController.php        # Gestion des modules
│           ├── GroupeController.php        # Gestion des groupes
│           └── SwaggerController.php       # Configuration Swagger
├── Models/
│   ├── User.php
│   ├── Quiz.php
│   ├── Question.php
│   ├── Reponse.php
│   ├── Tentative.php
│   ├── ReponseEtudiant.php
│   ├── Module.php
│   └── Groupe.php
└── ...

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2025_12_05_190248_create_modules_table.php
│   ├── 2025_12_05_190253_create_groupes_table.php
│   ├── 2025_12_05_190305_create_quizzes_table.php
│   ├── 2025_12_05_190321_create_questions_table.php
│   ├── 2025_12_05_190332_create_reponses_table.php
│   ├── 2025_12_05_190347_create_tentatives_table.php
│   ├── 2025_12_05_190442_create_reponse_etudiants_table.php
│   └── 2025_12_05_190453_create_module_user_table.php
└── seeders/
    └── DatabaseSeeder.php

routes/
└── api.php                                  # Routes API avec authentification

config/
└── l5-swagger.php                          # Configuration Swagger
```

### Modèles de Données

#### User
- Rôles: PROF, ETUDIANT
- Relations: modules (Many-to-Many), tentatives, quizzesCrees

#### Module
- Contient plusieurs quiz
- Relation Many-to-Many avec User (professeurs)

#### Groupe
- Contient plusieurs étudiants
- Destinataire des quiz

#### Quiz
- Créé par un professeur
- Destiné à un groupe
- Contient plusieurs questions
- Relation: module, groupe, auteur, questions, tentatives

#### Question
- Appartient à un quiz
- Types: QCM, QCU, LIBRE
- Contient plusieurs réponses

#### Reponse
- Appartient à une question
- Marquée comme correcte ou incorrecte

#### Tentative
- Représente un passage de quiz par un étudiant
- Contient les réponses de l'étudiant
- Calcule automatiquement le score

#### ReponseEtudiant
- Enregistre la réponse choisie par l'étudiant pour chaque question

## 🔐 Authentification

L'API utilise **Laravel Sanctum** pour l'authentification par token Bearer.

### Flux d'authentification

1. L'utilisateur s'inscrit ou se connecte
2. Un token est généré et retourné
3. Le token est envoyé dans l'en-tête `Authorization: Bearer {token}` pour chaque requête
4. Le token peut être révoqué lors de la déconnexion

## 📚 Fonctionnalités Principales

### Côté Professeur
- ✅ Se connecter à son espace personnel
- ✅ Créer un quiz/QCM avec titre, durée, module et groupe cible
- ✅ Ajouter plusieurs questions avec énoncé, choix de réponses (3 ou 4 choix) et indication de la bonne réponse
- ✅ Modifier ou supprimer un quiz
- ✅ Consulter les résultats et statistiques des étudiants
- ✅ Voir le tableau de bord avec les statistiques globales

### Côté Étudiant
- ✅ Se connecter à son compte
- ✅ Voir la liste des quiz disponibles selon son module/groupe
- ✅ Passer un quiz dans le temps imparti
- ✅ Voir son score final et les bonnes réponses
- ✅ Consulter l'historique de ses tentatives
- ✅ Voir son tableau de bord avec statistiques personnelles

### Côté Administrateur
- ✅ Gérer les professeurs et les étudiants
- ✅ Gérer les modules
- ✅ Gérer les groupes
- ✅ Superviser les quiz créés et les résultats globaux

## 🚀 Installation et Démarrage

### Prérequis
- PHP 8.2+
- Composer
- MySQL ou SQLite
- Node.js (optionnel, pour le frontend)

### Étapes d'installation

```bash
# 1. Cloner le repository
git clone <repository-url>
cd backend2MDL/backend2mdl

# 2. Installer les dépendances PHP
composer install

# 3. Copier le fichier .env
cp .env.example .env

# 4. Générer la clé d'application
php artisan key:generate

# 5. Configurer la base de données dans .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=quiz_manager
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Exécuter les migrations
php artisan migrate

# 7. Exécuter les seeders (données de test)
php artisan db:seed

# 8. Générer la documentation Swagger
php artisan l5-swagger:generate

# 9. Démarrer le serveur
php artisan serve
```

L'API sera disponible à `http://localhost:8000`

## 📖 Documentation API

### Accès à Swagger UI

La documentation interactive Swagger est disponible à:
```
http://localhost:8000/api/documentation
```

Vous pouvez y tester tous les endpoints directement.

### Endpoints Principaux

#### Authentification
- `POST /api/auth/register` - Inscription
- `POST /api/auth/login` - Connexion
- `POST /api/auth/logout` - Déconnexion
- `GET /api/auth/me` - Obtenir l'utilisateur actuel

#### Quiz
- `GET /api/quizzes` - Lister tous les quiz
- `POST /api/quizzes` - Créer un quiz
- `GET /api/quizzes/{id}` - Obtenir les détails d'un quiz
- `PUT /api/quizzes/{id}` - Modifier un quiz
- `DELETE /api/quizzes/{id}` - Supprimer un quiz
- `GET /api/quizzes/available/student` - Quiz disponibles pour l'étudiant

#### Questions
- `GET /api/quizzes/{quizId}/questions` - Lister les questions
- `POST /api/quizzes/{quizId}/questions` - Créer une question
- `PUT /api/questions/{id}` - Modifier une question
- `DELETE /api/questions/{id}` - Supprimer une question

#### Réponses
- `GET /api/questions/{questionId}/reponses` - Lister les réponses
- `POST /api/questions/{questionId}/reponses` - Créer une réponse
- `PUT /api/reponses/{id}` - Modifier une réponse
- `DELETE /api/reponses/{id}` - Supprimer une réponse

#### Tentatives
- `POST /api/quizzes/{quizId}/start` - Démarrer une tentative
- `POST /api/tentatives/{tentativeId}/submit` - Soumettre une tentative
- `GET /api/tentatives/student/my-attempts` - Mes tentatives
- `GET /api/quizzes/{quizId}/attempts` - Tentatives d'un quiz

#### Statistiques
- `GET /api/quizzes/{quizId}/statistics` - Statistiques d'un quiz
- `GET /api/students/{studentId}/statistics` - Statistiques d'un étudiant
- `GET /api/modules/{moduleId}/statistics` - Statistiques d'un module
- `GET /api/dashboard/professor` - Tableau de bord professeur
- `GET /api/dashboard/student` - Tableau de bord étudiant

#### Modules & Groupes
- `GET /api/modules` - Lister les modules
- `POST /api/modules` - Créer un module
- `GET /api/groupes` - Lister les groupes
- `POST /api/groupes` - Créer un groupe

Voir `API_DOCUMENTATION.md` pour la documentation complète.

## 👥 Données de Test

Le seeder crée automatiquement les données de test suivantes:

### Utilisateurs
| Email | Mot de passe | Rôle |
|-------|-------------|------|
| admin@quiz.fr | password | PROF |
| prof.math@quiz.fr | password | PROF |
| prof.info@quiz.fr | password | PROF |
| etudiant1@quiz.fr | password | ETUDIANT |
| etudiant2@quiz.fr | password | ETUDIANT |
| etudiant3@quiz.fr | password | ETUDIANT |

### Modules
- Mathématiques (MATH101)
- Informatique (INFO101)

### Groupes
- Groupe A
- Groupe B

### Quiz
- Quiz Algèbre Linéaire (Groupe A, Module Mathématiques)
- Quiz Programmation Web (Groupe A, Module Informatique)

## 🔒 Sécurité

- ✅ Authentification par token Bearer (Sanctum)
- ✅ Validation des entrées sur tous les endpoints
- ✅ Contrôle d'accès basé sur les rôles (RBAC)
- ✅ Protection CSRF
- ✅ Hachage des mots de passe
- ✅ Gestion des erreurs sécurisée

## 📊 Fonctionnalités de Statistiques

### Pour les Professeurs
- Nombre total de tentatives par quiz
- Score moyen, maximum et minimum
- Pourcentage moyen de réussite
- Détails de chaque tentative (étudiant, score, durée)

### Pour les Étudiants
- Historique de toutes les tentatives
- Score et pourcentage pour chaque quiz
- Durée de chaque tentative
- Tableau de bord avec statistiques globales

### Pour les Administrateurs
- Statistiques par module
- Statistiques globales du système

## 🛠️ Technologies Utilisées

- **Framework**: Laravel 12
- **Authentification**: Laravel Sanctum
- **Base de données**: MySQL / SQLite
- **Documentation API**: Swagger/OpenAPI (L5-Swagger)
- **Validation**: Laravel Validation
- **ORM**: Eloquent

## 📝 Conventions de Code

- PSR-12 pour le style de code PHP
- Nommage en camelCase pour les variables et fonctions
- Nommage en PascalCase pour les classes
- Nommage en snake_case pour les colonnes de base de données
- Commentaires en français pour la clarté

## 🐛 Débogage

Pour activer le mode debug:
```bash
# Dans .env
APP_DEBUG=true
```

Pour voir les logs:
```bash
php artisan tail
```

## 📦 Dépendances Principales

```json
{
  "php": "^8.2",
  "laravel/framework": "^12.0",
  "laravel/sanctum": "^4.0",
  "darkaonline/l5-swagger": "^9.0"
}
```

## 🤝 Contribution

Les contributions sont bienvenues! Veuillez:
1. Fork le repository
2. Créer une branche pour votre feature
3. Commiter vos changements
4. Pousser vers la branche
5. Ouvrir une Pull Request

## 📄 Licence

MIT License - voir le fichier LICENSE pour plus de détails.

## 📞 Support

Pour toute question ou problème, veuillez ouvrir une issue sur le repository.

## 🎓 Prochaines Étapes

- [ ] Développer le frontend React
- [ ] Ajouter les tests unitaires
- [ ] Ajouter les tests d'intégration
- [ ] Déployer sur un serveur de production
- [ ] Ajouter les notifications en temps réel (WebSocket)
- [ ] Ajouter l'export des résultats en PDF
- [ ] Ajouter la gestion des images dans les questions
- [ ] Ajouter les questions à réponse libre avec correction manuelle
