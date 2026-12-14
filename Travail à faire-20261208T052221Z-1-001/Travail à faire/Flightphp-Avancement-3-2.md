# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ                                       | Valeur                                                              |
| ------------------------------------------- | ------------------------------------------------------------------- |
| Membre 1 (nom, prénom)                     | ANDRIAMARONDRAIBE Mickaella Sambatra                                |
| ETU 1 (numéro étudiant du membre 1)       | ETU004346                                                           |
| Membre 2 (nom, prénom)                     | ANDRIAMIARAMANANA Florencia Agnes Dalilah                           |
| ETU 2 (numéro étudiant du membre 2)       | ETU003956                                                           |
| Contexte choisi (gargote, papeterie, autre) | Gargote                                                             |
| Nom du projet                               | Gargote-4346-3956                                                   |
| Adresse du dépôt Git                      | https://github.com/mickaellaandriamarondraibe-bit/Gargote-4346-3956 |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :**

Le mot de passe oublié et la vérification de l'e-mail (ETU 2) étaient restés sur la branche `feature/etape1-avancement3-1`. Ils ont été fusionnés le 14/12/2026, puis testés sur une base recréée de zéro. Trois problèmes trouvés à ce moment ont été corrigés :

1. La table `PasswordResetRequest`, qui sert à limiter les demandes, n'existait que dans un fichier de migration : sur une base neuve, la page « Mot de passe oublié » plantait.
2. Les comptes de démonstration du `seed.sql` n'avaient pas d'adresse vérifiée : ils restaient bloqués sur `/verification`.
3. Le formulaire « Mon profil » remplaçait l'adresse e-mail directement, sans lien de confirmation. Il envoie maintenant le même lien que `/verification`, et l'ancienne adresse reste active jusqu'à la confirmation.

Les résultats des tests de sécurité de la partie 1 sont notés dans `Flightphp-Avancement-3-1.md` (étape 5).

---

## Vue d'ensemble

| # | Étape                                    | Statut   | Date de fin |
| - | ----------------------------------------- | -------- | ----------- |
| 1 | Corbeille et restauration                 | Terminé | 13/12/2026  |
| 2 | Alertes du tableau de bord                | Terminé | 13/12/2026  |
| 3 | Préférences de l'utilisateur            | Terminé | 14/12/2026  |
| 4 | Gestion de la perte de connexion          | Terminé | 13/12/2026  |
| 5 | Contrôle qualité final                  | Terminé | 14/12/2026  |
| 6 | Jalon final du niveau 3 et démonstration | Terminé | 14/12/2026  |

---

## Étape 1 : Corbeille et restauration

| Fonction                                                                    | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Écran de la corbeille (éléments dont `deleted_at` est rempli)          | [x]  | 13/12/2026 | ETU 1                                    |
| Restauration d'un élément                                                 | [x]  | 13/12/2026 | ETU 1                                    |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x]  | 13/12/2026 | ETU 1                                    |
| Restauration et suppression définitive écrites dans le journal            | [x]  | 13/12/2026 | ETU 1                                    |
| Règle appliquée aux données liées lors d'une restauration               | [x]  | 13/12/2026 | ETU 1                                    |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

Une restauration ne remet que l'élément choisi : rien n'est restauré en cascade.

- **Client :** ses commandes n'ont jamais été supprimées (elles gardent l'historique), donc restaurer le client suffit à tout retrouver.
- **Catégorie :** ses produits archivés restent dans la corbeille. Chacun est restauré séparément, pour ne pas remettre en vente un produit retiré volontairement.
- **Produit :** il ne peut être restauré que si sa catégorie est active. Sinon le message « Restaurez d'abord sa catégorie « … ». » s'affiche, pour éviter un produit actif rangé dans une catégorie invisible.

Les noms des éléments archivés restent réservés (contraintes `UNIQUE`), donc une restauration ne peut pas créer de doublon. Chaque restauration est écrite dans le journal (`restauration`), comme l'effacement définitif (`suppression_definitive`).

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non. Effacer définitivement ne peut pas être annulé et demande une vérification des données liées : un client ou un produit présent dans une commande ne peut pas être effacé. Un vidage automatique effacerait des éléments sans qu'une personne l'ait décidé, et sans auteur dans le journal. La corbeille d'une gargote reste petite ; l'administrateur la vide lui-même quand il le décide, et chaque effacement est journalisé.

---

## Étape 2 : Alertes du tableau de bord

| Fonction                                                             | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| -------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Alerte de stock bas, avec un seuil défini                           | [x]  | 13/12/2026 | ETU 1                                    |
| Alerte de commandes en retard                                        | [x]  | 13/12/2026 | ETU 1                                    |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x]  | 13/12/2026 | ETU 1                                    |
| Lien de chaque alerte vers la liste filtrée correspondante          | [x]  | 13/12/2026 | ETU 1                                    |
| Calcul des alertes réalisé côté base de données                 | [x]  | 13/12/2026 | ETU 1                                    |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : valeur fixe de 10 unités pour tous les produits (constante `SEUIL_STOCK_BAS` dans `TableauDeBordController`). Un produit actif est signalé quand il en reste 10 ou moins. Une seule valeur suffit pour une petite gargote et reste facile à changer.
- Critère d'une commande en retard : commande pas encore livrée (statut brouillon ou validée) passée depuis plus de 2 heures (constante `DELAI_RETARD_HEURES` dans `TableauDeBordController`). Dans une gargote, une commande qui attend plus de 2 heures n'est plus normale. Chaque alerte commence par une icône (⚠ pour le stock, ⏱ pour le retard) et par le mot « Alerte », pour ne pas dépendre de la couleur seule.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT id_produit, nom, stock
FROM "Product"
WHERE supprime_le IS NULL AND stock <= ?   -- ? = 10 (SEUIL_STOCK_BAS)
ORDER BY stock, nom;
```

Les deux alertes sont calculées par SQLite (`WHERE stock <= ?` et `date_commande < datetime('now', 'localtime', '-2 hours')`) : PHP ne fait que les afficher. Chaque alerte a un lien vers la liste filtrée : `/produits?stock_max=10` et `/commandes?retard=2`. Ces filtres utilisent la même condition SQL que l'alerte, donc la liste montre exactement les mêmes éléments. Ils restent dans l'adresse pendant le tri et la pagination, et sont rappelés par la mention « Filtre actif ».

---

## Étape 3 : Préférences de l'utilisateur

| Fonction                                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma            | [x]  | 14/12/2026 | ETU 2                                    |
| Choix de la langue (au moins deux langues pour les libellés principaux)                | [x]  | 14/12/2026 | ETU 2                                    |
| Activation et désactivation des notifications                                          | [x]  | 14/12/2026 | ETU 2                                    |
| Préférences enregistrées côté serveur                                              | [x]  | 14/12/2026 | ETU 2                                    |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x]  | 14/12/2026 | ETU 2                                    |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Un fichier de langue par langue : `app/lang/fr.php` et `app/lang/en.php`. Chacun renvoie un tableau PHP « clé => texte », avec les mêmes clés dans les deux fichiers (par exemple `'menu.clients' => 'Clients'` en français et `'Customers'` en anglais). Les vues n'écrivent plus le texte mais la clé : `<?= t('menu.clients') ?>`.

- **Pourquoi des fichiers séparés :** pour ajouter une langue, il suffit de copier `fr.php` et de traduire les textes, sans toucher aux vues. Les textes d'une langue sont tous au même endroit, faciles à relire.
- **Pourquoi un tableau PHP plutôt qu'une table en base :** les libellés changent avec le code, pas avec les données. Ils sont donc suivis dans Git avec le code et ne demandent aucune requête.
- **Clé oubliée :** si une clé manque en anglais, le texte français s'affiche (puis la clé elle-même), jamais une page cassée.
- **Sécurité :** `t()` échappe le texte avant de l'afficher, comme `htmlspecialchars`.

Textes traduits : le menu (toutes les pages), les notifications, les titres des pages Clients, Produits, Commandes et Tableau de bord, et toute la page Mon profil (libellés, boutons, messages d'erreur et de réussite). La balise `<html lang>` suit la langue choisie.

Fonctionnement des préférences :

- **Table `UserPreference` :** une ligne par utilisateur au plus (`id_utilisateur` est la clé primaire), avec `langue` (`fr` ou `en`) et `notifications` (0 ou 1), toutes deux contrôlées par un `CHECK`. Sans ligne, les valeurs par défaut s'appliquent : français et notifications actives. L'enregistrement utilise `INSERT … ON CONFLICT DO UPDATE` et ne peut donc jamais créer de doublon.
- **Formulaire :** dans Mon profil, avec une liste des langues et une case « Afficher les notifications ». Il est protégé par le jeton CSRF, et une langue hors de la liste est refusée (422).
- **Lecture des préférences :** elles sont relues dans la base à chaque page (`Langue::preferences()`), pas gardées dans la session. Elles sont donc les mêmes sur tous les navigateurs, et un changement fait ailleurs s'applique sans reconnexion.
- **Notifications :** un bandeau sous le menu reprend les alertes du tableau de bord, avec les mêmes seuils et les mêmes requêtes : stock bas pour le gestionnaire et l'administrateur, commandes en retard (seulement les siennes pour un utilisateur). Chaque alerte a une icône, un texte et un lien vers la liste filtrée. Si la case est décochée, rien n'est calculé ni affiché.

Tests (sur une copie de la base, recréée avec `init.php`, avec `curl` et un fichier de cookies par « navigateur ») :

- **Comptes du seed :** le gestionnaire voit le menu en anglais (« Customers », « Orders ») et deux notifications. L'utilisateur, qui a coupé les notifications, n'en voit aucune. L'administrateur, sans ligne en base, voit l'application en français avec les notifications.
- **Changement de préférences puis autre navigateur :** l'utilisateur choisit English et coche les notifications, puis se déconnecte. Une connexion avec un nouveau fichier de cookies affiche directement la page en anglais avec sa notification de retard (1 commande, la sienne). Le lien de la notification ouvre la même commande.
- **Case décochée :** plus aucune notification.
- **Refus :** une langue inconnue (`de`) est refusée (422 avec « Choisissez une langue de la liste. »). Un envoi sans jeton CSRF reçoit 403, et un visiteur non connecté est renvoyé vers `/connexion`.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction                                                   | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Message clair lorsqu'une requête échoue faute de réseau | [x]  | 13/12/2026 | ETU 1                                    |
| Saisie du formulaire conservée après l'échec            | [x]  | 13/12/2026 | ETU 1                                    |
| Bouton pour réessayer                                     | [x]  | 13/12/2026 | ETU 1                                    |
| Détection de l'état en ligne ou hors ligne               | [x]  | 13/12/2026 | ETU 1                                    |
| Aucun doublon créé lorsque l'utilisateur réessaie       | [x]  | 13/12/2026 | ETU 1                                    |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Test dans Chrome (mode sans interface, piloté par un script) en coupant le réseau avec la fonction « Hors ligne » des outils du navigateur (`Network.emulateNetworkConditions`), sur le formulaire « Nouveau client » :

- Réseau coupé : le bandeau « ⚠ Vous êtes hors ligne… » apparaît. À l'envoi, le message « ⚠ Envoi impossible : pas de connexion au serveur… » s'affiche avec un bouton « Réessayer », la saisie reste dans les champs, le bouton « Créer le client » redevient actif et aucun client n'est créé en base.
- « Réessayer » encore hors ligne : un seul message affiché, toujours aucun client créé.
- Réseau rétabli : le bandeau « ✓ Connexion rétablie. » s'affiche puis disparaît ; « Réessayer » mène à la fiche du client avec « Le client a été créé. », et un seul client est ajouté.
- Réponse perdue (simulée avec `curl` en envoyant deux fois exactement le même formulaire, même jeton `_envoi`) : le deuxième envoi redirige vers la commande (ou le client) déjà créée ; une seule ligne en base.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

1. La demande peut arriver au serveur et la commande être créée, mais la réponse se perdre en chemin : le navigateur croit à un échec et l'utilisateur réessaie, ce qui crée une deuxième commande.
2. Pour l'éviter, chaque formulaire de création reçoit un jeton unique (`_envoi`, classe `EnvoiUnique`) ; après la création, le serveur retient ce jeton et l'adresse de l'élément créé dans la session.
3. Si le même jeton revient, le serveur ne crée rien et redirige vers l'élément déjà créé ; un nouveau formulaire reçoit un nouveau jeton.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques

Détail des contrôles (14/12/2026) :

- **Secrets :** recherche dans les fichiers suivis et dans tout l'historique (`git grep`, `git log -p`) : aucun mot de passe réel, aucune clé, aucun identifiant de messagerie. Les e-mails sont simulés et ne demandent aucun identifiant. Le seul mot de passe présent est celui des comptes de démonstration (`Gargote123!`), stocké haché dans `seed.sql` et donné volontairement dans le `README`. Les lignes `api_key` de l'historique viennent du squelette Flight : ce sont des noms de variables, sans valeur. `data.sqlite`, `*.log` et `storage/logs/` sont ignorés par Git.
- **Droits :** 47 routes relevées dans `app/routes/`. Chaque écran a été essayé avec les quatre profils (visiteur, utilisateur, gestionnaire, administrateur). Les résultats correspondent au tableau des droits du niveau 1 :
  - corbeille et suppressions refusées à l'utilisateur (403) ;
  - effacement définitif refusé au gestionnaire (403) ;
  - journal et rôles réservés à l'administrateur ;
  - commande d'un autre utilisateur refusée (403) ;
  - identifiant inexistant : 404.

  Tous les formulaires (`POST`) sans jeton CSRF reçoivent 403, préférences et e-mail compris. Ces contrôles sont rejoués automatiquement par `composer test:parcours`.
- **Base recréée de zéro :** `php database/init.php` sur un dossier vide : « Base créée », 16 tables, `PRAGMA foreign_key_check` sans erreur. `composer test` réussi.
- **Téléphone et ordinateur :** 10 écrans principaux ouverts dans Chrome à 390 px (téléphone) et 1280 px (ordinateur), avec le compte administrateur (français) et le compte gestionnaire (anglais). Aucune page ne dépasse la largeur de l'écran. Captures relues : menu sur deux lignes, notifications et formulaires lisibles.
- **`README` :** nouvelles sections « Mot de passe oublié et vérification de l'adresse e-mail » (envoi simulé, où trouver le lien) et « Fonctions non terminées et limites connues ».
- **Tests automatisés :** `tests/parcours.php` (`composer test:parcours`) lance le serveur PHP sur une base temporaire et fait 101 vérifications à travers HTTP : droits de chaque écran par rôle, refus sans jeton CSRF, actions interdites, champ « rôle » ignoré dans le profil, message neutre du mot de passe oublié, lien inventé refusé, préférences retrouvées depuis un autre navigateur, langue hors liste refusée.
- **Corrigé pendant le contrôle :** les requêtes du mot de passe oublié et de la vérification écrivaient les textes SQL entre guillemets doubles (`datetime("now")`). SQLite ne l'accepte que par tolérance, et certaines versions le refusent : remplacés par des apostrophes.

**Faiblesses connues du projet, expliquées honnêtement :**

- **E-mails simulés :** les liens sont écrits dans `storage/logs/emails.log`, rien n'est envoyé. Avant un envoi réel, il faudra aussi construire les liens à partir d'une adresse fixe configurée, pas de l'en-tête `Host` de la requête : sinon une personne pourrait forger cet en-tête pour qu'un lien de réinitialisation pointe vers son propre site. Avec l'envoi simulé, ce risque n'existe pas, car le lien ne quitte pas le serveur.
- **Traduction partielle :** l'anglais couvre le menu, les notifications, les titres des listes et la page Mon profil. Les formulaires, les fiches et les pages de connexion restent en français.
- **Pas de système de migrations :** une évolution du schéma demande de recréer la base (`init.php --force`), ce qui efface les données saisies. Acceptable pour un projet de démonstration, pas pour une vraie gargote.
- **Historique Git :** `data.sqlite` a été versionné par erreur du 08 au 11/12 (données de démonstration seulement, retiré ensuite). Une vidéo de 51 Mo se trouve dans `public/videos/` : elle alourdit le dépôt et elle est accessible publiquement par le serveur.
- **Test extérieur :** le parcours n'a toujours pas été testé par une personne extérieure au binôme.
- **Branches fusionnées tard :** la partie 1 d'ETU 2 est restée sur une branche non fusionnée et testée seulement sur une base existante. Les trois problèmes listés dans les prérequis ne sont apparus qu'au test sur une base neuve. Leçon : toujours recréer la base avant de fusionner.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses

Détail :

- **Dépôt :** une branche par étape (`feature/etape3-avancement3-2`, `feature/etape5-6-avancement3-2`), avec un commit pour le code puis un commit « Réponse Etape X ». Aucun fichier en attente après les commits. Ni la base ni les journaux d'e-mails ne sont versionnés.
- **`README` :** installation, recréation de la base, lancement, comptes de démonstration (adresses vérifiées), envoi simulé des e-mails, préférences, tests, fonctions non terminées.
- **Scripts :** `schema.sql` contient toutes les tables du niveau 3 (`PasswordResetToken`, `PasswordResetRequest`, `EmailVerificationToken`, `AuditLog`, `OrderStatusHistory`, `UserPreference`) et `seed.sql` les données de démonstration. Une base neuve se crée sans erreur.
- **Note de recherche :** [docs/note-de-recherche.md](../../docs/note-de-recherche.md). Elle donne une réponse par piste du cahier des charges (19 pistes fonctionnelles, 12 pistes de design, 3 compléments du niveau 3), avec ce que le projet en a fait et 12 sources (cours ITUniversity, W3C WCAG 2.2, Nielsen Norman Group, Material Design, Apple, OWASP). Les liens ont été vérifiés le 14/12/2026.

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire

Répétition faite le 14/12/2026 sur une base recréée de zéro, avec `curl` et Chrome sans interface :

1. **Réinitialisation :** message neutre, lien trouvé dans `storage/logs/emails.log`, nouveau mot de passe enregistré, renvoi vers `/connexion?reset=1`.
2. **Inscription :** le compte « Hery Demo » est renvoyé vers `/verification`. Après le lien, `/clients` s'ouvre.
3. **Statut :** le gestionnaire valide la commande 3, et l'historique affiche « Brouillon → Validée, par Soa Gestionnaire ».
4. **Corbeille :** la cliente Miora Randria est supprimée, retrouvée dans la corbeille, puis restaurée et de retour dans la liste.
5. **Alerte :** le lien de l'alerte de stock bas ouvre `/produits?stock_max=10`, avec les 3 produits signalés.
6. **Langue :** l'anglais choisi est retrouvé après déconnexion, depuis un autre navigateur (vérifié aussi par `composer test:parcours`).
7. **Journal :** l'administrateur y retrouve `suppression_logique` puis `restauration` de la cliente n° 3, avec l'auteur et l'heure.
8. **Perte de connexion :** réseau coupé dans Chrome pendant l'envoi du formulaire « Nouveau client ». Bandeau « Vous êtes hors ligne », message « Envoi impossible » avec « Réessayer », saisie conservée. Une fois le réseau revenu, « Réessayer » crée le client une seule fois.

**Adresse du dernier commit : `4acaac7`** (note de recherche ; ce fichier est commité juste après)

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée)                                                                                                                                                      | Vérification effectuée                                                                                                                                                                                                                                               | Modifications apportées au résultat                                                                                                                                                                                                             |
| ------ | -------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 2      | Claude Code    | Alertes du tableau de bord ligne par ligne : stock bas (seuil 10), commandes en retard (plus de 2 heures), icône et texte, liens vers les listes filtrées                    | Page vérifiée sur une copie de la base : 3 produits et 2 commandes signalés ; les liens ouvrent les listes filtrées avec les mêmes éléments ; le filtre reste dans l'adresse pendant le tri                                                                     | Seuil et délai regroupés dans des constantes du contrôleur ; filtres `stock_max` et `retard` ajoutés aux listes existantes                                                                                                                |
| 4      | Claude Code    | Perte de connexion ligne par ligne : envoi des formulaires avec `fetch`, message et bouton « Réessayer », bandeau en ligne / hors ligne, jeton unique contre les doublons | Tests dans Chrome sans interface en coupant le réseau, et double envoi du même formulaire avec `curl` : une seule commande et un seul client en base                                                                                                               | Message de succès qui disparaissait après la redirection corrigé (affichage direct de la page reçue) ; minuteur du bandeau annulé si le réseau recoupe                                                                                      |
| 1      | Claude Code    | Corbeille ligne par ligne : écran `/corbeille`, restauration, effacement définitif réservé à l'administrateur, journal, règle des données liées                      | Tests sur une copie de la base : restauration et effacement, refus 403 (sans jeton, utilisateur, gestionnaire qui efface), produit refusé tant que sa catégorie est archivée, lignes `restauration` dans `AuditLog`                                             | Réutilisation de la page de confirmation d'effacement existante ; retour vers la corbeille après l'effacement                                                                                                                                   |
| 3      | Claude Code    | Préférences : table `UserPreference`, fichiers de langue français et anglais avec la fonction `t()`, formulaire dans Mon profil, bandeau de notifications activable     | Tests avec `curl` sur une base recréée de zéro : deux « navigateurs » (fichiers de cookies séparés), langue retrouvée après reconnexion, case décochée, langue invalide (422), sans CSRF (403) ; contenu de `UserPreference` vérifié avec `sqlite3` | Préférences relues dans la base à chaque page plutôt que gardées en session ; notifications limitées aux commandes de l'utilisateur pour le rôle utilisateur ; protection ajoutée pour que la page d'erreur 500 s'affiche même sans base |
| 5 | Claude Code | Contrôle qualité : recherche de secrets dans le dépôt et l'historique, droits de chaque route par rôle, base recréée de zéro, affichage téléphone et ordinateur, script de tests `tests/parcours.php` | Tableau des codes HTTP par rôle comparé au tableau des droits du niveau 1 ; captures Chrome relues ; `composer test` et `composer test:parcours` réussis | Attente du test d'effacement corrigée (404 pour un produit non archivé, et non 200) ; fusion de la partie 1 d'ETU 2 et correction de trois problèmes trouvés sur base neuve ; guillemets SQL corrigés |
| 6 | Claude Code | Rédaction de la note de recherche (une réponse par piste du cahier des charges, avec sources) et répétition du scénario de démonstration sur une base neuve | Chaque affirmation « Dans le projet » comparée au code (CSS, requêtes, vues) ; liens des sources ouverts un par un (tous en 200) ; scénario rejoué avec `curl` et Chrome sans interface (réseau coupé) | Affirmations inexactes retirées : tri par cartes et persona présentés comme faits, échelle d'espacement « 8, 16, 24 px » qui n'existe pas dans le CSS ; titres des articles corrigés d'après les pages réelles |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Dans `app/i18n/Langue.php`, l'IA avait écrit un commentaire d'une ligne contenant un exemple d'utilisation : `// Raccourci pour les vues : <?= t('menu.clients') ?>`. En PHP, `?>` ferme le bloc de code même à l'intérieur d'un commentaire `//`. Tout ce qui suivait aurait été affiché comme du texte en haut de chaque page, et la fonction `t()` n'aurait pas existé. Repéré à la relecture du fichier avant le premier test, puis corrigé en retirant `<?=` et `?>` du commentaire et vérifié avec `php -l`.

Autre cas : dans le script de tests, l'IA attendait le code 200 quand l'administrateur ouvre l'effacement définitif d'un produit actif. Le test a échoué avec 404. L'application avait raison : on ne peut effacer définitivement qu'un élément déjà archivé. C'est l'attente du test qui a été corrigée.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

L'empoisonnement du lien de réinitialisation. Le lien envoyé par e-mail est construit avec l'adresse du site lue dans la requête (en-tête `Host`). Or cet en-tête est écrit par le navigateur, donc une personne malveillante peut le falsifier. Elle demande alors une réinitialisation pour le compte de quelqu'un d'autre en mettant son propre site dans `Host`. La victime reçoit un vrai e-mail, mais le lien pointe vers le site de l'attaquant, qui récupère le jeton quand elle clique. Pour l'éviter, l'adresse du site doit venir de la configuration du serveur, jamais de la requête. Chez nous les e-mails sont simulés et restent sur le serveur, mais il faudra corriger ce point avant un envoi réel.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ------ | --------- | -------------- | -------- |
| 13/12/2026 | Séance | Étapes 1, 2 et 4 : corbeille et restauration, alertes du tableau de bord, perte de connexion (bandeau, « Réessayer », jeton contre les doublons) | Préférences, contrôle qualité, jalon final | Message de succès perdu après l'envoi par `fetch` (corrigé) |
| 14/12/2026 | Séance | Étape 3 (préférences, langue, notifications) ; fusion de la partie 1 d'ETU 2 et trois corrections ; étape 5 (droits de toutes les routes, secrets, base neuve, affichage téléphone et ordinateur, `tests/parcours.php`) ; note de recherche ; répétition du scénario de démonstration | Test du parcours par une personne extérieure ; fusion dans `main` | Conflit de fusion dans `schema.sql` ; table manquante et comptes de démonstration bloqués sur une base neuve (corrigés) |

---

## Répartition du travail pour la partie 2

| Membre           | Principales contributions                                                                                                  |
| ---------------- | -------------------------------------------------------------------------------------------------------------------------- |
| Membre 1 (ETU 1) | Étapes 1, 2 et 4 : corbeille et restauration, alertes du tableau de bord, gestion de la perte de connexion ; étape 5 (contrôle qualité, `tests/parcours.php`) et note de recherche |
| Membre 2 (ETU 2) | Étape 3 : préférences de l'utilisateur (table `UserPreference`, langue français / anglais, notifications activables) ; corrections de la partie 1 après fusion (table des demandes, comptes de démonstration vérifiés, changement d'adresse depuis le profil) |

---

## Bilan final du projet

**Points réussis :** toutes les fonctions des trois niveaux sont en place et se montrent sans erreur sur une base neuve. Les droits sont vérifiés côté serveur sur chacune des 47 routes, et contrôlés automatiquement (101 vérifications dans `composer test:parcours`). Les jetons (réinitialisation, vérification, CSRF, envoi unique) sont aléatoires, hachés quand ils sont stockés, et à usage unique. Les préférences suivent l'utilisateur d'un navigateur à l'autre. Une coupure réseau ne fait pas perdre la saisie et ne crée pas de doublon.

**Difficultés principales du projet :** fusionner des branches qui modifient les mêmes fichiers (`schema.sql`, `bootstrap.php`, le profil), surtout quand une branche reste longtemps à part. Penser à tester sur une base recréée de zéro, et pas seulement sur sa base de travail : trois problèmes de la partie 1 ne se voyaient qu'ainsi. Choisir les règles métier : données liées à la suppression, transitions de statut, accès avant vérification de l'adresse.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**
- une route par écran, et des droits vérifiés à chaque route ;
- GET pour lire et filtrer, POST suivi d'une redirection pour modifier ;
- jeton CSRF dans chaque formulaire ;
- codes HTTP qui ont un sens (403, 404, 422) ;
- requêtes préparées, contraintes `CHECK`, `UNIQUE` et clés étrangères, `INSERT … ON CONFLICT DO UPDATE` pour ne jamais créer deux lignes ;
- calculs faits par la base (alertes, totaux) plutôt qu'en PHP ;
- différence entre ce que le navigateur envoie (modifiable par n'importe qui, comme un champ « rôle » ou l'en-tête `Host`) et ce que le serveur sait.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** au niveau 1, nous écrivions surtout le code nous-mêmes à partir du cours. Au niveau 2, l'IA a servi pour des tâches précises (vérifier une étape, mesurer les performances, relever les règles de validation). Au niveau 3, nous avons travaillé ligne par ligne du suivi, en demandant à chaque fois une preuve par un test (`curl`, Chrome sans interface, `sqlite3`) avant de cocher une case, puis un commit par étape. Nous avons appris à ne pas croire une réponse sans la tester : l'IA s'est trompée plusieurs fois (commentaire PHP qui ferme le code, attente de test fausse), et c'est le test ou la relecture qui l'a montré.

**Points à reprendre avec l'enseignant :**
- faut-il un vrai envoi d'e-mails (SMTP ou boîte de test comme Mailpit) pour la démonstration, ou l'envoi simulé suffit-il ?
- quelle part de l'interface doit être traduite pour valider « au moins deux langues pour les libellés principaux » ?
- comment faire évoluer le schéma d'une base qui contient déjà des données, sans la recréer (migrations) ?
