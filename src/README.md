# Projet FlightPHP + SQLite — niveau 1

Application de gestion réalisée en binôme avec FlightPHP (architecture MVC) et SQLite.

## Prérequis
- PHP 8.1 ou plus, avec l'extension `pdo_sqlite` (vérifier avec `php -m`)
- Composer

## Installation
Depuis le dossier `flightphp-1` :

```bash
composer install
```

## Lancement
```bash
php -S localhost:8000 -t public public/router.php
```

Puis ouvrir http://localhost:8000 dans le navigateur.

La base `database/data.sqlite` est créée automatiquement au premier lancement
à partir de `database/schema.sql`. Pour repartir de zéro, supprimer `data.sqlite`
et relancer le serveur.

## Organisation du code
| Dossier / fichier | Rôle |
|---|---|
| `public/index.php` | Point d'entrée : toutes les requêtes passent par lui |
| `public/router.php` | Routeur pour `php -S` : sert les fichiers CSS/JS, envoie le reste à Flight |
| `app/bootstrap.php` | Connexion PDO SQLite (`Flight::db()`), création des tables, page 404 |
| `app/config.php` | Chemin de la base de données |
| `app/routes.php` | Liste des routes (adresse → contrôleur) |
| `app/controllers/` | Reçoivent la requête et choisissent la réponse |
| `app/repositories/` | Requêtes SQL |
| `app/views/` | Pages HTML |
| `database/schema.sql` | Création des tables et données de départ |

## Routes actuelles (exemple du squelette)
- `GET /` : page d'accueil
- `GET /api/formations` : liste des formations (JSON)
- `GET /api/formations/@id` : détail d'une formation (JSON, 404 si inexistante)
