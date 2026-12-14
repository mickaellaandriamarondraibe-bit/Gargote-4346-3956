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

Après une mise à jour du dépôt qui modifie `schema.sql` (par exemple l’ajout de la table `OrderStatusHistory` au niveau 3), relancez cette commande pour recréer la base. Attention : les données saisies à la main sont alors effacées.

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
- Seul un gestionnaire ou un administrateur peut changer le statut d’une commande.
- Seul l’administrateur accède à l’administration (lien « Administration » du menu) : journal des actions et changement des rôles.

Les formulaires qui modifient des données et la déconnexion sont protégés par un jeton CSRF.

## Journal des actions et historique des commandes

Ces écrans sont réservés au compte `admin@gargote.mg`. Un autre compte reçoit un refus (403).

- `/admin/journal` : actions sensibles enregistrées dans la table `AuditLog`, 20 par page, avec des filtres par action, par utilisateur et par date.
- `/admin/utilisateurs` : changement du rôle d’un compte. L’administrateur ne peut pas changer son propre rôle.

Actions enregistrées dans le journal : connexion échouée (`connexion_echouee`), suppression logique (`suppression_logique`), suppression définitive (`suppression_definitive`), changement de rôle (`changement_role`) et annulation de commande (`annulation_commande`). Aucun mot de passe ni jeton n’y est écrit.

Chaque changement de statut d’une commande est enregistré dans la table `OrderStatusHistory`. L’historique s’affiche, du plus ancien au plus récent, en bas du détail de la commande (`/commandes/{id}`).

Pour essayer : se connecter avec un mauvais mot de passe, puis se connecter avec `admin@gargote.mg` et ouvrir **Administration** : la connexion échouée apparaît dans le journal.

## Préférences (langue et notifications)

Dans **Mon profil**, chaque compte choisit la langue de l’interface (français ou anglais) et active ou coupe les notifications. Les préférences sont enregistrées dans la table `UserPreference`, donc on les retrouve depuis n’importe quel navigateur. Sans préférence enregistrée, l’application est en français avec les notifications actives.

- Les textes traduits sont dans `app/lang/fr.php` et `app/lang/en.php` (une clé = un texte). Dans les vues, on écrit `t('clé')`.
- Les notifications s’affichent sous le menu : stock bas et commandes en retard pour le gestionnaire et l’administrateur, commandes en retard de l’utilisateur pour un compte utilisateur.

Comptes de démonstration : le gestionnaire est en anglais, l’utilisateur a coupé les notifications, l’administrateur garde les valeurs par défaut.

Base déjà créée avant cette fonction : ajouter la table sans tout recréer avec
`sqlite3 database/data.sqlite < <(sed -n '/CREATE TABLE "UserPreference"/,/^);/p' database/schema.sql)`, ou recréer la base avec `php database/init.php --force`.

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
- `src/app/repositories/` : accès aux données et requêtes PDO ;
- `src/app/views/` : pages HTML et composants partagés ;
- `src/database/` : schéma, données de démonstration et initialisation ;
- `src/public/` : point d’entrée, CSS, JavaScript et images.
