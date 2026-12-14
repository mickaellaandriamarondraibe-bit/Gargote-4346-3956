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

- [X] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [X] Tri, recherche et filtres fonctionnent côté serveur
- [X] La suppression logique (`deleted_at`) fonctionne
- [X] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [X] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

Dans notre schéma, la colonne de suppression logique s'appelle `supprime_le`. Le niveau 2 a été validé par l'étape 10 de `Flightphp-Avancement-2.md` (scénario de démonstration réalisé, `composer test` réussi).

**Points du niveau 2 encore fragiles à corriger avant de continuer :**

- Le parcours « prendre une commande » n'a pas encore été testé par une personne extérieure au binôme (étape 9 du niveau 2).
- La note de recherche n'était pas terminée : elle a été complétée dans `docs/note-de-recherche.md`.
- La règle des données liées à l'effacement définitif (blocage plutôt que cascade) reste à confirmer avec l'enseignant.

---

## Vue d'ensemble

| # | Étape                                             | Statut   | Date de fin |
| - | -------------------------------------------------- | -------- | ----------- |
| 1 | Mot de passe oublié                               | Terminé | 13/12/2026  |
| 2 | Vérification de l'adresse e-mail                  | Terminé | 14/12/2026  |
| 3 | Journal des actions sensibles                      | Terminé | 13/12/2026  |
| 4 | Historique des changements de statut des commandes | Terminé | 13/12/2026  |
| 5 | Tests de sécurité de la partie 1                 | Terminé | 14/12/2026  |
| 6 | Jalon de la partie 1                               | Terminé | 14/12/2026  |

---

## Étape 1 : Mot de passe oublié

| Fonction                                                   | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Page de demande de réinitialisation                       | [x]  | 13/12/2026 | ETU 2                                    |
| Jeton aléatoire stocké avec une date d'expiration        | [x]  | 13/12/2026 | ETU 2                                    |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x]  | 13/12/2026 | ETU 2                                    |
| Page de saisie du nouveau mot de passe                     | [x]  | 13/12/2026 | ETU 2                                    |
| Jeton à usage unique, invalidé après emploi             | [x]  | 13/12/2026 | ETU 2                                    |
| Message identique que le compte existe ou non              | [x]  | 13/12/2026 | ETU 2                                    |
| Limite du nombre de demandes par adresse ou par période   | [x]  | 13/12/2026 | ETU 2                                    |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 5 minutes. Cette durée courte réduit la fenêtre pendant laquelle un lien intercepté ou divulgué pourrait être utilisé, tout en laissant le temps à l'utilisateur de consulter le message pendant les tests.
- Jeton stocké en clair ou haché, avec la raison : le jeton est généré aléatoirement puis haché en SHA-256 avant son stockage. La base ne conserve donc pas le jeton utilisable directement ; seul le lien envoyé contient le jeton brut.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé par EmailSimulator. Les messages sont ajoutés dans storage/logs/emails.log. Aucun e-mail réel n'est envoyé. Pour la démonstration, le dernier e-mail s'affiche aussi directement sur la page, dans un encadré « Boîte e-mail simulée » avec un bouton « Ouvrir le lien reçu », sans passer par le terminal. Cet encadré n'apparaît que dans le navigateur qui a fait la demande, une seule fois, et seulement si la page est ouverte depuis la machine elle-même (`127.0.0.1`) : afficher ce lien à n'importe quel visiteur permettrait de changer le mot de passe de n'importe quel compte. En production, il faudra un vrai service SMTP ou une boîte de réception de test (par exemple Mailpit).

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton doit expirer pour limiter le temps pendant lequel un lien compromis reste exploitable.
Il doit être à usage unique afin qu'un même lien ne permette pas plusieurs changements de mot de passe.
Le serveur vérifie sa validité et le marque comme utilisé lors de sa consommation.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction                                                              | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Champ de suivi de la vérification (`email_verifie_le`)             | [x]  | 14/12/2026 | ETU 2                                    |
| Lien de vérification envoyé à l'inscription                        | [x]  | 14/12/2026 | ETU 2                                    |
| Renvoi possible du lien avec limitation des demandes                  | [x]  | 14/12/2026 | ETU 2                                    |
| Accès limité tant que l'adresse n'est pas vérifiée                | [x]  | 14/12/2026 | ETU 2                                    |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x]  | 14/12/2026 | ETU 2                                    |
| Ancienne adresse conservée jusqu'à la confirmation                  | [x]  | 14/12/2026 | ETU 2                                    |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Un compte dont l'adresse n'est pas vérifiée est redirigé vers l'écran de vérification avant d'accéder aux fonctions métier protégées. Il peut consulter cet écran, demander un nouvel e-mail de vérification et se déconnecter. Les comptes déjà présents dans la base avant l'activation de la fonctionnalité ont été conservés et marqués comme vérifiés lors de la migration. Pour un changement d'adresse, l'adresse actuelle reste enregistrée tant que le lien envoyé à la nouvelle adresse n'a pas été confirmé.

Détails techniques : le suivi est stocké dans User.email_verifie_le. Les jetons sont conservés dans EmailVerificationToken sous forme hachée, avec une expiration et une consommation unique. L'envoi est simulé par EmailSimulator dans storage/logs/emails.log ; aucun e-mail réel n'est envoyé. La migration database/migration/20261214_email_verification.php a été exécutée avec succès le 14/12/2026.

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
| Enregistrement automatique à chaque changement de statut                       | [X ] | 13/12/2026 | ETU 1                                    |
| Affichage chronologique dans le détail d'une commande                          | [X ] | 13/12/2026 | ETU 1                                    |
| Transitions de statut autorisées définies et contrôlées côté serveur      | [X]  | 13/12/2026 | ETU 1                                    |

**Transitions autorisées (à compléter) :**

| Statut de départ        | Statuts possibles ensuite                                                                                  | Rôle autorisé              |
| ------------------------ | ---------------------------------------------------------------------------------------------------------- | ---------------------------- |
| Brouillon (`draft`)    | Validée (`validated`), seulement si la commande contient au moins un produit ; Annulée (`cancelled`) | Gestionnaire, administrateur |
| Validée (`validated`) | Livrée (`delivered`) ; Annulée (`cancelled`)                                                         | Gestionnaire, administrateur |
| Livrée (`delivered`)  | Aucun (statut final)                                                                                       | —                           |
| Annulée (`cancelled`) | Aucun (statut final)                                                                                       | —                           |

Les transitions sont définies une seule fois dans `CommandeController` (`TRANSITIONS` et `ROLES_STATUT`) et vérifiées côté serveur à chaque demande : un utilisateur reçoit un refus 403, et une transition non prévue est refusée avec le message « Ce changement de statut n’est pas possible. ». Chaque changement accepté ajoute une ligne dans `OrderStatusHistory`.

---

## Étape 5 : Tests de sécurité de la partie 1

| Test                                                   | Résultat attendu                                       | Résultat constaté                                                                                                                                                                                                                                                                                                                               |
| ------------------------------------------------------ | ------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Jeton de réinitialisation expiré                     | Refusé avec un message clair                           | Jeton passé à une date d'expiration dépassée en base : la page du lien et l'envoi du nouveau mot de passe répondent 400 avec « Ce lien est invalide ou a expiré. »                                                                                                                                                                        |
| Jeton de réinitialisation déjà utilisé             | Refusé                                                 | Après un changement réussi (connexion avec le nouveau mot de passe OK), le même lien répond 400 « Ce lien est invalide ou a expiré. »                                                                                                                                                                                                      |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue               | Même page et même message (« Si cette adresse correspond à un compte actif… ») pour `utilisateur@gargote.mg` et `inconnu@gargote.mg` ; aucun e-mail écrit pour l'adresse inconnue                                                                                                                                                      |
| Plusieurs demandes rapprochées                        | Limite appliquée                                       | 5 demandes pour `admin@gargote.mg` : même message à l'écran, mais seulement 3 e-mails écrits dans `emails.log` (limite de 3 par adresse et par heure)                                                                                                                                                                                     |
| Accès au journal avec un compte non administrateur    | Refus (403)                                             | Refus 403 avec le compte utilisateur sur `/admin/journal` et `/admin/utilisateurs`                                                                                                                                                                                                                                                            |
| Changement de statut non autorisé par un utilisateur  | Refus                                                   | Refus 403 quand le compte utilisateur envoie `POST /commandes/2/statut` ; aucune ligne ajoutée dans `OrderStatusHistory`                                                                                                                                                                                                                     |
| Jeton de vérification expiré ou déjà consommé     | Refusé                                                 | Lien expiré : 400 « Ce lien est invalide ou a expiré. » ; lien déjà utilisé une fois : même refus (400)                                                                                                                                                                                                                                   |
| Renvoi du jeton de vérification au-delà de la limite | Refusé / temporisé                                    | Le 3e renvoi dans l'heure (en comptant le lien de l'inscription) affiche « Vous avez atteint la limite de demandes. Réessayez plus tard. » et aucun lien n'est créé                                                                                                                                                                          |
| Accès aux fonctions métier avec e-mail non vérifié | Redirection vers la vérification                       | Compte inscrit non vérifié : `/clients`, `/commandes` et `/profil` redirigent vers `/verification` ; `/tableau-de-bord` reste refusé (403, rôle utilisateur) ; après confirmation, `/clients` et `/profil` répondent 200                                                                                                      |
| Confirmation d'un changement d'adresse                 | Nouvelle adresse activée seulement après confirmation | L'ancienne adresse reste en base et permet de se connecter jusqu'au clic sur le lien ; ensuite la nouvelle la remplace. Adresse déjà prise : refus 400 « Cette adresse e-mail est déjà utilisée. ». Le formulaire « Mon profil » remplaçait l'adresse sans vérification : corrigé, il envoie maintenant le même lien de confirmation |

**Autres tests réalisés :**

- Connexion avec un mauvais mot de passe : une ligne `connexion_echouee` apparaît dans le journal avec l'adresse saisie, sans le mot de passe.
- Changement de rôle sans jeton CSRF : refus 403. L'administrateur ne peut pas changer son propre rôle, et le rôle « visiteur » est refusé.
- Archivage d'un produit : une ligne `suppression_logique` apparaît dans le journal.
- Filtres du journal par action et par date : seules les lignes correspondantes s'affichent, avec un message quand il n'y a aucun résultat.
- Gestionnaire qui valide la commande 3 : une ligne « Brouillon → Validée » s'ajoute dans l'historique et s'affiche dans le détail de la commande.
- Gestionnaire qui annule une commande déjà livrée : refus avec le message « Ce changement de statut n’est pas possible. », et rien n'est ajouté dans l'historique.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

Détail :

- **Branches :** une branche par étape (`feature/etape3-avancement3-1`, `feature/etape4-avancement3-1`, `feature/etape1-avancement3-1`). Le travail d'ETU 2 a été fusionné le 14/12/2026 (commit `3294dc3`), puis corrigé (`9f2ff00`).
- **`README` :** la section « Mot de passe oublié et vérification de l'adresse e-mail » explique l'envoi simulé (fichier `src/storage/logs/emails.log`, commande pour lire le dernier lien), la durée de validité des liens et les limites de demandes.
- **Scripts :** `schema.sql` contient `AuditLog`, `OrderStatusHistory`, `PasswordResetToken`, `PasswordResetRequest`, `EmailVerificationToken` et la colonne `email_verifie_le`. Dans `seed.sql`, les comptes de démonstration sont déjà vérifiés. Une base neuve se crée sans erreur.
- **Démonstration :** les trois fonctions ont été rejouées sur une base neuve le 14/12/2026 : réinitialisation par le lien reçu, inscription puis vérification, et journal où apparaissent la suppression et la restauration d'un client.

**Adresse du dernier commit : `9f2ff00`** (corrections de la vérification de l'e-mail après fusion)

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé                           | Demande faite (résumée)                                                                                                                                                                                                         | Vérification effectuée                                                                                                                                                       | Modifications apportées au résultat                                                                                                                                                                                                                  |
| ------ | ---------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| 3      | Claude Code                              | Écrire le journal ligne par ligne : méthode `Journal::noter()`, connexions échouées, suppressions, changement de rôle, écran `/admin/journal` paginé avec filtres                                                      | Tests avec `curl` sur une copie de la base : 403 pour un utilisateur, lignes ajoutées dans `AuditLog`, filtres                                                            | Rôle « visiteur » retiré de la liste des rôles ; style de la pagination et du formulaire de rôle refait après vérification dans le navigateur                                                                                                  |
| 4      | Claude Code                              | Table `OrderStatusHistory`, enregistrement à chaque changement de statut, affichage dans le détail, rôles autorisés                                                                                                         | Changement de statut accepté puis refusé avec `curl`, contenu de la table vérifié avec `sqlite3`                                                                       | Rôles autorisés regroupés dans une seule constante `ROLES_STATUT`                                                                                                                                                                                 |
| 1-2    | ChatGPT, puis Claude Code pour les tests | Mettre en place la réinitialisation du mot de passe et la vérification de l'adresse e-mail : génération et validation des jetons, stockage haché, expiration, limitation des demandes, envoi simulé et restriction d'accès | Tests avec `curl` sur une base recréée de zéro : jeton expiré, jeton réutilisé, adresse inconnue, limite de demandes, accès avant vérification, changement d'adresse | Table `PasswordResetRequest` ajoutée à `schema.sql` (elle n'existait que dans une migration) ; comptes de démonstration marqués vérifiés dans `seed.sql` ; formulaire « Mon profil » branché sur la confirmation de la nouvelle adresse |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Pour retirer le rôle « visiteur » de la liste, l'IA a écrit `'visiteur'` entre apostrophes à l'intérieur d'une chaîne PHP déjà entre apostrophes. Le fichier ne se chargeait plus et la page renvoyait une erreur 500. Repéré dans le journal du serveur (« Parse error »), corrigé en échappant les apostrophes (`\'visiteur\'`), puis vérifié avec `php -l`.

---

## Journal de séance

Une ligne par séance de travail.

| Date       | Durée | Réalisé                                                                                                                                                               | Reste à faire                                                                                                                                                                          | Blocages                                                                                                                                                                                           |
| ---------- | ------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 13/12/2026 | 2h     | Mise au point du mot de passe oublié : correction du simulateur, création de PasswordResetToken, test depuis le navigateur, contrôle du journal et du token en base. | Implémenter la vérification d'adresse e-mail ; compléter les tests d'expiration et de réutilisation du token ; améliorer la consultation des e-mails simulés (interface de test). | Au départ, table PasswordResetToken absente de la base et erreur 500 ; compteur de demandes déjà au seuil ; lien de test fictif renvoyant une 404. Problèmes identifiés et corrigés/isolés. |
| 13/12/2026 | Séance | ETU 1 : étapes 3 et 4 (table `AuditLog`, connexions échouées, suppressions, changement de rôle appliqué sans reconnexion, écran `/admin/journal` paginé avec filtres ; table `OrderStatusHistory`, transitions de statut contrôlées, historique dans le détail) | Fusion de la partie d'ETU 2 ; tests de sécurité de l'étape 5 | Apostrophes mal échappées dans une chaîne PHP (erreur 500, corrigée) |
| 14/12/2026 | Séance | ETU 2 : vérification de l'adresse e-mail (jetons, renvoi limité, accès limité, changement d'adresse). Puis fusion dans la branche de travail, trois corrections sur base neuve, tests de sécurité de l'étape 5 avec `curl` | Test extérieur au binôme | Conflit de fusion dans `schema.sql` ; table `PasswordResetRequest` absente d'une base neuve (corrigé) |

---

## Répartition du travail pour la partie 1

| Membre           | Principales contributions                                                                                                                      |
| ---------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| Membre 1 (ETU 1) | Étapes 3 et 4 : journal des actions sensibles (`AuditLog`, `/admin/journal`, changement de rôle) et historique des statuts des commandes |
| Membre 2 (ETU 2) | Étapes 1 et 2 : mot de passe oublié et vérification de l'adresse e-mail, avec l'envoi simulé des e-mails                                   |

---

## Bilan de la partie 1

**Points réussis :**
- **Jetons :** les jetons de réinitialisation et de vérification sont aléatoires, stockés hachés, avec une date d'expiration, et ne servent qu'une fois.
- **Message neutre :** il est le même que l'adresse existe ou non, et le nombre de demandes est limité.
- **Journal :** il enregistre les actions sensibles sans jamais écrire de mot de passe ni de jeton.
- **Statuts :** les transitions de statut sont contrôlées côté serveur et historisées.
- **Tests :** tous les tests de sécurité de l'étape 5 ont un résultat constaté.

**Difficultés principales :**
- **Fusion tardive :** la partie d'ETU 2 est restée longtemps sur une branche à part. À la fusion, il a fallu résoudre un conflit dans `schema.sql`.
- **Problèmes vus seulement sur une base neuve :** une table n'existait que dans une migration, les comptes de démonstration n'étaient pas vérifiés, et le profil changeait l'adresse sans confirmation.
- **Fichier de suivi :** une mise en forme de tableaux cassée a dû être réparée.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** un lien envoyé par e-mail est comme une clé : quelqu'un d'autre peut le voir (boîte partagée, message transféré). C'est pour ça qu'il expire vite, qu'il ne sert qu'une fois, et que la base n'en garde qu'une empreinte (hachage) : même si la base fuit, on ne peut pas reconstruire le lien. Le message « si cette adresse correspond à un compte… », identique dans tous les cas, empêche aussi de deviner quelles adresses ont un compte.

**Points à reprendre avec l'enseignant :**
- la durée de validité choisie pour le lien de réinitialisation (5 minutes) est-elle trop courte pour un vrai usage ?
- faut-il un envoi réel des e-mails pour la démonstration ?
- quelle règle d'accès appliquer avant la vérification de l'adresse (tout bloquer sauf `/verification`, comme aujourd'hui, ou laisser la consultation) ?
