# 🚀 Démarrage Rapide - Quiz Manager API

## ⚡ En 2 Minutes

### 1. Ouvrir Swagger UI
```
http://localhost:8000/api/documentation
```

### 2. Se Connecter
- Endpoint: `POST /api/auth/login`
- Email: `prof.math@quiz.fr`
- Mot de passe: `password`
- Copier le token reçu

### 3. Configurer l'Authentification
- Cliquer sur le bouton **"Authorize"** 🔒 en haut à droite
- Coller le token
- Cliquer sur "Authorize"

### 4. Tester un Endpoint
- Exemple: `GET /api/quizzes`
- Cliquer sur "Try it out"
- Cliquer sur "Execute"
- Voir la réponse

---

## 📚 Fichiers de Documentation

| Fichier | Description |
|---------|-------------|
| **QUICK_START.md** | Ce fichier - Démarrage rapide |
| **TEST_CREDENTIALS.md** | Identifiants de test et scénarios |
| **TEST_API_EXAMPLES.md** | Exemples de requêtes cURL |
| **SWAGGER_TESTING_GUIDE.md** | Guide complet pour Swagger UI |
| **API_DOCUMENTATION.md** | Documentation complète des endpoints |
| **README_BACKEND.md** | Vue d'ensemble du projet |
| **BACKEND_SUMMARY.md** | Résumé du travail effectué |

---

## 👥 Utilisateurs de Test

### Professeurs
```
prof.math@quiz.fr / password
prof.info@quiz.fr / password
admin@quiz.fr / password
```

### Étudiants
```
etudiant1@quiz.fr / password
etudiant2@quiz.fr / password
etudiant3@quiz.fr / password
```

---

## 🎯 Scénarios de Test Rapides

### Scénario 1: Créer et Passer un Quiz (5 min)
1. Login professeur
2. POST /api/quizzes (créer quiz)
3. POST /api/quizzes/{id}/questions (ajouter question)
4. POST /api/questions/{id}/reponses (ajouter réponses)
5. Logout
6. Login étudiant
7. POST /api/quizzes/{id}/start (démarrer)
8. POST /api/tentatives/{id}/submit (soumettre)
9. Voir le score

### Scénario 2: Voir les Statistiques (3 min)
1. Login professeur
2. GET /api/quizzes/{id}/statistics
3. GET /api/dashboard/professor
4. Voir les résultats

### Scénario 3: Gestion des Modules (2 min)
1. Login admin
2. GET /api/modules (voir les modules)
3. POST /api/modules (créer un module)
4. PUT /api/modules/{id} (modifier)
5. DELETE /api/modules/{id} (supprimer)

---

## 🔗 Endpoints Principaux

### Authentication (4)
```
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/logout
GET    /api/auth/me
```

### Quizzes (7)
```
GET    /api/quizzes
POST   /api/quizzes
GET    /api/quizzes/{id}
PUT    /api/quizzes/{id}
DELETE /api/quizzes/{id}
GET    /api/quizzes/available/student
GET    /api/quizzes/by-professor/{id}
```

### Questions (5)
```
GET    /api/quizzes/{quizId}/questions
POST   /api/quizzes/{quizId}/questions
GET    /api/questions/{id}
PUT    /api/questions/{id}
DELETE /api/questions/{id}
```

### Reponses (5)
```
GET    /api/questions/{questionId}/reponses
POST   /api/questions/{questionId}/reponses
GET    /api/reponses/{id}
PUT    /api/reponses/{id}
DELETE /api/reponses/{id}
```

### Tentatives (6)
```
GET    /api/tentatives
POST   /api/quizzes/{quizId}/start
POST   /api/tentatives/{tentativeId}/submit
GET    /api/tentatives/{id}
GET    /api/tentatives/student/my-attempts
GET    /api/quizzes/{quizId}/attempts
```

### Statistics (5)
```
GET    /api/quizzes/{quizId}/statistics
GET    /api/students/{studentId}/statistics
GET    /api/modules/{moduleId}/statistics
GET    /api/dashboard/professor
GET    /api/dashboard/student
```

### Modules (5)
```
GET    /api/modules
POST   /api/modules
GET    /api/modules/{id}
PUT    /api/modules/{id}
DELETE /api/modules/{id}
```

### Groupes (5)
```
GET    /api/groupes
POST   /api/groupes
GET    /api/groupes/{id}
PUT    /api/groupes/{id}
DELETE /api/groupes/{id}
```

---

## 📊 Données Pré-existantes

### Modules
- ID 1: Mathématiques (MATH101)
- ID 2: Informatique (INFO101)

### Groupes
- ID 1: Groupe A
- ID 2: Groupe B

### Quiz
- ID 1: Quiz Algèbre Linéaire (5 points)
- ID 2: Quiz Programmation Web (4 points)

### Questions
- Q1: Qu'est-ce qu'une matrice ? (2 points)
- Q2: Quel est le déterminant ? (3 points)
- Q3: HTML est un langage de ? (2 points)
- Q4: Quelle balise crée un lien ? (2 points)

---

## 🛠️ Commandes Utiles

### Réinitialiser la Base de Données
```bash
php artisan migrate:fresh --seed
```

### Voir les Logs
```bash
php artisan tail
```

### Générer la Documentation Swagger
```bash
php artisan l5-swagger:generate
```

### Démarrer le Serveur
```bash
php artisan serve
```

---

## 📱 Tester via cURL

### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"prof.math@quiz.fr","password":"password"}'
```

### Lister les Quiz
```bash
curl -X GET http://localhost:8000/api/quizzes \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Créer un Quiz
```bash
curl -X POST http://localhost:8000/api/quizzes \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "titre":"Mon Quiz",
    "description":"Description",
    "duree_minutes":30,
    "module_id":1,
    "groupe_id":1,
    "est_publie":false
  }'
```

---

## ✅ Checklist Rapide

- [ ] Ouvrir Swagger UI
- [ ] Login avec professeur
- [ ] Configurer le token
- [ ] Tester GET /api/quizzes
- [ ] Tester POST /api/quizzes (créer)
- [ ] Tester POST /api/quizzes/{id}/questions
- [ ] Tester POST /api/questions/{id}/reponses
- [ ] Logout
- [ ] Login avec étudiant
- [ ] Tester POST /api/quizzes/{id}/start
- [ ] Tester POST /api/tentatives/{id}/submit
- [ ] Tester GET /api/dashboard/student
- [ ] Login avec professeur
- [ ] Tester GET /api/quizzes/{id}/statistics
- [ ] Tester GET /api/dashboard/professor

---

## 🎓 Prochaines Étapes

1. **Tester tous les endpoints** via Swagger
2. **Créer votre propre quiz** avec vos questions
3. **Passer le quiz** en tant qu'étudiant
4. **Voir les résultats** en tant que professeur
5. **Développer le frontend** (React, Vue, etc.)

---

## 💬 Besoin d'Aide?

- Consultez **SWAGGER_TESTING_GUIDE.md** pour un guide détaillé
- Consultez **TEST_API_EXAMPLES.md** pour des exemples cURL
- Consultez **API_DOCUMENTATION.md** pour la documentation complète
- Consultez **TEST_CREDENTIALS.md** pour les identifiants et scénarios

---

## 🎉 Vous Êtes Prêt!

L'API est complètement fonctionnelle et prête à être testée. Ouvrez Swagger et commencez! 🚀

**URL**: http://localhost:8000/api/documentation
