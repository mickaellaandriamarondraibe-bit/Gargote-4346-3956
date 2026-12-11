# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ                                       | Valeur                                                              |
| ------------------------------------------- | ------------------------------------------------------------------- |
| Membre 1 (usergit)                          | MickaElla                                                           |
| ETU 1 (numéro étudiant du membre 1)       | ETU004346                                                           |
| Membre 2 (usergit)                          | BollyOlf                                                            |
| ETU 2 (numéro étudiant du membre 2)       | ETU003956                                                           |
| Contexte choisi (gargote, papeterie, autre) | Gargote                                                             |
| Nom du projet                               | Gargote-4346-3956                                                   |
| Adresse du dépôt Git                      | https://github.com/mickaellaandriamarondraibe-bit/Gargote-4346-3956 |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape                                                | Statut   | Date de fin      |
| - | ----------------------------------------------------- | -------- | ---------------- |
| 1 | Organisation du binôme                               | Terminé | 08/12/26 à 9:03 |
| 2 | Environnement installé                               | Terminé | 08/12/26 à 9:50 |
| 3 | Premier « Hello » avec Flight                       | Terminé | 08/12/26         |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 08/12/26         |
| 5 | Modèle de données et base SQLite                    | Terminé | 08/12/26         |
| 6 | Première entité de bout en bout (clients)           | Terminé | 08/12/26         |
| 7 | Authentification et rôles                            | Terminé | 09/12/26         |
| 8 | Maquettes et retours visuels                          | Terminé | 11/12/26         |
| 9 | Jalon de fin de séance                               | À faire | …               |

---

## Étape 1 : Organisation du binôme

- [X] Contexte et nom du projet choisis
- [X] Dépôt Git partagé créé, les deux membres y ont accès
- [X] `.gitignore` en place (au minimum `vendor/`)
- [X] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :**

- 1.a ) Mickaella- Florencia
- 1.b) Mickaella
- 1.c) Florencia
- 1.d) Mickaella- Florencia

**Difficultés rencontrées :** Pas de difficulté particulière.

---

## Étape 2 : Environnement

- [X] PHP installé (version : 8.3.6)
- [X] Composer installé (version : 2.7.1)
- [X] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [X] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Aucune difficulté.

---

## Étape 3 : Premier « Hello » avec Flight

- [X] FlightPHP installé
- [X] Une première route répond dans le navigateur
- [X] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [X] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requête `GET /` au point d'entrée `public/index.php`, qui démarre FlightPHP.
La route `/` appelle la méthode `index()` de `HomeController`, qui transmet le message à la vue `home.php`.
La vue construit le HTML et FlightPHP renvoie cette réponse au navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [X] Cahier des charges lu par les deux membres
- [X] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [X] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action                                                                                                                       | Visiteur | Utilisateur | Gestionnaire | Administrateur |
| ---------------------------------------------------------------------------------------------------------------------------- | -------- | ----------- | ------------ | -------------- |
| Accéder aux pages publiques (accueil, page 404)                                                                             | Oui      | Oui         | Oui          | Oui            |
| S'inscrire, se connecter et réinitialiser son mot de passe oublié                                                          | Oui      | Non         | Non          | Non            |
| Se déconnecter de son compte                                                                                                | Non      | Oui         | Oui          | Oui            |
| Consulter la liste et le détail des clients (`Customer`)                                                                  | Non      | Oui         | Oui          | Oui            |
| Créer et modifier une fiche client (`Customer`)                                                                           | Non      | Oui         | Oui          | Oui            |
| Supprimer un client (`Customer`) avec confirmation                                                                         | Non      | Non         | Oui          | Oui            |
| Consulter la liste et le détail des produits et catégories (`Product`, `Category`)                                     | Non      | Oui         | Oui          | Oui            |
| Créer, modifier et supprimer un produit ou une catégorie (`Product`, `Category`)                                       | Non      | Non         | Oui          | Oui            |
| Saisir une nouvelle commande (`Order`, `OrderLine`)                                                                      | Non      | Oui         | Oui          | Non            |
| Consulter la liste et le détail de ses propres commandes (`Order`)                                                        | Non      | Oui         | Oui          | Oui            |
| Consulter la liste et le détail de toutes les commandes (`Order`)                                                         | Non      | Non         | Oui          | Oui            |
| Modifier une commande tant qu'elle est en cours de saisie                                                                    | Non      | Oui         | Oui          | Non            |
| Valider, changer le statut ou supprimer/annuler une commande (`Order`)                                                     | Non      | Non         | Oui          | Oui            |
| Consulter le tableau de bord (indicateurs clés et graphique d'activité)                                                    | Non      | Non         | Oui          | Oui            |
| Modifier ses informations personnelles, préférences, e-mail (avec confirmation) et mot de passe (avec ancien mot de passe) | Non      | Oui         | Oui          | Oui            |
| Modifier son propre rôle depuis son profil                                                                                  | Non      | Non         | Non          | Non            |
| Créer, activer/désactiver les comptes utilisateurs et attribuer les rôles (`User`)                                      | Non      | Non         | Non          | Oui            |
| Consulter l'historique et restaurer des éléments depuis la corbeille *(niveau avancé)*                                  | Non      | Non         | Oui          | Oui            |
| Consulter le journal complet des actions (`AuditLog`) *(niveau avancé)*                                                 | Non      | Non         | Non          | Oui            |

**Pistes de recherche traitées :**

| Piste                                                               | Réponse en 3 à 5 lignes                                                                                                                                                                                                                                                                                                       | Source consultée                                                         |
| ------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------- |
| Comment stocker un mot de passe en sécurité ?                     | Un mot de passe ne doit jamais être enregistré en clair en base de données. Il doit être haché avec un algorithme sécurisé comme `bcrypt` ou `argon2`. Le secret servant aux jetons doit aussi être placé dans une variable d'environnement, hors du dépôt Git.                                                  | *Les besoins fondamentaux d'une application* (ITUniversity, V2, p. 1)   |
| Session ou jeton : quelle différence ?                             | La session conserve l’état côté serveur et le navigateur ne transporte qu’un identifiant de session. Un jeton contient des informations signées et voyage avec chaque requête. Pour cette application serveur, une session PHP est plus simple à révoquer et évite d’exposer les données d’un jeton au navigateur. | *Les besoins fondamentaux d'une application* (ITUniversity, V2, p. 1)   |
| Authentification et autorisation : quelle différence ?             | L'authentification permet de vérifier l'identité de la personne connectée. L'autorisation définit ensuite les pages, routes et actions permises selon son rôle et la propriété des données, car être connecté ne donne pas tous les droits.                                                                           | *Les besoins fondamentaux d'une application* (ITUniversity, V2, p. 1-2) |
| Où vérifier les droits ?                                          | Les droits doivent toujours être vérifiés côté serveur (pages, routes d'API et propriété des données). Masquer un bouton côté interface ou faire confiance à un rôle envoyé par le client ne protège aucune action.                                                                                               | *Les besoins fondamentaux d'une application* (ITUniversity, V2, p. 2)   |
| Que désigne une route ?                                            | Une route associe une adresse URL unique et partageable à un écran précis. Elle permet à l'utilisateur de se repérer (menu, fil d'Ariane), d'utiliser le bouton retour et de garder un état cohérent au rafraîchissement.                                                                                               | *Les besoins fondamentaux d'une application*  p. 2)                     |
| Comment traiter une adresse inexistante ?                           | Toute adresse URL inexistante doit rediriger vers une page 404 dédiée. Cela évite les liens morts et permet à l'utilisateur de revenir facilement vers l'accueil ou le menu principal.                                                                                                                                      | *Les besoins fondamentaux d'une application*  p. 2)                     |
| Pagination côté client ou côté serveur ?                        | Dès que le volume de données augmente (ex. 100 000 lignes), la pagination doit se faire côté serveur. Charger toutes les données d'un coup côté client ralentit fortement l'application et la rend inutilisable.                                                                                                         | *Les besoins fondamentaux d'une application*  p. 2)                     |
| Comment trier et filtrer sans tout charger ?                        | Le tri, la recherche et les filtres doivent être exécutés côté serveur pour ne pas se limiter à la page courante. Côté interface, il faut temporiser la recherche à la frappe, conserver les filtres au retour et afficher un message si la liste est vide.                                                            | *Les besoins fondamentaux d'une application*  p. 2)                     |
| En quoi consiste le problème N+1 ?                                 | Le problème N+1 survient lorsqu'un écran exécute une requête principale puis une requête supplémentaire pour chacune des N données liées. Il faut regrouper ces appels pour préserver les performances et ne jamais exposer de données sensibles (comme le hash du mot de passe).                                     | *Les besoins fondamentaux d'une application*  p. 3)                     |
| Comment réagir à un identifiant inexistant ?                      | L'existence de l'identifiant doit être contrôlée côté serveur afin d'éviter toute erreur technique non gérée. Il faut renvoyer une réponse propre (page introuvable ou message clair) et tester ce cas avant livraison.                                                                                                | *Les besoins fondamentaux d'une application*  p. 3)                     |
| Où valider les données ?                                          | La validation se fait côté client pour le confort utilisateur (champs typés, valeurs par défaut), puis obligatoirement côté serveur pour la sécurité. En cas d'erreur, il faut afficher un message précis et conserver la saisie.                                                                                      | *Les besoins fondamentaux d'une application*  p. 3)                     |
| Comment éviter le double envoi ?                                   | Il faut désactiver le bouton de soumission dès le premier clic pendant l'envoi de la requête. Cela empêche l'enregistrement de doublons en cas de double-clic ou de latence réseau.                                                                                                                                        | *Les besoins fondamentaux d'une application*  p. 3)                     |
| Suppression logique ou définitive ?                                | Il est préférable d'utiliser la suppression logique (corbeille et journal d'action) afin de permettre une restauration en cas d'erreur. La suppression définitive doit rester encadrée par un contrôle des droits et une confirmation explicite.                                                                           | *Les besoins fondamentaux d'une application*  p. 3)                     |
| Que devient une donnée liée ?                                     | Il faut définir une règle métier claire avant suppression : bloquer l'action, propager en cascade ou mettre la référence à `NULL`. Une cascade mal maîtrisée risque d'effacer des milliers de lignes ou de créer des données orphelines.                                                                            | *Les besoins fondamentaux d'une application*  p. 3)                     |
| Quels indicateurs pour ce métier ?                                 | Il faut afficher trois indicateurs clés maximum adaptés au métier, avec leur période, leur source et des totaux cohérents avec les listes. Les calculs lourds doivent s'appuyer sur des index, un cache ou un traitement planifié.                                                                                        | *Les besoins fondamentaux d'une application*  p. 4)                     |
| Quel graphique pour quelle donnée ?                                | Une courbe convient à l’évolution du chiffre d’affaires dans le temps, tandis que des barres permettent de comparer les ventes par produit ou catégorie. Le graphique doit indiquer sa période, son unité et sa source, sans remplacer les valeurs essentielles affichées en texte.                                     | *Les besoins fondamentaux d'une application*  p. 4)                     |
| Quelles modifications demandent une vérification supplémentaire ? | Changer le mot de passe exige de saisir l'ancien mot de passe, et modifier l'e-mail demande une confirmation. De plus, le champ « rôle » ne doit jamais être accepté dans une requête de mise à jour du profil.                                                                                                          | *Les besoins fondamentaux d'une application*  p. 4)                     |
| Quels états prévoir pour chaque écran ?                          | Chaque écran doit gérer quatre états : chargement, succès, erreur et vide. Les notifications doivent rester visibles assez longtemps et associer un texte ou une icône à la couleur.                                                                                                                                      | *Les besoins fondamentaux d'une application*  p. 4)                     |
| Comment présenter une erreur sans détail technique ?              | Il ne faut jamais afficher une trace d'erreur brute à l'utilisateur, mais un message clair et compréhensible. Pour la sécurité (ex. mot de passe oublié), le message doit rester neutre sans révéler si l'e-mail existe.                                                                                                 | *Les besoins fondamentaux d'une application*  p. 1 et 4)                |

## Étape 5 : Modèle de données et base SQLite

- [X] Attributs, types, clés et contraintes définis pour chaque entité
- [X] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [X] Fichier `schema.sql` écrit
- [X] Fichier `seed.sql` avec des données de démonstration
- [X] Base SQLite créée à partir des scripts
- [X] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Les six entités imposées sont `User`, `Customer`, `Category`, `Product`, `Order` et `OrderLine`. Le détail des attributs, types, clés et contraintes est écrit dans `src/database/modele-donnees.md`.

Les mots de passe sont uniquement hachés et les rôles et statuts sont limités par des contraintes. Les montants sont stockés en ariary entiers. Les clients, catégories, produits et ingrédients utilisent une suppression logique avec `supprime_le`, tandis que les commandes sont conservées et annulées avec le statut `cancelled`. Les clés étrangères empêchent la suppression définitive d'une donnée encore utilisée.

**Difficultés rencontrées :** L'ancien squelette cherchait une table `formations` qui n'appartenait pas au projet Gargote. La connexion a été corrigée pour utiliser `data.sqlite` et activer les clés étrangères SQLite.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction                                               | Fait | Date              | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------ | ---- | ----------------- | ---------------------------------------- |
| Liste                                                  | [X]  | 08/12/26 à 13:30 | Florencia                                |
| Pagination                                             | [X]  | 08/12/26 à 13:50 | Florencia                                |
| Détail                                                | [X]  | 08/12/26 à 14:34 | Florencia                                |
| Page 404 pour un identifiant inexistant                | [X]  | 08/12/26 à 14:40 | Florencia                                |
| Formulaire de création avec validation côté serveur | [X]  | 08/12/26 à 15:40 | Florencia                                |
| Modification                                           | [X]  | 08/12/26 à 15:45 | les deux                                 |
| Suppression avec confirmation                          | [X]  | 08/12/26 à 15:56 | les deux                                 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

Les routes délèguent le traitement à `ClientController`, tandis que `Client` centralise les requêtes PDO préparées. La pagination, la validation et le contrôle des identifiants sont réalisés côté serveur. Les erreurs fonctionnelles renvoient des pages 403, 404 ou un formulaire en statut 422 sans afficher de détail technique. La suppression est logique grâce à `supprime_le`, et les formulaires de modification sont protégés par un jeton CSRF.

---

## Étape 7 : Authentification et rôles

| Fonction                              | Fait | Date     | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------- | ---- | -------- | ---------------------------------------- |
| Inscription                           | [X]  | 08/12/26 | ETU 1                                    |
| Connexion avec mot de passe haché    | [X]  | 09/12/26 | ETU 1                                    |
| Déconnexion                          | [X]  | 09/12/26 | ETU 1                                    |
| Protection des pages selon le rôle   | [X]  | 09/12/26 | ETU 1                                    |
| Contrôle des droits sur chaque route | [X]  | 09/12/26 | ETU 1                                    |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Un visiteur ouvrant `/clients` est redirigé vers `/connexion`. Avec un compte `utilisateur`, l’adresse d’un écran de suppression a été saisie manuellement : le serveur a répondu avec le statut HTTP `403`. Le gestionnaire et l’administrateur peuvent supprimer un client, tandis qu’un utilisateur standard peut seulement consulter, créer et modifier. Les formulaires et la déconnexion refusent également un jeton CSRF invalide.

---

## Étape 8 : Maquettes et retours visuels

- [X] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [X] Messages de succès et d'erreur présents
- [X] État « liste vide » présent
- [X] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** L’identité visuelle s’inspire de la [référence graphique](../../src/public/images/gargote-foods.jpg) : rouge gourmand `#C7111E`, rouge profond `#AA0F17`, crème `#F5CC94` et jaune doré `#F5B52E`. Les titres utilisent une typographie sans sérif épaisse et condensée, en capitales ; le texte courant reste en sans sérif simple pour faciliter la lecture. Toutes les pages utilisent désormais le même en-tête, la même navigation adaptée au rôle, les mêmes panneaux, boutons, formulaires et pages d’erreur responsives. Les maquettes des écrans principaux sont rangées dans [docs/maquettes](../../docs/maquettes/README.md).

---

## Étape 9 : Jalon de fin de séance

- [X] Dépôt Git propre, avec un historique de commits lisible
- [X] `README` expliquant comment installer et lancer le projet
- [X] Base SQLite créée par script
- [X] Liste des clients affichée depuis la base

**Adresse du dernier commit : [df4b9c8](vscode-file://vscode-app/usr/share/code/resources/app/out/vs/code/electron-browser/workbench/workbench.html "Open Commit")
**

---

## Journal de séance

Une ligne par séance de travail.

| Date     | Durée          | Réalisé                                                                       | Reste à faire                    | Blocages |
| -------- | --------------- | ------------------------------------------------------------------------------- | --------------------------------- | -------- |
| 08/12/26 | Non renseignée | Mise en place de FlightPHP, du modèle SQLite et des données de démonstration | Première entité métier         | Aucun    |
| 08/12/26 | Non renseignée | CRUD clients, pagination, validation et suppression logique                     | Authentification et rôles        | Aucun    |
| 09/12/26 | Non renseignée | Inscription, connexion, sessions et contrôle des rôles                        | Harmonisation visuelle            | Aucun    |
| 11/12/26 | Non renseignée | Fusion du design, sécurisation CSRF, droits clients, documentation et tests    | Étape 9 sur une branche dédiée | Aucun    |

---

## Répartition globale du travail

| Membre   | Principales contributions                                                                             |
| -------- | ----------------------------------------------------------------------------------------------------- |
| Membre 1 | Environnement, modèle de données, authentification, rôles et intégration de la branche principale |
| Membre 2 | CRUD clients, pagination, validation, suppression logique et identité visuelle                       |

---

## Bilan du binôme

**Points réussis :** Une base SQLite reproductible, une authentification avec mots de passe hachés, des droits vérifiés côté serveur et un CRUD clients complet. L’interface est responsive et cohérente sur l’accueil, l’authentification, les espaces protégés, les clients et les pages d’erreur.

**Difficultés principales du projet :** La fusion de branches qui modifiaient les mêmes fichiers centraux (`routes.php`, `bootstrap.php` et `home.php`) a d’abord supprimé certaines routes. La résolution a consisté à recomposer les fichiers ligne par ligne, puis à ajouter des tests de cohérence et une navigation partagée.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Une route associe une méthode HTTP et une URL à un traitement serveur. Les données reçues ne sont jamais fiables par défaut : elles doivent être validées, autorisées et protégées par CSRF avant une écriture. Les requêtes PDO préparées évitent l’injection SQL, tandis que les contraintes et clés étrangères garantissent la cohérence de la base.

**Points à reprendre avec l'enseignant :** Valider la répartition exacte des droits sur les futures commandes et confirmer les attentes de l’étape 9 avant de la réaliser sur une branche dédiée.
