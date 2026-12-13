# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ                                       | Valeur                                                              |
| ------------------------------------------- | ------------------------------------------------------------------- |
| Membre 1 (user git)                         | Mickaella                                                           |
| ETU 1 (numéro étudiant du membre 1)       | ETU004346                                                           |
| Membre 2 (user git)                         | BollyOlf                                                            |
| ETU 2 (numéro étudiant du membre 2)       | ETU003956                                                           |
| Contexte choisi (gargote, papeterie, autre) | Gargote                                                             |
| Nom du projet                               | Gargote-4346-3956                                                   |
| Adresse du dépôt Git                      | https://github.com/mickaellaandriamarondraibe-bit/Gargote-4346-3956 |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [ ] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [ ] Tri, recherche et filtres fonctionnent côté serveur
- [ ] La suppression logique (`deleted_at`) fonctionne
- [ ] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [ ] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape                                             | Statut   | Date de fin |
| - | -------------------------------------------------- | -------- | ----------- |
| 1 | Mot de passe oublié                               | À faire | …          |
| 2 | Vérification de l'adresse e-mail                  | À faire | …          |
| 3 | Journal des actions sensibles                      | À faire | …          |
| 4 | Historique des changements de statut des commandes | À faire | …          |
| 5 | Tests de sécurité de la partie 1                 | À faire | …          |
| 6 | Jalon de la partie 1                               | À faire | …          |

---

## Étape 1 : Mot de passe oublié

| Fonction                                                   | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------- | ---- | ---- | ---------------------------------------- |
| Page de demande de réinitialisation                       | [ ]  | …   | …                                       |
| Jeton aléatoire stocké avec une date d'expiration        | [ ]  | …   | …                                       |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [ ]  | …   | …                                       |
| Page de saisie du nouveau mot de passe                     | [ ]  | …   | …                                       |
| Jeton à usage unique, invalidé après emploi             | [ ]  | …   | …                                       |
| Message identique que le compte existe ou non              | [ ]  | …   | …                                       |
| Limite du nombre de demandes par adresse ou par période   | [ ]  | …   | …                                       |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : …
- Jeton stocké en clair ou haché, avec la raison : …
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : …

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

…

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction                                                               | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------------------- | ---- | ---- | ---------------------------------------- |
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [ ]  | …   | …                                       |
| Lien de vérification envoyé à l'inscription                         | [ ]  | …   | …                                       |
| Renvoi possible du lien                                                | [ ]  | …   | …                                       |
| Accès limité tant que l'adresse n'est pas vérifiée                 | [ ]  | …   | …                                       |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement  | [ ]  | …   | …                                       |
| Ancienne adresse conservée jusqu'à la confirmation                   | [ ]  | …   | …                                       |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

…

---

## Étape 3 : Journal des actions sensibles

| Fonction                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ----------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Table `AuditLog` ajoutée au schéma                                  | [ X] | 13/12/2026 | ETU 1                                    |
| Connexions échouées enregistrées                                     | [X ] | 13/12/2026 | ETU 1                                    |
| Suppressions (logiques et définitives) enregistrées                   | [ X] | 13/12/2026 | ETU 1                                    |
| Changements de rôle enregistrés                                       | [ X] | 13/12/2026 | ETU 1                                    |
| Écran `/admin/journal` réservé à l'administrateur                 | [ X] | 13/12/2026 | ETU 1                                    |
| Liste paginée avec filtre par action, utilisateur et date              | [ X] | 13/12/2026 | ETU 1                                    |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [X ] | 13/12/2026 | ETU 1                                    |

**Liste des actions journalisées et justification de chacune :**

| Action                     | Raison de la journaliser                                                                                 |
| -------------------------- | -------------------------------------------------------------------------------------------------------- |
| `connexion_echouee`      | Repérer les tentatives pour deviner un mot de passe (on garde l'adresse saisie, jamais le mot de passe) |
| `suppression_logique`    | Savoir qui a retiré un client, un produit, une catégorie ou un ingrédient des listes                  |
| `suppression_definitive` | Action irréversible réservée à l'administrateur : il faut garder une trace de ce qui a été effacé |
| `changement_role`        | Un rôle donne des droits : on note qui a changé quel compte, avec l'ancien et le nouveau rôle         |
| `annulation_commande`    | Une commande annulée change le chiffre d'affaires : on garde qui l'a annulée                           |

Toutes les écritures passent par une seule méthode, `Journal::noter()` (`app/repositories/Journal.php`). Les mots de passe et les jetons ne sont jamais passés à cette méthode.

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction                                                                        | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [ X] | 13/12/2026 | ETU 1                                    |
| Enregistrement automatique à chaque changement de statut                       | [X ] | 13/12/2026 | ETU 1                                   |
| Affichage chronologique dans le détail d'une commande                          | [ ]  | …         | …                                       |
| Transitions de statut autorisées définies et contrôlées côté serveur      | [ ]  | …         | …                                       |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
| ----------------- | ------------------------- | --------------- |
| Brouillon (`draft`) | Validée (`validated`), seulement si la commande contient au moins un produit ; Annulée (`cancelled`) | Gestionnaire, administrateur |
| Validée (`validated`) | Livrée (`delivered`) ; Annulée (`cancelled`) | Gestionnaire, administrateur |
| Livrée (`delivered`) | Aucun (statut final) | — |
| Annulée (`cancelled`) | Aucun (statut final) | — |

Les transitions sont définies une seule fois dans `CommandeController` (`TRANSITIONS` et `ROLES_STATUT`) et vérifiées côté serveur à chaque demande : un utilisateur reçoit un refus 403, et une transition non prévue est refusée avec le message « Ce changement de statut n’est pas possible. ». Chaque changement accepté ajoute une ligne dans `OrderStatusHistory`.

---

## Étape 5 : Tests de sécurité de la partie 1

| Test                                                   | Résultat attendu                         | Résultat constaté |
| ------------------------------------------------------ | ----------------------------------------- | ------------------- |
| Jeton de réinitialisation expiré                     | Refusé avec un message clair             | …                  |
| Jeton de réinitialisation déjà utilisé             | Refusé                                   | …                  |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | …                  |
| Plusieurs demandes rapprochées                        | Limite appliquée                         | …                  |
| Accès au journal avec un compte non administrateur    | Refus (403)                               | …                  |
| Changement de statut non autorisé par un utilisateur  | Refus                                     | …                  |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
| ------ | -------------- | ------------------------- | ------------------------ | ------------------------------------- |
| …     | …             | …                        | …                       | …                                    |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ------ | --------- | -------------- | -------- |
| …   | …     | …        | …             | …       |

---

## Répartition du travail pour la partie 1

| Membre           | Principales contributions                                                                                                                                                                     |
| ---------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Membre 1 (ETU 1) | Étapes 3 et 4 : journal des actions sensibles (`AuditLog`, `/admin/journal`, changement de rôle) et historique des statuts des commandes (voir `docs/repartition-niveau3-partie1.md`) |
| Membre 2 (ETU 2) | Étapes 1 et 2 : mot de passe oublié et vérification de l'adresse e-mail, avec l'envoi simulé des e-mails (voir `docs/repartition-niveau3-partie1.md`)                                   |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
