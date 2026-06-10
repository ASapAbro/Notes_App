# Notes App

Application web de prise de notes réalisée avec Symfony 8.1 dans le cadre d'un exercice scolaire.

## Fonctionnalités

- Création de compte et connexion
- Créer, modifier et supprimer des notes
- Notes publiques visibles par tous, notes privées protégées par un mot de passe
- Lier des notes entre elles
- Profil utilisateur avec liste de ses notes

## Stack technique

- PHP 8.4 / Symfony 8.1
- MySQL 8
- Twig pour les templates
- Doctrine ORM
- Docker / Docker Compose

## Installation

### Avec Docker

```bash
docker compose up -d
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
```

L'application est accessible sur [http://localhost:8000](http://localhost:8000).

### En local

**Prérequis** : PHP 8.4, Composer, MySQL

```bash
composer install
cp .env.example .env
# Modifier DATABASE_URL dans .env selon votre config MySQL
php bin/console doctrine:migrations:migrate --no-interaction
php -S localhost:8000 -t public/
```

## Structure du projet

```
src/
├── Controller/   # Logique des pages
├── Entity/       # Modèles de données (User, Note)
├── Form/         # Formulaires Symfony
└── Repository/   # Requêtes base de données
templates/        # Vues Twig
migrations/       # Historique des modifications BDD
```

## Pages

| URL | Description | Accès |
|-----|-------------|-------|
| `/` | Liste des notes publiques | Tous |
| `/register` | Création de compte | Non connecté |
| `/login` | Connexion | Non connecté |
| `/profile` | Mon profil + mes notes | Connecté |
| `/profile/edit` | Modifier mon profil | Connecté |
| `/note/new` | Créer une note | Connecté |
| `/note/{id}` | Voir une note | Tous |
| `/note/{id}/edit` | Modifier une note | Auteur |
| `/note/{id}/delete` | Supprimer une note | Auteur |
