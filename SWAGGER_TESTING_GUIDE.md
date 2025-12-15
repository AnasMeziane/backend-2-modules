# Guide de Test via Swagger UI

## 🌐 Accès à Swagger

Ouvrez votre navigateur et allez à:
```
http://localhost:8000/api/documentation
```

---

## 📋 Étapes pour Tester l'API d'Authentification

### Étape 1: Login (Connexion)

1. Dans Swagger UI, trouvez la section **Authentication**
2. Cliquez sur `POST /api/auth/login`
3. Cliquez sur le bouton **"Try it out"**
4. Remplissez le corps de la requête avec:
```json
{
  "email": "prof.math@quiz.fr",
  "password": "password"
}
```
5. Cliquez sur **"Execute"**
6. Vous recevrez une réponse avec un `token`
7. **Copiez le token** (sans les guillemets)

**Exemple de réponse**:
```json
{
  "message": "Login successful",
  "user": {
    "id": 2,
    "name": "Prof Mathématiques",
    "email": "prof.math@quiz.fr",
    "role": "PROF"
  },
  "token": "1|abc123xyz..."
}
```

---

### Étape 2: Configurer l'Authentification dans Swagger

1. En haut à droite de Swagger UI, cliquez sur le bouton **"Authorize"** 🔒
2. Une fenêtre s'ouvre avec le champ **"bearerAuth"**
3. Collez votre token dans le champ (juste le token, sans "Bearer")
4. Cliquez sur **"Authorize"**
5. Cliquez sur **"Close"**

Maintenant tous vos requêtes incluront automatiquement le token!

---

### Étape 3: Tester Get Current User

1. Trouvez `GET /api/auth/me` dans la section **Authentication**
2. Cliquez sur **"Try it out"**
3. Cliquez sur **"Execute"**
4. Vous devriez voir les détails de votre utilisateur

**Réponse attendue**:
```json
{
  "id": 2,
  "name": "Prof Mathématiques",
  "email": "prof.math@quiz.fr",
  "role": "PROF",
  "matricule": null,
  "groupe_id": null
}
```

---

### Étape 4: Tester Logout

1. Trouvez `POST /api/auth/logout` dans la section **Authentication**
2. Cliquez sur **"Try it out"**
3. Cliquez sur **"Execute"**
4. Vous recevrez un message de succès

**Réponse attendue**:
```json
{
  "message": "Logout successful"
}
```

---

## 🎯 Tester les Quiz

### Créer un Quiz

1. **Login** d'abord avec un professeur (prof.math@quiz.fr)
2. Trouvez `POST /api/quizzes` dans la section **Quizzes**
3. Cliquez sur **"Try it out"**
4. Remplissez le corps avec:
```json
{
  "titre": "Quiz Test Swagger",
  "description": "Quiz créé via Swagger",
  "duree_minutes": 30,
  "module_id": 1,
  "groupe_id": 1,
  "est_publie": false
}
```
5. Cliquez sur **"Execute"**
6. Notez l'ID du quiz créé

---

### Lister les Quiz

1. Trouvez `GET /api/quizzes` dans la section **Quizzes**
2. Cliquez sur **"Try it out"**
3. Cliquez sur **"Execute"**
4. Vous verrez la liste de tous les quiz

---

### Obtenir les Détails d'un Quiz

1. Trouvez `GET /api/quizzes/{id}` dans la section **Quizzes**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID du quiz (par exemple: 1)
4. Cliquez sur **"Execute"**

---

### Modifier un Quiz

1. Trouvez `PUT /api/quizzes/{id}` dans la section **Quizzes**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID du quiz
4. Remplissez le corps avec les champs à modifier:
```json
{
  "titre": "Quiz Test Modifié",
  "est_publie": true
}
```
5. Cliquez sur **"Execute"**

---

### Supprimer un Quiz

1. Trouvez `DELETE /api/quizzes/{id}` dans la section **Quizzes**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID du quiz
4. Cliquez sur **"Execute"**

---

## ❓ Ajouter des Questions

### Ajouter une Question à un Quiz

1. Trouvez `POST /api/quizzes/{quizId}/questions` dans la section **Questions**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID du quiz (par exemple: 1)
4. Remplissez le corps avec:
```json
{
  "enonce": "Quelle est la capitale de la France?",
  "points": 2,
  "type": "QCM"
}
```
5. Cliquez sur **"Execute"**
6. Notez l'ID de la question créée

---

### Lister les Questions d'un Quiz

1. Trouvez `GET /api/quizzes/{quizId}/questions` dans la section **Questions**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID du quiz
4. Cliquez sur **"Execute"**

---

## 💬 Ajouter des Réponses

### Ajouter une Réponse à une Question

1. Trouvez `POST /api/questions/{questionId}/reponses` dans la section **Reponses**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID de la question
4. Remplissez le corps avec:
```json
{
  "contenu": "Paris",
  "est_correcte": true
}
```
5. Cliquez sur **"Execute"**

Répétez cette étape pour ajouter d'autres réponses (avec `est_correcte: false`)

---

### Lister les Réponses d'une Question

1. Trouvez `GET /api/questions/{questionId}/reponses` dans la section **Reponses**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID de la question
4. Cliquez sur **"Execute"**

---

## 🎓 Tester en tant qu'Étudiant

### Étape 1: Login en tant qu'Étudiant

1. Cliquez sur **"Authorize"** 🔒
2. Effacez le token précédent
3. **Logout** d'abord (optionnel)
4. Trouvez `POST /api/auth/login`
5. Remplissez avec:
```json
{
  "email": "etudiant1@quiz.fr",
  "password": "password"
}
```
6. Copiez le nouveau token
7. Cliquez sur **"Authorize"** et collez le token

---

### Étape 2: Voir les Quiz Disponibles

1. Trouvez `GET /api/quizzes/available/student` dans la section **Quizzes**
2. Cliquez sur **"Try it out"**
3. Cliquez sur **"Execute"**
4. Vous verrez les quiz disponibles pour cet étudiant

---

### Étape 3: Démarrer une Tentative

1. Trouvez `POST /api/quizzes/{quizId}/start` dans la section **Tentatives**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID du quiz (par exemple: 1)
4. Cliquez sur **"Execute"**
5. Notez l'ID de la tentative

**Réponse attendue**:
```json
{
  "id": 3,
  "user_id": 4,
  "quiz_id": 1,
  "date_debut": "2025-12-13T09:00:00.000000Z",
  "date_fin": null,
  "score_final": null,
  "est_termine": false
}
```

---

### Étape 4: Soumettre une Tentative

1. Trouvez `POST /api/tentatives/{tentativeId}/submit` dans la section **Tentatives**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID de la tentative
4. Remplissez le corps avec les réponses:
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
5. Cliquez sur **"Execute"**

**Réponse attendue**:
```json
{
  "message": "Quiz submitted successfully",
  "tentative": { ... },
  "score": 4,
  "total_points": 5,
  "percentage": 80.0
}
```

---

### Étape 5: Voir Mes Tentatives

1. Trouvez `GET /api/tentatives/student/my-attempts` dans la section **Tentatives**
2. Cliquez sur **"Try it out"**
3. Cliquez sur **"Execute"**
4. Vous verrez l'historique de vos tentatives

---

### Étape 6: Voir Mon Tableau de Bord

1. Trouvez `GET /api/dashboard/student` dans la section **Statistics**
2. Cliquez sur **"Try it out"**
3. Cliquez sur **"Execute"**
4. Vous verrez vos statistiques personnelles

---

## 📊 Tester les Statistiques (Professeur)

### Étape 1: Login en tant que Professeur

1. Cliquez sur **"Authorize"** 🔒
2. Effacez le token précédent
3. Trouvez `POST /api/auth/login`
4. Remplissez avec:
```json
{
  "email": "prof.math@quiz.fr",
  "password": "password"
}
```
5. Copiez le token
6. Cliquez sur **"Authorize"** et collez le token

---

### Étape 2: Voir les Statistiques d'un Quiz

1. Trouvez `GET /api/quizzes/{quizId}/statistics` dans la section **Statistics**
2. Cliquez sur **"Try it out"**
3. Entrez l'ID du quiz (par exemple: 1)
4. Cliquez sur **"Execute"**
5. Vous verrez les statistiques détaillées

**Réponse attendue**:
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
  "attempts": [ ... ]
}
```

---

### Étape 3: Voir le Tableau de Bord du Professeur

1. Trouvez `GET /api/dashboard/professor` dans la section **Statistics**
2. Cliquez sur **"Try it out"**
3. Cliquez sur **"Execute"**
4. Vous verrez vos statistiques globales

---

## 🔧 Gestion des Modules et Groupes

### Créer un Module

1. Trouvez `POST /api/modules` dans la section **Modules**
2. Cliquez sur **"Try it out"**
3. Remplissez le corps avec:
```json
{
  "nom": "Physique",
  "code": "PHY101"
}
```
4. Cliquez sur **"Execute"**

---

### Créer un Groupe

1. Trouvez `POST /api/groupes` dans la section **Groupes**
2. Cliquez sur **"Try it out"**
3. Remplissez le corps avec:
```json
{
  "nom": "Groupe C",
  "annee_scolaire": "2024-2025"
}
```
4. Cliquez sur **"Execute"**

---

## 💡 Conseils Utiles

1. **Gardez le token actif**: Copiez-le après chaque login
2. **Testez dans l'ordre**: Auth → Quiz → Questions → Réponses → Tentatives
3. **Utilisez les IDs existants**: Les quiz 1 et 2 existent déjà
4. **Vérifiez les rôles**: Les professeurs créent, les étudiants passent les quiz
5. **Lisez les messages d'erreur**: Ils vous aident à comprendre les problèmes

---

## ❌ Erreurs Courantes

### 401 Unauthorized
- **Cause**: Token manquant ou expiré
- **Solution**: Réauthentifiez-vous et collez le nouveau token

### 403 Forbidden
- **Cause**: Vous n'avez pas les permissions
- **Solution**: Utilisez le bon rôle (prof pour créer, étudiant pour passer)

### 404 Not Found
- **Cause**: L'ID n'existe pas
- **Solution**: Vérifiez l'ID dans la liste

### 422 Unprocessable Entity
- **Cause**: Données invalides
- **Solution**: Vérifiez le format des données

---

## ✅ Checklist de Test Complète

- [ ] Login avec professeur
- [ ] Configurer le token dans Swagger
- [ ] Get current user
- [ ] Lister tous les quiz
- [ ] Créer un nouveau quiz
- [ ] Ajouter une question
- [ ] Ajouter des réponses
- [ ] Modifier le quiz
- [ ] Logout
- [ ] Login avec étudiant
- [ ] Voir les quiz disponibles
- [ ] Démarrer une tentative
- [ ] Soumettre la tentative
- [ ] Voir mes tentatives
- [ ] Voir mon tableau de bord
- [ ] Login avec professeur
- [ ] Voir les statistiques du quiz
- [ ] Voir le tableau de bord professeur
- [ ] Tester la création de module
- [ ] Tester la création de groupe

---

## 🎉 Vous êtes Prêt!

Vous pouvez maintenant tester complètement l'API via Swagger UI. Amusez-vous! 🚀
