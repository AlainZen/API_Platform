# 📘 Documentation — Projet API Platform Symfony (IIM)

## 1. Présentation
API REST sécurisée pour la gestion de devoirs et leur évaluation dans un contexte pédagogique.

Fonctionnalités principales :
- Gestion des utilisateurs (professeurs et élèves)
- Création et gestion des devoirs (Assignments)
- Grilles d’évaluation (EvaluationTemplate)
- Association de médias (ressources pédagogiques)
- Authentification sécurisée (JWT + Refresh Token)

Contrainte pédagogiques respectées :
- Architecture REST
- Relations entités (OneToMany, ManyToOne)
- Sécurisation par tokens
- Conteneurisation (Docker) et API Platform

---

## 2. Stack technique
- Symfony
- API Platform
- Docker & Docker Compose
- Caddy
- Doctrine ORM
- LexikJWTAuthenticationBundle
- GesdinetJWTRefreshTokenBundle
- SGBD : MySQL / PostgreSQL

---

## 3. Modélisation des entités

### 👤 User
- Rôle : `ROLE_ADMIN` → professeur, `ROLE_USER` → élève
- Un utilisateur peut créer plusieurs devoirs
- Relation : OneToMany → Assignment

### 📚 Assignment (Devoir)
- Champs : title, description, deadline, teacher, media (optionnel), evaluationTemplate
- Relations :
    - ManyToOne → User (teacher)
    - ManyToOne → Media
    - ManyToOne → EvaluationTemplate

### 📝 EvaluationTemplate (Grille d’évaluation)
- Sert à noter un devoir
- Relation : OneToMany → Assignment

### 🖼 Media
- Ressource visuelle (image ou support pédagogique)
- Immutable (pas de suppression/modification pour garantir la cohérence)

---

## 4. Sécurité et authentification
- Auth : JWT + Refresh Token
- Endpoints publics :
    - `POST /api/auth`
    - `POST /api/token/refresh`
    - `/api` (Swagger)
    - `/api/docs`
- Toutes les autres routes nécessitent un token valide

Exemple — Login (POST /api/auth)
```json
{
    "email": "admin@example.com",
    "password": "adminpass"
}
```
Réponse :
```json
{
    "token": "...",
    "refresh_token": "..."
}
```

Refresh token (POST /api/token/refresh)
```json
{
    "refresh_token": "..."
}
```

---

## 5. Accès à Swagger
URL : `http://localhost/api`  
Le bouton "Authorize" permet d’injecter le JWT :
```
Bearer VOTRE_TOKEN
```

---

## 6. Requêtes de test (exemples)

Création d’un devoir — POST /api/assignments  
Headers : `Authorization: Bearer TOKEN`, `Content-Type: application/ld+json`
```json
{
    "title": "Projet Symfony",
    "description": "Créer une API sécurisée",
    "deadline": "2025-01-10",
    "teacher": "/api/users/1",
    "evaluationTemplate": "/api/evaluation_templates/1"
}
```

Récupérer les devoirs — GET /api/assignments

Création d’une grille — POST /api/evaluation_templates
```json
{
    "title": "Grille Backend",
    "description": "Évaluation technique du devoir"
}
```

Upload média — POST /api/media
```json
{
    "url": "/uploads/media/ressource.png",
    "alt": "Support du devoir"
}
```

---

## 7. Justification technique
- Modèle orienté métier : professeur → devoir → grille d’évaluation (+ média)
- Relations optimisées pour API Platform (chargement efficace)
- JWT pour contrôle d’accès selon rôle
- Conteneurisation pour reproductibilité et déploiement

---

## 8. Commandes utiles
```bash
docker-compose up -d --build
docker-compose exec php bash

php bin/console doctrine:schema:update --force
php bin/console doctrine:fixtures:load -n
php bin/console cache:clear
```

---

## 9. Conclusion
API REST sécurisée, documentée et structurée autour d’un modèle métier cohérent. Prête pour évaluation et test via Swagger ou Postman.