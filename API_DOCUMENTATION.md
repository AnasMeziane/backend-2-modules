# Quiz Manager API - Documentation Complète

## Vue d'ensemble

L'API Quiz Manager est une API REST complète pour la gestion des quiz et QCM destinée aux étudiants. Elle permet aux professeurs de créer et gérer des quiz, et aux étudiants de les passer et voir leurs résultats.

## Accès à la Documentation Swagger

La documentation interactive Swagger est disponible à l'adresse:
```
http://localhost:8000/api/documentation
```

## Authentification

L'API utilise **Laravel Sanctum** pour l'authentification par token Bearer.

### Endpoints d'authentification

#### 1. Inscription (Register)
```
POST /api/auth/register
```

**Paramètres:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "etudiant",
  "matricule": "MAT001",
  "groupe_id": 1
}
```

**Réponse:**
```json
{
  "message": "User registered successfully",
  "user": { ... },
  "token": "1|abc123..."
}
```

#### 2. Connexion (Login)
```
POST /api/auth/login
```

**Paramètres:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Réponse:**
```json
{
  "message": "Login successful",
  "user": { ... },
  "token": "1|abc123..."
}
```

#### 3. Déconnexion (Logout)
```
POST /api/auth/logout
Authorization: Bearer {token}
```

#### 4. Obtenir l'utilisateur actuel
```
GET /api/auth/me
Authorization: Bearer {token}
```

## Rôles et Permissions

L'API supporte 3 rôles:
- **PROF**: Professeur - Peut créer et gérer les quiz
- **ETUDIANT**: Étudiant - Peut passer les quiz et voir ses résultats
- **admin**: Administrateur - Accès complet (utiliser PROF pour le moment)

## Endpoints Principaux

### Modules

#### Lister tous les modules
```
GET /api/modules
Authorization: Bearer {token}
```

#### Créer un module (Admin uniquement)
```
POST /api/modules
Authorization: Bearer {token}
Content-Type: application/json

{
  "nom": "Mathématiques",
  "code": "MATH101"
}
```

#### Obtenir les détails d'un module
```
GET /api/modules/{id}
Authorization: Bearer {token}
```

#### Modifier un module (Admin uniquement)
```
PUT /api/modules/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "nom": "Mathématiques Avancées",
  "code": "MATH201"
}
```

#### Supprimer un module (Admin uniquement)
```
DELETE /api/modules/{id}
Authorization: Bearer {token}
```

### Groupes

#### Lister tous les groupes
```
GET /api/groupes
Authorization: Bearer {token}
```

#### Créer un groupe (Admin uniquement)
```
POST /api/groupes
Authorization: Bearer {token}
Content-Type: application/json

{
  "nom": "Groupe A"
}
```

#### Obtenir les détails d'un groupe
```
GET /api/groupes/{id}
Authorization: Bearer {token}
```

#### Modifier un groupe (Admin uniquement)
```
PUT /api/groupes/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "nom": "Groupe B"
}
```

#### Supprimer un groupe (Admin uniquement)
```
DELETE /api/groupes/{id}
Authorization: Bearer {token}
```

### Quiz

#### Lister tous les quiz
```
GET /api/quizzes
Authorization: Bearer {token}
```

#### Créer un quiz (Professeur uniquement)
```
POST /api/quizzes
Authorization: Bearer {token}
Content-Type: application/json

{
  "titre": "Quiz Algèbre",
  "description": "Quiz sur les bases de l'algèbre",
  "duree_minutes": 45,
  "module_id": 1,
  "groupe_id": 1,
  "est_publie": false
}
```

#### Obtenir les détails d'un quiz
```
GET /api/quizzes/{id}
Authorization: Bearer {token}
```

#### Modifier un quiz (Professeur propriétaire uniquement)
```
PUT /api/quizzes/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "titre": "Quiz Algèbre Linéaire",
  "est_publie": true
}
```

#### Supprimer un quiz (Professeur propriétaire uniquement)
```
DELETE /api/quizzes/{id}
Authorization: Bearer {token}
```

#### Obtenir les quiz disponibles pour un étudiant
```
GET /api/quizzes/available/student
Authorization: Bearer {token}
```

#### Obtenir les quiz créés par un professeur
```
GET /api/quizzes/by-professor/{professorId}
Authorization: Bearer {token}
```

### Questions

#### Lister les questions d'un quiz
```
GET /api/quizzes/{quizId}/questions
Authorization: Bearer {token}
```

#### Créer une question (Professeur propriétaire du quiz uniquement)
```
POST /api/quizzes/{quizId}/questions
Authorization: Bearer {token}
Content-Type: application/json

{
  "enonce": "Qu'est-ce qu'une matrice?",
  "points": 2,
  "type": "QCM"
}
```

Types disponibles: `QCM`, `QCU`, `LIBRE`

#### Obtenir les détails d'une question
```
GET /api/questions/{id}
Authorization: Bearer {token}
```

#### Modifier une question
```
PUT /api/questions/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "enonce": "Qu'est-ce qu'une matrice carrée?",
  "points": 3
}
```

#### Supprimer une question
```
DELETE /api/questions/{id}
Authorization: Bearer {token}
```

### Réponses

#### Lister les réponses d'une question
```
GET /api/questions/{questionId}/reponses
Authorization: Bearer {token}
```

#### Créer une réponse (Professeur propriétaire du quiz uniquement)
```
POST /api/questions/{questionId}/reponses
Authorization: Bearer {token}
Content-Type: application/json

{
  "contenu": "Un tableau de nombres",
  "est_correcte": true
}
```

#### Obtenir les détails d'une réponse
```
GET /api/reponses/{id}
Authorization: Bearer {token}
```

#### Modifier une réponse
```
PUT /api/reponses/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "contenu": "Un tableau rectangulaire de nombres",
  "est_correcte": true
}
```

#### Supprimer une réponse
```
DELETE /api/reponses/{id}
Authorization: Bearer {token}
```

### Tentatives (Passages de Quiz)

#### Lister toutes les tentatives (Admin/Professeur uniquement)
```
GET /api/tentatives
Authorization: Bearer {token}
```

#### Démarrer une tentative (Étudiant uniquement)
```
POST /api/quizzes/{quizId}/start
Authorization: Bearer {token}
```

**Réponse:**
```json
{
  "id": 1,
  "etudiant_id": 4,
  "quiz_id": 1,
  "date_debut": "2025-12-12T19:30:00",
  "date_fin": null,
  "score": null,
  "statut": "en_cours"
}
```

#### Soumettre une tentative (Étudiant uniquement)
```
POST /api/tentatives/{tentativeId}/submit
Authorization: Bearer {token}
Content-Type: application/json

{
  "reponses": [
    {
      "question_id": 1,
      "reponse_id": 2
    },
    {
      "question_id": 2,
      "reponse_id": 5
    }
  ]
}
```

**Réponse:**
```json
{
  "message": "Quiz submitted successfully",
  "tentative": { ... },
  "score": 4,
  "total_points": 5,
  "percentage": 80.0
}
```

#### Obtenir les détails d'une tentative
```
GET /api/tentatives/{id}
Authorization: Bearer {token}
```

#### Obtenir mes tentatives (Étudiant)
```
GET /api/tentatives/student/my-attempts
Authorization: Bearer {token}
```

#### Obtenir les tentatives d'un quiz (Professeur propriétaire uniquement)
```
GET /api/quizzes/{quizId}/attempts
Authorization: Bearer {token}
```

### Statistiques

#### Obtenir les statistiques d'un quiz (Professeur propriétaire uniquement)
```
GET /api/quizzes/{quizId}/statistics
Authorization: Bearer {token}
```

**Réponse:**
```json
{
  "quiz_id": 1,
  "quiz_title": "Quiz Algèbre",
  "total_attempts": 5,
  "average_score": 3.5,
  "max_score": 5,
  "min_score": 2,
  "total_points": 5,
  "average_percentage": 70.0,
  "attempts": [
    {
      "id": 1,
      "student_name": "Étudiant 1",
      "student_email": "etudiant1@quiz.fr",
      "score": 4,
      "percentage": 80.0,
      "date_debut": "2025-12-10T19:30:00",
      "date_fin": "2025-12-10T19:45:00",
      "duration_minutes": 15
    }
  ]
}
```

#### Obtenir les statistiques d'un étudiant
```
GET /api/students/{studentId}/statistics
Authorization: Bearer {token}
```

#### Obtenir les statistiques d'un module (Professeur/Admin)
```
GET /api/modules/{moduleId}/statistics
Authorization: Bearer {token}
```

#### Obtenir le tableau de bord du professeur
```
GET /api/dashboard/professor
Authorization: Bearer {token}
```

#### Obtenir le tableau de bord de l'étudiant
```
GET /api/dashboard/student
Authorization: Bearer {token}
```

## Données de Test

Le seeder a créé les données de test suivantes:

### Utilisateurs
- **Admin**: admin@quiz.fr / password
- **Professeur Math**: prof.math@quiz.fr / password
- **Professeur Info**: prof.info@quiz.fr / password
- **Étudiant 1**: etudiant1@quiz.fr / password
- **Étudiant 2**: etudiant2@quiz.fr / password
- **Étudiant 3**: etudiant3@quiz.fr / password

### Modules
- Mathématiques (MATH101)
- Informatique (INFO101)

### Groupes
- Groupe A
- Groupe B

### Quiz
- Quiz Algèbre Linéaire (Groupe A, Module Mathématiques)
- Quiz Programmation Web (Groupe A, Module Informatique)

## Codes d'Erreur

- `200`: Succès
- `201`: Créé avec succès
- `400`: Erreur de validation
- `401`: Non authentifié
- `403`: Non autorisé
- `404`: Ressource non trouvée
- `422`: Erreur de validation (détails fournis)
- `500`: Erreur serveur

## Exemples d'Utilisation

### Exemple 1: Créer un quiz et ajouter des questions

```bash
# 1. Se connecter
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "prof.math@quiz.fr",
    "password": "password"
  }'

# Récupérer le token de la réponse

# 2. Créer un quiz
curl -X POST http://localhost:8000/api/quizzes \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "titre": "Quiz Géométrie",
    "description": "Quiz sur la géométrie",
    "duree_minutes": 30,
    "module_id": 1,
    "groupe_id": 1,
    "est_publie": false
  }'

# Récupérer l'ID du quiz de la réponse

# 3. Ajouter une question
curl -X POST http://localhost:8000/api/quizzes/{quizId}/questions \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "enonce": "Quel est le périmètre d'un carré de côté 5?",
    "points": 2,
    "type": "QCM"
  }'

# Récupérer l'ID de la question de la réponse

# 4. Ajouter des réponses
curl -X POST http://localhost:8000/api/questions/{questionId}/reponses \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "contenu": "20",
    "est_correcte": true
  }'
```

### Exemple 2: Passer un quiz en tant qu'étudiant

```bash
# 1. Se connecter
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "etudiant1@quiz.fr",
    "password": "password"
  }'

# 2. Voir les quiz disponibles
curl -X GET http://localhost:8000/api/quizzes/available/student \
  -H "Authorization: Bearer {token}"

# 3. Démarrer une tentative
curl -X POST http://localhost:8000/api/quizzes/{quizId}/start \
  -H "Authorization: Bearer {token}"

# Récupérer l'ID de la tentative de la réponse

# 4. Soumettre les réponses
curl -X POST http://localhost:8000/api/tentatives/{tentativeId}/submit \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "reponses": [
      {
        "question_id": 1,
        "reponse_id": 2
      }
    ]
  }'
```

## Installation et Démarrage

```bash
# Installer les dépendances
composer install

# Créer le fichier .env
cp .env.example .env

# Générer la clé d'application
php artisan key:generate

# Exécuter les migrations
php artisan migrate

# Exécuter les seeders
php artisan db:seed

# Générer la documentation Swagger
php artisan l5-swagger:generate

# Démarrer le serveur
php artisan serve
```

L'API sera disponible à `http://localhost:8000` et la documentation Swagger à `http://localhost:8000/api/documentation`.
