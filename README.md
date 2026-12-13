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

A faire: 
on est dans l'avancement 3-1

etape 1: mot de passe oublie:
ce que j'ai deja fait:
    - j'ai deja fait le lien "Mot de passe oublie?" dans la page connexion et j'a deja creer la page reset.php 
ce que tu dois faire: 
    - corrige la page reset.php 
    - le message doit etre le meme que le compte existe ou non
    - un jeton aleatoire, stocke hache dans une nouvelle table, avec une date d'expiration(par exemple 5 min max)
    - un lien envoye par e-mail dans un fichier .log. Les fichier .log sont deja exclus de Git
    - une page pour saisir le nouveua mot de passe. Le jeton ne sert qu'une fois: il est invalide apres usage
    - une limite de demandes, par exemple 3 par adresse et par heure

etape 2: verification de l'adresse e-mail:
ce que j'ai deja fait:
    - colonne email_verifie_le dans User
ce que tu dois faire:
    - un lien de verification envoye a l'inscription et un bouton pour le renvoyer
    - un acces limite tant que l'adresse n'est pas verifiee. Choisir les fonctions tres minimes, le reste tu bloque et tu justifie pourquoi seuls les fonctions minimes sont les seules qui ne sont pas bloquees. ecrit les justifications dans le suivi Flight-Avancement3-1.md
    -pour un changement d'adresse dans le profil: la nouvelle adresse doit etre confirmeee par le lien avant de remplacer l'ancienne, et l'ancienne reste en attendant

etape 5 : fait les testes
etape 6: ajoute une section qui explique comment l'envoi des e mails est simule: dans quel fichier lire les liens  