# 📋 Guide Complet de Test du Backend

## ✅ Status: Backend Entièrement Fonctionnel

Tous les tests ont passé avec succès! Le backend est prêt pour être testé.

---

## 🔑 Rôles Valides

**Important**: Les rôles doivent être en MAJUSCULES:
- `ETUDIANT` - Pour les étudiants
- `PROF` - Pour les professeurs

---

## 🚀 1. Test d'Authentification

### 1.1 Register (Inscription)

**URL**: `POST http://localhost:8000/api/auth/register`

**Données (Étudiant)**:
```json
{
  "name": "Anas Eddine",
  "email": "anas@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "ETUDIANT",
  "matricule": "MAT001",
  "groupe_id": 1
}
```

**Données (Professeur)**:
```json
{
  "name": "Dr. Ahmed",
  "email": "ahmed@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "PROF"
}
```

**Réponse attendue (201)**:
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 7,
    "name": "Anas Eddine",
    "email": "anas@example.com",
    "role": "ETUDIANT",
    "matricule": "MAT001",
    "groupe_id": 1
  },
  "token": "1|abc123..."
}
```

### 1.2 Login (Connexion)

**URL**: `POST http://localhost:8000/api/auth/login`

**Données**:
```json
{
  "email": "prof.math@quiz.fr",
  "password": "password"
}
```

**Réponse attendue (200)**:
```json
{
  "message": "Login successful",
  "user": {
    "id": 2,
    "name": "Prof Mathématiques",
    "email": "prof.math@quiz.fr",
    "role": "PROF"
  },
  "token": "2|xyz789..."
}
```

### 1.3 Get Current User

**URL**: `GET http://localhost:8000/api/auth/me`

**Headers**:
```
Authorization: Bearer YOUR_TOKEN
```

**Réponse attendue (200)**:
```json
{
  "id": 2,
  "name": "Prof Mathématiques",
  "email": "prof.math@quiz.fr",
  "role": "PROF"
}
```

### 1.4 Logout

**URL**: `POST http://localhost:8000/api/auth/logout`

**Headers**:
```
Authorization: Bearer YOUR_TOKEN
```

**Réponse attendue (200)**:
```json
{
  "message": "Logout successful"
}
```

---

## 📚 2. Test de Gestion des Quiz

### 2.1 Créer un Quiz (Professeur)

**URL**: `POST http://localhost:8000/api/quizzes`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "titre": "Quiz Mathématiques Avancé",
  "description": "Quiz sur les matrices et déterminants",
  "duree_minutes": 45,
  "module_id": 1,
  "groupe_id": 1,
  "est_publie": false
}
```

**Réponse attendue (201)**:
```json
{
  "id": 3,
  "titre": "Quiz Mathématiques Avancé",
  "description": "Quiz sur les matrices et déterminants",
  "duree_minutes": 45,
  "module_id": 1,
  "groupe_id": 1,
  "auteur_id": 2,
  "est_publie": false
}
```

### 2.2 Lister les Quiz

**URL**: `GET http://localhost:8000/api/quizzes`

**Headers**:
```
Authorization: Bearer TOKEN
```

**Réponse attendue (200)**:
```json
[
  {
    "id": 1,
    "titre": "Quiz Algèbre Linéaire",
    "description": "Quiz sur les matrices",
    "duree_minutes": 45,
    "module_id": 1,
    "groupe_id": 1,
    "auteur_id": 2,
    "est_publie": true
  },
  ...
]
```

### 2.3 Obtenir un Quiz

**URL**: `GET http://localhost:8000/api/quizzes/1`

**Headers**:
```
Authorization: Bearer TOKEN
```

### 2.4 Modifier un Quiz

**URL**: `PUT http://localhost:8000/api/quizzes/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "titre": "Quiz Algèbre Linéaire - Modifié",
  "est_publie": true
}
```

### 2.5 Supprimer un Quiz

**URL**: `DELETE http://localhost:8000/api/quizzes/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

---

## ❓ 3. Test de Gestion des Questions

### 3.1 Ajouter une Question

**URL**: `POST http://localhost:8000/api/quizzes/1/questions`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "enonce": "Qu'est-ce qu'une matrice diagonale?",
  "points": 3,
  "type": "QCM"
}
```

**Types valides**: `QCM`, `QCU`, `LIBRE`

**Réponse attendue (201)**:
```json
{
  "id": 5,
  "enonce": "Qu'est-ce qu'une matrice diagonale?",
  "points": 3,
  "type": "QCM",
  "quiz_id": 1
}
```

### 3.2 Lister les Questions d'un Quiz

**URL**: `GET http://localhost:8000/api/quizzes/1/questions`

**Headers**:
```
Authorization: Bearer TOKEN
```

### 3.3 Obtenir une Question

**URL**: `GET http://localhost:8000/api/questions/1`

**Headers**:
```
Authorization: Bearer TOKEN
```

### 3.4 Modifier une Question

**URL**: `PUT http://localhost:8000/api/questions/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "enonce": "Qu'est-ce qu'une matrice identité?",
  "points": 4
}
```

### 3.5 Supprimer une Question

**URL**: `DELETE http://localhost:8000/api/questions/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

---

## 💬 4. Test de Gestion des Réponses

### 4.1 Ajouter une Réponse

**URL**: `POST http://localhost:8000/api/questions/1/reponses`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "contenu": "Une matrice avec des zéros en dehors de la diagonale",
  "est_correcte": true
}
```

**Réponse attendue (201)**:
```json
{
  "id": 13,
  "contenu": "Une matrice avec des zéros en dehors de la diagonale",
  "est_correcte": true,
  "question_id": 1
}
```

### 4.2 Lister les Réponses d'une Question

**URL**: `GET http://localhost:8000/api/questions/1/reponses`

**Headers**:
```
Authorization: Bearer TOKEN
```

### 4.3 Modifier une Réponse

**URL**: `PUT http://localhost:8000/api/reponses/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "contenu": "Réponse modifiée",
  "est_correcte": false
}
```

### 4.4 Supprimer une Réponse

**URL**: `DELETE http://localhost:8000/api/reponses/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

---

## 🎓 5. Test de Tentatives (Quiz Attempts)

### 5.1 Démarrer une Tentative (Étudiant)

**URL**: `POST http://localhost:8000/api/quizzes/1/start`

**Headers**:
```
Authorization: Bearer STUDENT_TOKEN
```

**Réponse attendue (201)**:
```json
{
  "id": 3,
  "user_id": 4,
  "quiz_id": 1,
  "date_debut": "2025-12-13T20:30:00.000000Z",
  "date_fin": null,
  "score_final": null,
  "est_termine": false
}
```

### 5.2 Soumettre une Tentative

**URL**: `POST http://localhost:8000/api/tentatives/1/submit`

**Headers**:
```
Authorization: Bearer STUDENT_TOKEN
```

**Données**:
```json
{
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
}
```

**Réponse attendue (200)**:
```json
{
  "message": "Quiz submitted successfully",
  "tentative": {
    "id": 1,
    "user_id": 4,
    "quiz_id": 1,
    "date_debut": "2025-12-13T20:30:00.000000Z",
    "date_fin": "2025-12-13T20:45:00.000000Z",
    "score_final": 5,
    "est_termine": true
  },
  "score": 5,
  "total_points": 5,
  "percentage": 100.0
}
```

### 5.3 Voir Mes Tentatives (Étudiant)

**URL**: `GET http://localhost:8000/api/tentatives/student/my-attempts`

**Headers**:
```
Authorization: Bearer STUDENT_TOKEN
```

### 5.4 Voir les Tentatives d'un Quiz (Professeur)

**URL**: `GET http://localhost:8000/api/quizzes/1/attempts`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

---

## 📊 6. Test des Statistiques

### 6.1 Statistiques d'un Quiz (Professeur)

**URL**: `GET http://localhost:8000/api/quizzes/1/statistics`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Réponse attendue (200)**:
```json
{
  "quiz_id": 1,
  "quiz_title": "Quiz Algèbre Linéaire",
  "total_attempts": 2,
  "average_score": 4.5,
  "max_score": 5,
  "min_score": 4,
  "total_points": 5,
  "average_percentage": 90.0,
  "attempts": [...]
}
```

### 6.2 Tableau de Bord Professeur

**URL**: `GET http://localhost:8000/api/dashboard/professor`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

### 6.3 Tableau de Bord Étudiant

**URL**: `GET http://localhost:8000/api/dashboard/student`

**Headers**:
```
Authorization: Bearer STUDENT_TOKEN
```

---

## 🔧 7. Test de Gestion des Modules

### 7.1 Créer un Module

**URL**: `POST http://localhost:8000/api/modules`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "nom": "Physique Quantique",
  "code": "PHY201"
}
```

### 7.2 Lister les Modules

**URL**: `GET http://localhost:8000/api/modules`

**Headers**:
```
Authorization: Bearer TOKEN
```

### 7.3 Modifier un Module

**URL**: `PUT http://localhost:8000/api/modules/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "nom": "Mathématiques Avancées",
  "code": "MATH201"
}
```

### 7.4 Supprimer un Module

**URL**: `DELETE http://localhost:8000/api/modules/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

---

## 👥 8. Test de Gestion des Groupes

### 8.1 Créer un Groupe

**URL**: `POST http://localhost:8000/api/groupes`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "nom": "Groupe D",
  "annee_scolaire": "2024-2025"
}
```

### 8.2 Lister les Groupes

**URL**: `GET http://localhost:8000/api/groupes`

**Headers**:
```
Authorization: Bearer TOKEN
```

### 8.3 Modifier un Groupe

**URL**: `PUT http://localhost:8000/api/groupes/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

**Données**:
```json
{
  "nom": "Groupe A - Modifié",
  "annee_scolaire": "2025-2026"
}
```

### 8.4 Supprimer un Groupe

**URL**: `DELETE http://localhost:8000/api/groupes/1`

**Headers**:
```
Authorization: Bearer PROF_TOKEN
```

---

## 📝 Utilisateurs de Test

### Professeurs
- Email: `prof.math@quiz.fr` | Mot de passe: `password`
- Email: `prof.info@quiz.fr` | Mot de passe: `password`
- Email: `admin@quiz.fr` | Mot de passe: `password`

### Étudiants
- Email: `etudiant1@quiz.fr` | Mot de passe: `password`
- Email: `etudiant2@quiz.fr` | Mot de passe: `password`
- Email: `etudiant3@quiz.fr` | Mot de passe: `password`

---

## ✅ Checklist de Test Complet

- [ ] Register avec ETUDIANT
- [ ] Register avec PROF
- [ ] Login avec professeur
- [ ] Get current user
- [ ] Logout
- [ ] Créer un quiz
- [ ] Lister les quiz
- [ ] Obtenir un quiz
- [ ] Modifier un quiz
- [ ] Ajouter une question (QCM)
- [ ] Ajouter une question (QCU)
- [ ] Ajouter une question (LIBRE)
- [ ] Ajouter une réponse
- [ ] Lister les réponses
- [ ] Modifier une réponse
- [ ] Supprimer une réponse
- [ ] Démarrer une tentative
- [ ] Soumettre une tentative
- [ ] Voir mes tentatives
- [ ] Voir les statistiques du quiz
- [ ] Voir le tableau de bord professeur
- [ ] Voir le tableau de bord étudiant
- [ ] Créer un module
- [ ] Créer un groupe

---

## 🎉 Conclusion

Le backend est **entièrement fonctionnel** et prêt pour être testé via Swagger UI ou cURL!

**Accédez à Swagger UI**: http://localhost:8000/api/documentation
