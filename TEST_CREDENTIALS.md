# Identifiants de Test - Quiz Manager API

## 🔐 Accès à l'API

**URL de base**: `http://localhost:8000`

**Documentation Swagger**: `http://localhost:8000/api/documentation`

---

## 👥 Utilisateurs de Test

### 1. Administrateur
```
Email: admin@quiz.fr
Mot de passe: password
Rôle: PROF
```

### 2. Professeur Mathématiques
```
Email: prof.math@quiz.fr
Mot de passe: password
Rôle: PROF
```

### 3. Professeur Informatique
```
Email: prof.info@quiz.fr
Mot de passe: password
Rôle: PROF
```

### 4. Étudiant 1
```
Email: etudiant1@quiz.fr
Mot de passe: password
Rôle: ETUDIANT
Matricule: ETU001
Groupe: Groupe A
```

### 5. Étudiant 2
```
Email: etudiant2@quiz.fr
Mot de passe: password
Rôle: ETUDIANT
Matricule: ETU002
Groupe: Groupe A
```

### 6. Étudiant 3
```
Email: etudiant3@quiz.fr
Mot de passe: password
Rôle: ETUDIANT
Matricule: ETU003
Groupe: Groupe B
```

---

## 🧪 Scénarios de Test Recommandés

### Scénario 1: Test d'Authentification
1. **Login** avec `prof.math@quiz.fr` / `password`
2. Récupérer le token
3. **Get Me** avec le token pour vérifier l'authentification
4. **Logout** pour se déconnecter

### Scénario 2: Créer un Quiz (Professeur)
1. **Login** avec `prof.math@quiz.fr` / `password`
2. **Create Quiz** avec les paramètres:
   ```json
   {
     "titre": "Quiz Test",
     "description": "Quiz de test",
     "duree_minutes": 30,
     "module_id": 1,
     "groupe_id": 1,
     "est_publie": false
   }
   ```
3. Récupérer l'ID du quiz créé
4. **Add Question** au quiz
5. **Add Reponses** à la question

### Scénario 3: Passer un Quiz (Étudiant)
1. **Login** avec `etudiant1@quiz.fr` / `password`
2. **Get Available Quizzes** pour voir les quiz disponibles
3. **Start Quiz** pour démarrer une tentative
4. **Submit Quiz** avec les réponses
5. Voir le score final

### Scénario 4: Voir les Statistiques (Professeur)
1. **Login** avec `prof.math@quiz.fr` / `password`
2. **Get Quiz Statistics** pour voir les résultats
3. **Get Dashboard** pour voir le tableau de bord

### Scénario 5: Gestion des Modules et Groupes (Admin)
1. **Login** avec `admin@quiz.fr` / `password`
2. **Create Module** avec nom et code
3. **Create Groupe** avec nom
4. **List Modules** et **List Groupes**

---

## 📊 Données Pré-existantes

### Modules
- **ID 1**: Mathématiques (MATH101)
- **ID 2**: Informatique (INFO101)

### Groupes
- **ID 1**: Groupe A (2024-2025)
- **ID 2**: Groupe B (2024-2025)

### Quiz
- **ID 1**: Quiz Algèbre Linéaire
  - Module: Mathématiques
  - Groupe: Groupe A
  - Auteur: prof.math@quiz.fr
  - Durée: 45 minutes
  - Points totaux: 5
  - Publié: Oui

- **ID 2**: Quiz Programmation Web
  - Module: Informatique
  - Groupe: Groupe A
  - Auteur: prof.info@quiz.fr
  - Durée: 30 minutes
  - Points totaux: 4
  - Publié: Oui

### Questions
- **Quiz 1 (Algèbre)**:
  - Q1: "Qu'est-ce qu'une matrice ?" (2 points, QCM)
  - Q2: "Quel est le déterminant d'une matrice identité 2x2 ?" (3 points, QCU)

- **Quiz 2 (Programmation)**:
  - Q3: "HTML est un langage de ?" (2 points, QCM)
  - Q4: "Quelle balise crée un lien hypertexte ?" (2 points, QCU)

### Tentatives Existantes
- Étudiant 1: 1 tentative au Quiz 1 (Score: 4/5 = 80%)
- Étudiant 2: 1 tentative au Quiz 2 (Score: 3/4 = 75%)

---

## 🔗 Endpoints à Tester

### Authentication
```
POST /api/auth/register
POST /api/auth/login
POST /api/auth/logout
GET /api/auth/me
```

### Quizzes
```
GET /api/quizzes
POST /api/quizzes
GET /api/quizzes/{id}
PUT /api/quizzes/{id}
DELETE /api/quizzes/{id}
GET /api/quizzes/available/student
GET /api/quizzes/by-professor/{professorId}
```

### Questions
```
GET /api/quizzes/{quizId}/questions
POST /api/quizzes/{quizId}/questions
GET /api/questions/{id}
PUT /api/questions/{id}
DELETE /api/questions/{id}
```

### Reponses
```
GET /api/questions/{questionId}/reponses
POST /api/questions/{questionId}/reponses
GET /api/reponses/{id}
PUT /api/reponses/{id}
DELETE /api/reponses/{id}
```

### Tentatives
```
GET /api/tentatives
POST /api/quizzes/{quizId}/start
POST /api/tentatives/{tentativeId}/submit
GET /api/tentatives/{id}
GET /api/tentatives/student/my-attempts
GET /api/quizzes/{quizId}/attempts
```

### Statistics
```
GET /api/quizzes/{quizId}/statistics
GET /api/students/{studentId}/statistics
GET /api/modules/{moduleId}/statistics
GET /api/dashboard/professor
GET /api/dashboard/student
```

### Modules
```
GET /api/modules
POST /api/modules
GET /api/modules/{id}
PUT /api/modules/{id}
DELETE /api/modules/{id}
```

### Groupes
```
GET /api/groupes
POST /api/groupes
GET /api/groupes/{id}
PUT /api/groupes/{id}
DELETE /api/groupes/{id}
```

---

## 💡 Conseils pour les Tests

1. **Utilisez Swagger UI** pour tester facilement: `http://localhost:8000/api/documentation`
2. **Copiez le token** après login et collez-le dans le champ Authorization
3. **Testez d'abord l'authentification** avant les autres endpoints
4. **Vérifiez les rôles**: Les professeurs peuvent créer des quiz, les étudiants peuvent les passer
5. **Utilisez les IDs fournis** pour les modules, groupes, quiz, questions existants

---

## 🐛 Dépannage

Si la base de données est vide:
```bash
php artisan migrate:fresh --seed
```

Si vous avez des erreurs d'authentification:
```bash
php artisan cache:clear
php artisan config:clear
```

Pour voir les logs:
```bash
php artisan tail
```

---

## ✅ Checklist de Test

- [ ] Login avec professeur
- [ ] Créer un quiz
- [ ] Ajouter une question au quiz
- [ ] Ajouter des réponses à la question
- [ ] Publier le quiz
- [ ] Login avec étudiant
- [ ] Voir les quiz disponibles
- [ ] Démarrer une tentative
- [ ] Soumettre les réponses
- [ ] Voir le score
- [ ] Voir les statistiques (professeur)
- [ ] Voir le tableau de bord (étudiant)
- [ ] Tester la gestion des modules
- [ ] Tester la gestion des groupes
