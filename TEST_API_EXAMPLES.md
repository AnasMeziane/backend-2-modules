# Exemples de Test API - Quiz Manager

## 🚀 Démarrage Rapide

Le serveur est en cours d'exécution sur: **http://localhost:8000**

Documentation Swagger: **http://localhost:8000/api/documentation**

---

## 1️⃣ Test d'Authentification

### 1.1 Login (Connexion)

**Endpoint**: `POST /api/auth/login`

**Requête cURL**:
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "prof.math@quiz.fr",
    "password": "password"
  }'
```

**Réponse Attendue** (200 OK):
```json
{
  "message": "Login successful",
  "user": {
    "id": 2,
    "name": "Prof Mathématiques",
    "email": "prof.math@quiz.fr",
    "role": "PROF",
    "matricule": null,
    "groupe_id": null,
    "created_at": "2025-12-13T08:13:47.000000Z",
    "updated_at": "2025-12-13T08:13:47.000000Z"
  },
  "token": "1|abc123xyz..."
}
```

**Sauvegardez le token** pour les prochaines requêtes!

---

### 1.2 Get Current User (Obtenir l'utilisateur actuel)

**Endpoint**: `GET /api/auth/me`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
{
  "id": 2,
  "name": "Prof Mathématiques",
  "email": "prof.math@quiz.fr",
  "role": "PROF",
  "matricule": null,
  "groupe_id": null,
  "created_at": "2025-12-13T08:13:47.000000Z",
  "updated_at": "2025-12-13T08:13:47.000000Z"
}
```

---

### 1.3 Logout (Déconnexion)

**Endpoint**: `POST /api/auth/logout`

**Requête cURL**:
```bash
curl -X POST http://localhost:8000/api/auth/logout \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
{
  "message": "Logout successful"
}
```

---

### 1.4 Register (Inscription)

**Endpoint**: `POST /api/auth/register`

**Requête cURL**:
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Nouveau Professeur",
    "email": "nouveau.prof@quiz.fr",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "PROF"
  }'
```

**Réponse Attendue** (201 Created):
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 7,
    "name": "Nouveau Professeur",
    "email": "nouveau.prof@quiz.fr",
    "role": "PROF",
    "created_at": "2025-12-13T08:20:00.000000Z",
    "updated_at": "2025-12-13T08:20:00.000000Z"
  },
  "token": "2|def456uvw..."
}
```

---

## 2️⃣ Test des Quiz

### 2.1 Lister tous les quiz

**Endpoint**: `GET /api/quizzes`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/quizzes \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
[
  {
    "id": 1,
    "titre": "Quiz Algèbre Linéaire",
    "description": "Quiz sur les bases de l'algèbre linéaire",
    "duree_minutes": 45,
    "est_publie": true,
    "module_id": 1,
    "groupe_id": 1,
    "auteur_id": 2,
    "created_at": "2025-12-13T08:13:47.000000Z",
    "updated_at": "2025-12-13T08:13:47.000000Z"
  },
  {
    "id": 2,
    "titre": "Quiz Programmation Web",
    "description": "Quiz sur les bases du développement web",
    "duree_minutes": 30,
    "est_publie": true,
    "module_id": 2,
    "groupe_id": 1,
    "auteur_id": 3,
    "created_at": "2025-12-13T08:13:47.000000Z",
    "updated_at": "2025-12-13T08:13:47.000000Z"
  }
]
```

---

### 2.2 Créer un quiz (Professeur)

**Endpoint**: `POST /api/quizzes`

**Requête cURL**:
```bash
curl -X POST http://localhost:8000/api/quizzes \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "titre": "Quiz Géométrie",
    "description": "Quiz sur la géométrie euclidienne",
    "duree_minutes": 40,
    "module_id": 1,
    "groupe_id": 1,
    "est_publie": false
  }'
```

**Réponse Attendue** (201 Created):
```json
{
  "id": 3,
  "titre": "Quiz Géométrie",
  "description": "Quiz sur la géométrie euclidienne",
  "duree_minutes": 40,
  "est_publie": false,
  "module_id": 1,
  "groupe_id": 1,
  "auteur_id": 2,
  "created_at": "2025-12-13T08:25:00.000000Z",
  "updated_at": "2025-12-13T08:25:00.000000Z"
}
```

---

### 2.3 Obtenir les détails d'un quiz

**Endpoint**: `GET /api/quizzes/{id}`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/quizzes/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
{
  "id": 1,
  "titre": "Quiz Algèbre Linéaire",
  "description": "Quiz sur les bases de l'algèbre linéaire",
  "duree_minutes": 45,
  "est_publie": true,
  "module_id": 1,
  "groupe_id": 1,
  "auteur_id": 2,
  "created_at": "2025-12-13T08:13:47.000000Z",
  "updated_at": "2025-12-13T08:13:47.000000Z",
  "module": {
    "id": 1,
    "nom": "Mathématiques",
    "code": "MATH101"
  },
  "groupe": {
    "id": 1,
    "nom": "Groupe A",
    "annee_scolaire": "2024-2025"
  },
  "auteur": {
    "id": 2,
    "name": "Prof Mathématiques",
    "email": "prof.math@quiz.fr"
  },
  "questions": [
    {
      "id": 1,
      "enonce": "Qu'est-ce qu'une matrice ?",
      "points": 2,
      "type": "QCM"
    },
    {
      "id": 2,
      "enonce": "Quel est le déterminant d'une matrice identité 2x2 ?",
      "points": 3,
      "type": "QCU"
    }
  ]
}
```

---

### 2.4 Modifier un quiz

**Endpoint**: `PUT /api/quizzes/{id}`

**Requête cURL**:
```bash
curl -X PUT http://localhost:8000/api/quizzes/3 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "titre": "Quiz Géométrie Avancée",
    "est_publie": true
  }'
```

**Réponse Attendue** (200 OK):
```json
{
  "message": "Quiz updated successfully",
  "quiz": {
    "id": 3,
    "titre": "Quiz Géométrie Avancée",
    "description": "Quiz sur la géométrie euclidienne",
    "duree_minutes": 40,
    "est_publie": true,
    "module_id": 1,
    "groupe_id": 1,
    "auteur_id": 2,
    "updated_at": "2025-12-13T08:30:00.000000Z"
  }
}
```

---

### 2.5 Supprimer un quiz

**Endpoint**: `DELETE /api/quizzes/{id}`

**Requête cURL**:
```bash
curl -X DELETE http://localhost:8000/api/quizzes/3 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
{
  "message": "Quiz deleted successfully"
}
```

---

## 3️⃣ Test des Questions

### 3.1 Ajouter une question à un quiz

**Endpoint**: `POST /api/quizzes/{quizId}/questions`

**Requête cURL**:
```bash
curl -X POST http://localhost:8000/api/quizzes/1/questions \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "enonce": "Qu'est-ce qu'une valeur propre ?",
    "points": 3,
    "type": "QCM"
  }'
```

**Réponse Attendue** (201 Created):
```json
{
  "id": 5,
  "enonce": "Qu'est-ce qu'une valeur propre ?",
  "points": 3,
  "type": "QCM",
  "quiz_id": 1,
  "created_at": "2025-12-13T08:35:00.000000Z",
  "updated_at": "2025-12-13T08:35:00.000000Z"
}
```

---

### 3.2 Lister les questions d'un quiz

**Endpoint**: `GET /api/quizzes/{quizId}/questions`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/quizzes/1/questions \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
[
  {
    "id": 1,
    "enonce": "Qu'est-ce qu'une matrice ?",
    "points": 2,
    "type": "QCM",
    "quiz_id": 1,
    "created_at": "2025-12-13T08:13:47.000000Z",
    "updated_at": "2025-12-13T08:13:47.000000Z"
  },
  {
    "id": 2,
    "enonce": "Quel est le déterminant d'une matrice identité 2x2 ?",
    "points": 3,
    "type": "QCU",
    "quiz_id": 1,
    "created_at": "2025-12-13T08:13:47.000000Z",
    "updated_at": "2025-12-13T08:13:47.000000Z"
  }
]
```

---

## 4️⃣ Test des Réponses

### 4.1 Ajouter une réponse à une question

**Endpoint**: `POST /api/questions/{questionId}/reponses`

**Requête cURL**:
```bash
curl -X POST http://localhost:8000/api/questions/1/reponses \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "contenu": "Un tableau de nombres",
    "est_correcte": true
  }'
```

**Réponse Attendue** (201 Created):
```json
{
  "id": 7,
  "contenu": "Un tableau de nombres",
  "est_correcte": true,
  "question_id": 1,
  "created_at": "2025-12-13T08:40:00.000000Z",
  "updated_at": "2025-12-13T08:40:00.000000Z"
}
```

---

### 4.2 Lister les réponses d'une question

**Endpoint**: `GET /api/questions/{questionId}/reponses`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/questions/1/reponses \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
[
  {
    "id": 1,
    "contenu": "Un tableau de nombres",
    "est_correcte": true,
    "question_id": 1,
    "created_at": "2025-12-13T08:13:47.000000Z",
    "updated_at": "2025-12-13T08:13:47.000000Z"
  },
  {
    "id": 2,
    "contenu": "Une fonction mathématique",
    "est_correcte": false,
    "question_id": 1,
    "created_at": "2025-12-13T08:13:47.000000Z",
    "updated_at": "2025-12-13T08:13:47.000000Z"
  },
  {
    "id": 3,
    "contenu": "Un vecteur",
    "est_correcte": false,
    "question_id": 1,
    "created_at": "2025-12-13T08:13:47.000000Z",
    "updated_at": "2025-12-13T08:13:47.000000Z"
  }
]
```

---

## 5️⃣ Test des Tentatives (Passages de Quiz)

### 5.1 Démarrer une tentative (Étudiant)

**Endpoint**: `POST /api/quizzes/{quizId}/start`

**Requête cURL** (Connecté en tant qu'étudiant):
```bash
curl -X POST http://localhost:8000/api/quizzes/1/start \
  -H "Authorization: Bearer STUDENT_TOKEN_HERE"
```

**Réponse Attendue** (201 Created):
```json
{
  "id": 3,
  "user_id": 4,
  "quiz_id": 1,
  "date_debut": "2025-12-13T08:45:00.000000Z",
  "date_fin": null,
  "score_final": null,
  "est_termine": false,
  "created_at": "2025-12-13T08:45:00.000000Z",
  "updated_at": "2025-12-13T08:45:00.000000Z"
}
```

---

### 5.2 Soumettre une tentative (Étudiant)

**Endpoint**: `POST /api/tentatives/{tentativeId}/submit`

**Requête cURL**:
```bash
curl -X POST http://localhost:8000/api/tentatives/3/submit \
  -H "Authorization: Bearer STUDENT_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "reponses": [
      {
        "question_id": 1,
        "reponse_id": 1
      },
      {
        "question_id": 2,
        "reponse_id": 5
      }
    ]
  }'
```

**Réponse Attendue** (200 OK):
```json
{
  "message": "Quiz submitted successfully",
  "tentative": {
    "id": 3,
    "user_id": 4,
    "quiz_id": 1,
    "date_debut": "2025-12-13T08:45:00.000000Z",
    "date_fin": "2025-12-13T08:50:00.000000Z",
    "score_final": 4,
    "est_termine": true,
    "updated_at": "2025-12-13T08:50:00.000000Z"
  },
  "score": 4,
  "total_points": 5,
  "percentage": 80.0
}
```

---

### 5.3 Voir mes tentatives (Étudiant)

**Endpoint**: `GET /api/tentatives/student/my-attempts`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/tentatives/student/my-attempts \
  -H "Authorization: Bearer STUDENT_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
[
  {
    "id": 1,
    "user_id": 4,
    "quiz_id": 1,
    "quiz_title": "Quiz Algèbre Linéaire",
    "date_debut": "2025-12-10T19:30:00.000000Z",
    "date_fin": "2025-12-10T19:45:00.000000Z",
    "score_final": 4,
    "est_termine": true,
    "percentage": 80.0
  },
  {
    "id": 3,
    "user_id": 4,
    "quiz_id": 1,
    "quiz_title": "Quiz Algèbre Linéaire",
    "date_debut": "2025-12-13T08:45:00.000000Z",
    "date_fin": "2025-12-13T08:50:00.000000Z",
    "score_final": 4,
    "est_termine": true,
    "percentage": 80.0
  }
]
```

---

## 6️⃣ Test des Statistiques

### 6.1 Statistiques d'un quiz (Professeur)

**Endpoint**: `GET /api/quizzes/{quizId}/statistics`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/quizzes/1/statistics \
  -H "Authorization: Bearer PROF_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
{
  "quiz_id": 1,
  "quiz_title": "Quiz Algèbre Linéaire",
  "total_attempts": 2,
  "average_score": 4.0,
  "max_score": 4,
  "min_score": 4,
  "total_points": 5,
  "average_percentage": 80.0,
  "attempts": [
    {
      "id": 1,
      "student_name": "Étudiant 1",
      "student_email": "etudiant1@quiz.fr",
      "score": 4,
      "percentage": 80.0,
      "date_debut": "2025-12-10T19:30:00.000000Z",
      "date_fin": "2025-12-10T19:45:00.000000Z",
      "duration_minutes": 15
    },
    {
      "id": 3,
      "student_name": "Étudiant 1",
      "student_email": "etudiant1@quiz.fr",
      "score": 4,
      "percentage": 80.0,
      "date_debut": "2025-12-13T08:45:00.000000Z",
      "date_fin": "2025-12-13T08:50:00.000000Z",
      "duration_minutes": 5
    }
  ]
}
```

---

### 6.2 Tableau de bord du professeur

**Endpoint**: `GET /api/dashboard/professor`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/dashboard/professor \
  -H "Authorization: Bearer PROF_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
{
  "total_quizzes": 1,
  "total_attempts": 2,
  "average_score": 4.0,
  "total_students": 1,
  "quizzes": [
    {
      "id": 1,
      "titre": "Quiz Algèbre Linéaire",
      "total_attempts": 2,
      "average_score": 4.0,
      "average_percentage": 80.0
    }
  ]
}
```

---

### 6.3 Tableau de bord de l'étudiant

**Endpoint**: `GET /api/dashboard/student`

**Requête cURL**:
```bash
curl -X GET http://localhost:8000/api/dashboard/student \
  -H "Authorization: Bearer STUDENT_TOKEN_HERE"
```

**Réponse Attendue** (200 OK):
```json
{
  "total_attempts": 2,
  "average_score": 4.0,
  "average_percentage": 80.0,
  "total_quizzes_attempted": 1,
  "attempts": [
    {
      "id": 1,
      "quiz_title": "Quiz Algèbre Linéaire",
      "score": 4,
      "percentage": 80.0,
      "date_debut": "2025-12-10T19:30:00.000000Z",
      "date_fin": "2025-12-10T19:45:00.000000Z"
    },
    {
      "id": 3,
      "quiz_title": "Quiz Algèbre Linéaire",
      "score": 4,
      "percentage": 80.0,
      "date_debut": "2025-12-13T08:45:00.000000Z",
      "date_fin": "2025-12-13T08:50:00.000000Z"
    }
  ]
}
```

---

## 📝 Notes Importantes

1. **Remplacez `YOUR_TOKEN_HERE`** par le token reçu après login
2. **Remplacez `PROF_TOKEN_HERE`** par le token d'un professeur
3. **Remplacez `STUDENT_TOKEN_HERE`** par le token d'un étudiant
4. Tous les tokens expirent après un certain temps
5. Utilisez Swagger UI pour tester facilement: `http://localhost:8000/api/documentation`

---

## ✅ Checklist de Test Complète

- [ ] Login avec professeur
- [ ] Get current user
- [ ] Logout
- [ ] Register nouvel utilisateur
- [ ] Lister tous les quiz
- [ ] Créer un quiz
- [ ] Obtenir détails quiz
- [ ] Modifier quiz
- [ ] Ajouter question
- [ ] Lister questions
- [ ] Ajouter réponse
- [ ] Lister réponses
- [ ] Login avec étudiant
- [ ] Démarrer tentative
- [ ] Soumettre tentative
- [ ] Voir mes tentatives
- [ ] Voir statistiques quiz
- [ ] Voir tableau de bord professeur
- [ ] Voir tableau de bord étudiant
