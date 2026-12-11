# Gargote-4346-3956

Application web de gestion d’une gargote, construite avec FlightPHP, PHP et SQLite. Elle propose actuellement l’authentification par rôle et la gestion complète des clients.

## Prérequis

- PHP 8.1 ou plus récent ;
- extensions PHP `pdo` et `pdo_sqlite` ;
- Composer.

## Installation

Depuis la racine du dépôt :

```sh
cd src
composer install
composer database:init
```

La commande d’initialisation refuse d’écraser une base existante. Pour recréer volontairement la base depuis `schema.sql` et `seed.sql` :

```sh
php database/init.php --force
```

La base `database/data.sqlite` est locale et n’est pas versionnée.

## Lancer l’application

Depuis le dossier `src` :

```sh
php -S 127.0.0.1:8000 -t public public/router.php
```

Ouvrir ensuite [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Comptes de démonstration

Le mot de passe commun est `Gargote123!`.

| Rôle          | Adresse e-mail             |
| -------------- | -------------------------- |
| Utilisateur    | `utilisateur@gargote.mg` |
| Gestionnaire   | gestionnaire@gargote.mg    |
| Administrateur | admin@gargote.mg           |

## Droits actuellement appliqués

- Un visiteur peut consulter l’accueil, s’inscrire et se connecter.
- Un utilisateur connecté peut consulter, créer et modifier les clients.
- Un gestionnaire ou administrateur peut aussi supprimer un client.

Les formulaires qui modifient des données et la déconnexion sont protégés par un jeton CSRF.

## Vérifications

```sh
composer test
```

Ce test recrée la base en mémoire, vérifie son intégrité, les données de démonstration et la protection CSRF. Pour vérifier manuellement la syntaxe d’un fichier PHP :

```sh
php -l app/routes.php
```

## Organisation principale

- `src/app/controllers/` : traitement des requêtes ;
- `src/app/models/` et `src/app/repositories/` : accès aux données ;
- `src/app/views/` : pages HTML et composants partagés ;
- `src/database/` : schéma, données de démonstration et initialisation ;
- `src/public/` : point d’entrée, CSS, JavaScript et images.
