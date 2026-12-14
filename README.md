# Gargote-4346-3956

Application web de gestion d’une gargote, construite avec FlightPHP, PHP et SQLite. Elle couvre les niveaux 1 à 3 du cahier des charges : authentification par rôle, clients, produits, commandes, tableau de bord, profil, mot de passe oublié, vérification de l’adresse e-mail, journal des actions, historique des commandes, corbeille, préférences (langue et notifications) et gestion de la perte de connexion.

## Prérequis

- PHP 8.1 ou plus récent ;
- extensions PHP `pdo` et `pdo_sqlite` (et `curl` pour `composer test:parcours`) ;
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

Après une mise à jour du dépôt qui modifie `schema.sql`, relancez cette commande pour recréer la base. C’est le cas au niveau 3 : colonne `email_verifie_le` et tables `PasswordResetToken`, `PasswordResetRequest`, `EmailVerificationToken`, `AuditLog`, `OrderStatusHistory` et `UserPreference`. Attention : les données saisies à la main sont alors effacées.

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

Les trois adresses sont déjà vérifiées. Le gestionnaire a choisi l’anglais et l’utilisateur a coupé les notifications (voir « Préférences »).

## Droits actuellement appliqués

- Un visiteur peut consulter l’accueil, s’inscrire et se connecter.
- Un utilisateur connecté peut consulter, créer et modifier les clients.
- Un gestionnaire ou administrateur peut aussi supprimer un client.
- Seul un gestionnaire ou un administrateur peut changer le statut d’une commande.
- Seul l’administrateur accède à l’administration (lien « Administration » du menu) : journal des actions et changement des rôles.

Les formulaires qui modifient des données et la déconnexion sont protégés par un jeton CSRF. Tant que son adresse n’est pas vérifiée, un compte est renvoyé vers `/verification`. Les droits de chaque écran sont contrôlés automatiquement par `composer test:parcours`.

## Journal des actions et historique des commandes

Ces écrans sont réservés au compte `admin@gargote.mg`. Un autre compte reçoit un refus (403).

- `/admin/journal` : actions sensibles enregistrées dans la table `AuditLog`, 20 par page, avec des filtres par action, par utilisateur et par date.
- `/admin/utilisateurs` : changement du rôle d’un compte. L’administrateur ne peut pas changer son propre rôle.

Actions enregistrées dans le journal : connexion échouée (`connexion_echouee`), suppression logique (`suppression_logique`), suppression définitive (`suppression_definitive`), changement de rôle (`changement_role`) et annulation de commande (`annulation_commande`). Aucun mot de passe ni jeton n’y est écrit.

Chaque changement de statut d’une commande est enregistré dans la table `OrderStatusHistory`. L’historique s’affiche, du plus ancien au plus récent, en bas du détail de la commande (`/commandes/{id}`).

Pour essayer : se connecter avec un mauvais mot de passe, puis se connecter avec `admin@gargote.mg` et ouvrir **Administration** : la connexion échouée apparaît dans le journal.

## Mot de passe oublié et vérification de l’adresse e-mail

**Les e-mails ne sont pas envoyés réellement : ils sont simulés.** Aucun identifiant de messagerie n’est nécessaire.

- **Sur la page :** quand l’application est ouverte depuis la machine qui la fait tourner (`http://127.0.0.1:8000` ou `http://localhost:8000`), l’e-mail qui vient d’être envoyé s’affiche juste sous le menu, dans un encadré « Boîte e-mail simulée », avec un bouton « Ouvrir le lien reçu ». Il s’affiche une seule fois, et seulement dans le navigateur qui a fait la demande.
- **Dans un fichier :** chaque message (destinataire, sujet, lien) est aussi ajouté à la fin de `src/storage/logs/emails.log`, qui n’est pas versionné. Depuis le dossier `src` : `tail -n 4 storage/logs/emails.log`.

L’encadré n’apparaît jamais pour un visiteur venant d’une autre machine, car le lien permet de changer le mot de passe du compte. Pour le couper aussi en local : `GARGOTE_EMAILS_VISIBLES=0 php -S 127.0.0.1:8000 -t public public/router.php`.

- **Mot de passe oublié :** lien « Mot de passe oublié » sur la page de connexion (`/reset`). Le message affiché est le même que l’adresse existe ou non. Le lien est valable 5 minutes et ne sert qu’une fois. 3 demandes au plus par adresse et par heure.
- **Vérification de l’adresse :** un lien est envoyé à l’inscription. Tant qu’il n’a pas été suivi, le compte ne voit que `/verification`, où il peut renvoyer le lien (3 fois par heure). Le lien est valable 30 minutes et ne sert qu’une fois.
- **Changement d’adresse** (Mon profil ou `/verification`) : la nouvelle adresse reçoit un lien. L’ancienne reste utilisée jusqu’à la confirmation.

Les jetons sont stockés hachés (SHA-256) : la base ne contient jamais le lien utilisable.

## Préférences (langue et notifications)

Dans **Mon profil**, chaque compte choisit la langue de l’interface (français ou anglais) et active ou coupe les notifications. Les préférences sont enregistrées dans la table `UserPreference`, donc on les retrouve depuis n’importe quel navigateur. Sans préférence enregistrée, l’application est en français avec les notifications actives.

- Les textes traduits sont dans `app/lang/fr.php` et `app/lang/en.php` (une clé = un texte). Dans les vues, on écrit `t('clé')`.
- Les notifications s’affichent sous le menu : stock bas et commandes en retard pour le gestionnaire et l’administrateur, commandes en retard de l’utilisateur pour un compte utilisateur.

Comptes de démonstration : le gestionnaire est en anglais, l’utilisateur a coupé les notifications, l’administrateur garde les valeurs par défaut.


## Vérifications

```sh
composer test
```

Ce test recrée la base en mémoire, vérifie son intégrité, les données de démonstration et la protection CSRF.

```sh
composer test:parcours
```

Ce second test lance le serveur PHP sur une base temporaire (la base de travail n’est pas touchée) et vérifie plus de 100 cas à travers HTTP :
- le code reçu par chaque rôle sur chaque écran (200, 403, 404 ou renvoi vers la connexion) ;
- le refus des formulaires sans jeton CSRF et des actions interdites ;
- le message neutre du mot de passe oublié ;
- les préférences retrouvées depuis un autre navigateur.

Pour vérifier manuellement la syntaxe d’un fichier PHP :

```sh
php -l app/routes.php
```

## Fonctions non terminées et limites connues

| Fonction | État |
| --- | --- |
| Envoi réel des e-mails | Non fait : envoi simulé dans `storage/logs/emails.log`. Il faudrait un service SMTP, ou une boîte de test comme Mailpit, avec des identifiants placés hors du dépôt. |
| Traduction anglaise | Partielle : menu, notifications, titres des listes et du tableau de bord, et page Mon profil. Le contenu du tableau de bord, les formulaires, les fiches détaillées, les pages de connexion et d’inscription et les pages d’erreur restent en français. |
| Notifications | Affichées dans l’application seulement (bandeau sous le menu), pas par e-mail. |
| Test du parcours par une personne extérieure au binôme | Non fait (prévu au niveau 2). |
| Vidage de la corbeille | Manuel seulement, par l’administrateur (choix expliqué dans le suivi du niveau 3). |
| Mise à jour d’une base existante | Pas de système de migrations complet : il faut recréer la base avec `php database/init.php --force`. |

## Organisation principale

- `src/app/controllers/` : traitement des requêtes ;
- `src/app/repositories/` : accès aux données et requêtes PDO ;
- `src/app/views/` : pages HTML et composants partagés ;
- `src/database/` : schéma, données de démonstration et initialisation ;
- `src/public/` : point d’entrée, CSS, JavaScript et images ;
- `src/app/lang/` : textes traduits (français, anglais) ;
- `src/tests/` : tests (`composer test`, `composer test:parcours`) ;
- `docs/` : charte graphique, maquettes et [note de recherche](docs/note-de-recherche.md).
