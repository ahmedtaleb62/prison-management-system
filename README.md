# Système de gestion pénitentiaire

Application web de gestion administrative des dossiers, intervenants et cellules, développée avec Laravel.

## Fonctionnalités
- Gestion des dossiers des détenus, officiers, avocats et médecins.
- Gestion des cellules, visites et demandes de visite.
- Tableau de bord administratif, rapports et impression des dossiers.
- Espaces d’authentification pour administrateurs et utilisateurs.

## Technologies
PHP 8.1+ · Laravel 10 · MySQL · Blade · Dompdf.

## Installation locale

Prérequis : PHP, Composer, Node.js/npm et MySQL.

```bash
git clone https://github.com/ahmedtaleb62/prison-management-system.git
cd prison-management-system
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
```

Configurer une base MySQL de développement dans `.env`, examiner les migrations puis exécuter :

```bash
php artisan migrate
php artisan serve
```

## Structure
- `app/` : modèles et contrôleurs.
- `routes/` : routes web.
- `resources/` : vues et ressources frontend.
- `database/` : migrations et données de développement.

Projet de démonstration : utiliser exclusivement des données fictives et vérifier les autorisations avant tout déploiement.
