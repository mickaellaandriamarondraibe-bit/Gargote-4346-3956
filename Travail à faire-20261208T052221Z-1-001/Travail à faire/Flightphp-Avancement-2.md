# Suivi d'avancement du binôme : niveau 2

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ                                       | Valeur                                                              |
| ------------------------------------------- | ------------------------------------------------------------------- |
| Membre 1 (usergit)                          | Mickaella                                                           |
| ETU 1 (numéro étudiant du membre 1)       | ETU004346                                                           |
| Membre 2 (usergit)                          | BollyOlf                                                            |
| ETU 2 (numéro étudiant du membre 2)       | ETU003956                                                           |
| Contexte choisi (gargote, papeterie, autre) | Gargote                                                             |
| Nom du projet                               | Gargote-4346-3956                                                   |
| Adresse du dépôt Git                      | https://github.com/mickaellaandriamarondraibe-bit/Gargote-4346-3956 |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [X] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [X] Les rôles et la protection des routes fonctionnent
- [X] Les clients : liste, détail, création, modification et suppression avec confirmation
- [X] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [X] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** le `README` décrit encore surtout le niveau 1 (droits sur les clients) : il faut y ajouter les produits, les commandes et le tableau de bord. Le script `tests/suppressions.php` ne se lance pas seul (il dépend de `tests/run.php`).

---

## Vue d'ensemble

| #  | Étape                                         | Statut   | Date de fin |
| -- | ---------------------------------------------- | -------- | ----------- |
| 1  | Produits et catégories                        | Terminé | 11/12/2026  |
| 2  | Commandes et lignes de commande                | Terminé | 11/12/2026  |
| 3  | Tri, recherche et filtres                      | Terminé | 12/12/2026  |
| 4  | Formulaires complets                           | Terminé | 13/12/2026  |
| 5  | Suppression logique et suppression définitive | Terminé | 12/12/2026  |
| 6  | Tableau de bord                                | Terminé | 11/12/2026  |
| 7  | Profil et paramètres                          | Terminé | 12/12/2026  |
| 8  | Navigation et retours à l'utilisateur         | Terminé | 13/12/2026  |
| 9  | Design finalisé                               | Terminé | 14/12/2026  |
| 10 | Jalon final et démonstration                  | Terminé | 14/12/2026  |

---

## Étape 1 : Produits et catégories

| Fonction                                                            | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Tables `Category` et `Product` ajoutées au schéma             | [X]  | 08/12/2026 | ETU1                                     |
| Liste des produits avec leur catégorie                             | [X]  | 11/12/2026 | ETU2                                     |
| Détail d'un produit                                                | [X]  | 11/12/2026 | ETU2                                     |
| Création et modification d'un produit (prix, stock, catégorie)    | [X]  | 11/12/2026 | ETU2                                     |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [X]  | 11/12/2026 | ETU2                                     |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

- `Product.id_categorie` est une clé étrangère `NOT NULL` vers `Category` : un produit appartient toujours à une catégorie existante.
- Le prix est stocké en entier (ariary, sans décimales) avec `CHECK (prix >= 0)` : pas d'erreur d'arrondi et pas de prix négatif.
- Le stock est un entier `NOT NULL DEFAULT 0` avec `CHECK (stock >= 0)` ; `disponible` est limité à 0 ou 1.
- `UNIQUE (id_categorie, nom)` empêche deux produits du même nom dans une catégorie. Le nom n'est pas vide (`CHECK (length(trim(nom)) > 0)`) et la comparaison ignore la casse (`COLLATE NOCASE`).

---

## Étape 2 : Commandes et lignes de commande

| Fonction                                                                  | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Tables `Order` et `OrderLine` ajoutées au schéma                    | [ X] | 08/12/2026 | ETU 1                                    |
| Création d'une commande avec plusieurs lignes                            | [ X] | 11/12/2026 | ETU 1                                    |
| Prix unitaire copié dans la ligne (`unit_price`)                       | [X ] | 11/12/2026 | ETU 1                                    |
| Total de la commande recalculé à chaque modification des lignes         | [X ] | 11/12/2026 | ETU 1                                    |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ X] | 11/12/2026 | ETU 1                                    |
| Liste et détail d'une commande avec le client et les lignes              | [ X] | 11/12/2026 | ETU 1                                    |
| Un utilisateur ne modifie que ses propres commandes                       | [X ] | 11/12/2026 | ETU 1                                    |
| Annulation d'une commande par le gestionnaire                             | [ X] | 11/12/2026 | ETU 1                                    |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

le total est la somme quantité × prix unitaire des lignes, recalculée en SQL à chaque modification. Le prix est copié dans la ligne pour qu'un changement de prix du produit ne modifie pas les anciennes commandes.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

un utilisateur qui ouvre la commande n° 3, créée par le gestionnaire, reçoit une erreur 403 « Cette commande ne vous appartient pas.

---

## Étape 3 : Tri, recherche et filtres

| Fonction                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ----------------------------------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Tri par colonne sur l'ensemble des données (côté serveur)            | [x]  | 12/12/2026 | ETU2                                     |
| Recherche textuelle avec délai de déclenchement                       | [x]  | 12/12/2026 | ETU2                                     |
| Filtres (statut, date, catégorie)                                      | [x]  | 12/12/2026 | ETU2                                     |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x]  | 12/12/2026 | ETU2                                     |
| Message clair quand aucun résultat ne correspond                       | [x]  | 12/12/2026 | ETU2                                     |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

1. Sur la page Produits, le formulaire envoie la catégorie choisie dans l’URL avec la méthode GET.
2. Le contrôleur `ProductController` vérifie que l’identifiant reçu est un entier positif et le transmet au modèle `Product`.
3. Le modèle ajoute `AND p.id_categorie = :categorie` à la clause `WHERE` et lie l’identifiant à `:categorie` pour compter et lister les produits correspondants.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** 10 006 produits (10 000 ajoutés par une requête `WITH RECURSIVE` dans une copie de la base). Temps de réponse de la page `/produits` mesuré avec `curl` : environ 10 ms sans filtre, 10 ms triée par prix décroissant, 24 ms avec la recherche « test 99 » (111 résultats), 8 ms pour la page 40 filtrée par catégorie et triée par stock. La pagination côté serveur évite de charger toutes les lignes.

---

## Étape 4 : Formulaires complets

- [X] Message d'erreur affiché près du champ concerné
- [X] Saisie conservée après une erreur
- [X] Protection contre le double envoi (bouton désactivé ou jeton)
- [X] Validation côté serveur au moins aussi stricte que côté client
- [X] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire                                | Règles de validation                                                                    | Message d'erreur affiché                                                                                                                  |
| ----------------------------------------- | ---------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------ |
| Nouvelle commande                         | Client obligatoire et existant                                                           | « Choisissez un client. »                                                                                                                |
| Nouvelle commande / Modifier une commande | Chaque ligne : produit existant et disponible, quantité entre 1 et 99                   | « Choisissez un produit et une quantité entre 1 et 99. »                                                                                |
| Nouvelle commande / Modifier une commande | Au moins un produit                                                                      | « Ajoutez au moins un produit. »                                                                                                         |
| Nouvelle commande / Modifier une commande | Jeton CSRF valide                                                                        | « Le formulaire a expiré. Rechargez la page. »                                                                                          |
| Client (création et modification)        | Nom : 2 à 100 caractères                                                               | « Le nom doit contenir au moins deux caractères. » / « Le nom ne doit pas dépasser 100 caractères. »                                |
| Client (création et modification)        | E-mail : format valide, 254 caractères au plus                                          | « Saisissez une adresse e-mail valide. »                                                                                                 |
| Client (création et modification)        | Téléphone obligatoire, 30 caractères au plus, chiffres, espaces et + ( ) -            | « Le numéro de téléphone est obligatoire. » / « Utilisez uniquement des chiffres, espaces et signes + ( ) -. »                      |
| Produit (création et modification)       | Nom obligatoire, 150 caractères au plus, unique dans la catégorie (archives comprises) | « Le nom du produit est obligatoire. » / « Ce nom est déjà utilisé dans cette catégorie, y compris parmi les produits archivés. » |
| Produit (création et modification)       | Catégorie obligatoire et existante                                                      | « Sélectionnez une catégorie valide. »                                                                                                 |
| Produit (création et modification)       | Prix et stock : entiers positifs ou nuls ; description : 1000 caractères au plus        | « Le prix doit être un entier positif ou nul. » / « Le stock doit être un entier positif ou nul. »                                   |
| Profil                                    | Nom : au moins 2 caractères ; e-mail valide et non utilisé par un autre compte         | « Le nom doit contenir au moins 2 caractères. » / « Cette adresse e-mail est déjà utilisée. »                                      |
| Changement de mot de passe                | Ancien mot de passe correct ; nouveau : 8 caractères au moins ; confirmation identique  | « L’ancien mot de passe est incorrect. » / « Les deux mots de passe ne correspondent pas. »                                           |

La protection contre le double envoi est commune à tous les formulaires `POST` (`public/js/formulaires.js`) : au premier envoi, le bouton est désactivé et affiche « Envoi en cours… ». Le jeton CSRF est aussi vérifié côté serveur.

---

## Étape 5 : Suppression logique et suppression définitive

- [X] Champ `deleted_at` présent sur les entités concernées
- [X] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [X] Les listes et les recherches ignorent les lignes supprimées
- [X] Suppression définitive réservée à l'administrateur
- [X] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Le champ `supprime_le` joue le rôle de `deleted_at`. Le gestionnaire et l’administrateur peuvent archiver une fiche. Seul l’administrateur peut ensuite l’effacer définitivement après confirmation dans **Produits → Gérer les suppressions**.

- **Clients et produits** — Les commandes conservent leurs références pour préserver l’historique. Une commande liée bloque l’effacement définitif, même si elle est annulée. Un produit présent dans un brouillon ne peut pas être archivé tant que le brouillon en dépend.
- **Catégories** — Les produits actifs bloquent l’archivage de leur catégorie. Pour l’effacement définitif, même les produits archivés doivent avoir été déplacés ou effacés afin d’éviter les références orphelines.
- **Ingrédients** — Une recette liée bloque la suppression de l’ingrédient. L’effacement définitif d’un produit supprime en cascade ses associations dans `ProductIngredient` et conserve les ingrédients.

Les listes actives excluent les fiches archivées. Les contraintes d’unicité continuent à réserver les coordonnées des clients et les noms de produits archivés dans leur catégorie.

---

## Étape 6 : Tableau de bord

| Fonction                                     | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| -------------------------------------------- | ---- | ---------- | ---------------------------------------- |
| Commandes du jour                            | [ X] | 11/12/2026 | ETU 1                                    |
| Chiffre d'affaires                           | [X ] | 11/12/2026 | ETU 1                                    |
| Commandes en attente                         | [X ] | 11/12/2026 | ETU 1                                    |
| Choix de la période                         | [ X] | 11/12/2026 | ETU 1                                    |
| Graphique d'évolution adapté à la donnée | [X ] | 11/12/2026 | ETU 1                                    |
| Totaux identiques à ceux des listes         | [X]  | 11/12/2026 | ETU 1                                    |

**Type de graphique choisi et justification :** Diagramme en barres verticales, une barre par jour (chiffre d'affaires des commandes validées ou livrées). Les jours sont des périodes séparées et on compare des montants : les barres montrent bien la différence entre les jours, et un jour sans vente apparaît clairement à 0. Une courbe laisserait croire qu'il y a des ventes entre deux jours.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT o.id_commande, o.date_commande, o.montant_total,
       c.nom_complet AS client, s.code AS statut, s.libelle AS statut_libelle
FROM "Order" o
JOIN "Customer" c ON c.id_client = o.id_client
JOIN "Statut" s ON s.id_statut = o.id_statut
WHERE date(o.date_commande) >= ?
ORDER BY o.date_commande DESC, o.id_commande DESC;
```

Le nombre de commandes et le chiffre d'affaires sont calculés à partir de ces mêmes lignes : les totaux sont donc identiques à ceux de la liste.

---

## Étape 7 : Profil et paramètres

- [X] Modification du nom et de l'e-mail
- [X] Changement de mot de passe avec saisie de l'ancien
- [X] Aucun champ « rôle » accepté dans une requête de profil
- [X] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Connectée en utilisateur, j'ai envoyé le formulaire du profil (`POST /profil`) avec en plus les champs `role=administrateur` et `id_role=1`. Le nom et l'e-mail ont été modifiés, mais le rôle est resté « utilisateur » dans la table `User`, et l'accès au tableau de bord est toujours refusé (403). Le contrôleur ne lit que `nom_complet` et `email`, et la requête `UPDATE` ne modifie que ces deux colonnes.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [X] Fil d'Ariane sur les écrans de détail et de formulaire
- [X] Retour arrière et rafraîchissement sans perte de contexte
- [X] Message de succès et d'erreur après chaque action
- [X] Indicateur de chargement ou retour visuel après une action
- [X] État « liste vide » avec consigne
- [X] Aucune trace technique affichée à l'utilisateur
- [X] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** listes des clients, des produits et des commandes (le tri, la recherche, le filtre et la page sont dans l'adresse, donc conservés), fiche client, fiche produit, détail d'une commande, formulaires client, produit et commande, profil et tableau de bord (période dans l'adresse).

- Après un enregistrement, le serveur redirige (réponse 303) vers la fiche ou la liste : rafraîchir la page ne renvoie pas le formulaire, et le message de succès ne s'affiche qu'une fois (message flash en session).
- Si le navigateur restaure une page après un retour arrière, les boutons désactivés pendant l'envoi sont réactivés (événement `pageshow`).
- Fil d'Ariane ajouté sur le détail et le formulaire des commandes et sur la confirmation de suppression ; il existait déjà sur les écrans clients et produits.
- Une erreur inattendue affiche une page 500 simple (« Un problème est survenu ») ; le détail technique est écrit dans le journal du serveur seulement. Test : une route qui lance une exception renvoie le code 500 sans message ni trace dans la page.

---

## Étape 9 : Design finalisé

- [X] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages) : voir `docs/charte-graphique.md`
- [X] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [X] Contraste du texte vérifié avec un outil (valeur mesurée : texte principal 15,5:1 sur blanc, texte secondaire 6,8:1, texte blanc sur bouton rouge 6,0:1 — calcul WCAG, minimum demandé 4,5:1)
- [X] Affichage correct sur téléphone (testé en 390 px : menu sur deux lignes, tableaux qui défilent horizontalement, formulaires en pleine largeur)
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

Test auprès d'une personne extérieure au binôme pas encore réalisé : à faire avant la démonstration et à noter ici.

---

## Étape 10 : Jalon final et démonstration

- [X] Dépôt Git propre, avec un historique de commits lisible
- [X] `README` à jour (installation, lancement, comptes de démonstration)
- [X] `schema.sql` et `seed.sql` à jour
- [X] Maquettes et charte ajoutées au dépôt
- [X] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [X] S'inscrire, puis se connecter
- [X] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [X] Créer une commande de deux lignes pour ce client
- [X] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [X] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [X] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [X] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [X] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : `00843b9`**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé            | Demande faite (résumée)                                                                                                                                           | Vérification effectuée                                                                                                              | Modifications apportées au résultat                                                        |
| ------ | ------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| 8      | Claude Code (Claude Opus) | Vérifier ce qui manquait pour l'étape 8 et compléter : fil d'Ariane des commandes, protection contre le double envoi sur tous les formulaires, page d'erreur 500 | Lecture du code produit, `composer test`, test avec `curl` d'une route qui lance une exception (code 500, aucune trace affichée) | Script inline de `commande/nouvelle.php` remplacé par un script commun `formulaires.js` |
| 3      | Claude Code (Claude Opus) | Mesurer le temps des listes avec beaucoup de produits                                                                                                               | 10 000 produits ajoutés dans une copie de la base, temps relevés avec `curl`                                                      | Aucune modification du code de recherche                                                     |
| 4      | Claude Code (Claude Opus) | Relever les règles de validation de chaque contrôleur pour remplir le tableau                                                                                     | Comparaison avec les messages affichés dans les formulaires                                                                          | Tableau complété avec les messages réels                                                  |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Pour la page d'erreur 500, la première version appelait `Flight::render()` dans le gestionnaire d'erreur : la page renvoyait bien le code 500, mais le corps était vide. Repéré en testant avec `curl`. Correction : générer la page avec `Flight::view()->fetch()` puis l'écrire dans la réponse.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Le cache « retour arrière » du navigateur (bfcache) : quand on revient sur une page, le navigateur peut la réafficher telle qu'elle était, sans la recharger, avec un bouton encore désactivé. L'événement `pageshow` avec `persisted = true` permet de détecter ce cas et de remettre la page dans son état normal.

---

## Journal de séance

Une ligne par séance de travail.

| Date       | Durée   | Réalisé                                                                                                             | Reste à faire                                                               | Blocages                                                        |
| ---------- | -------- | --------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | --------------------------------------------------------------- |
| 08/12/2026 | Journée | Schéma : tables `Category`, `Product`, `Order`, `OrderLine`                                                  | Écrans produits et commandes                                                | —                                                              |
| 10/12/2026 | Matinée | Refonte du design                                                                                                     | Intégrer le design aux routes                                               | Conflits de fusion avec les routes                              |
| 11/12/2026 | Journée | Produits et catégories ; commandes, statuts, droits ; tableau de bord ; profil ; début du design                    | Tri et filtres, suppression logique                                          | —                                                              |
| 12/12/2026 | Journée | Tri, recherche et filtres ; suppression logique et définitive ; logo ; fin du profil ; démonstration de l'étape 10 | Étape 8, test extérieur                                                    | Fusion des filtres avec les actions de suppression des produits |
| 13/12/2026 | Séance  | Étape 4 complétée, étape 8 (fil d'Ariane, double envoi, page 500), test de volume                                 | Test du parcours par une personne extérieure, note de recherche, `README` | —                                                              |

---

## Répartition globale du travail

| Membre           | Principales contributions                                                                                                                                                            |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Membre 1 (ETU 1) | Schéma de la base, commandes et lignes de commande (total, statuts, droits, annulation), tableau de bord, profil et mot de passe, découpage des routes, début du design et charte |
| Membre 2 (ETU 2) | Produits et catégories, tri, recherche et filtres, suppression logique et définitive, refonte du design, logo, démonstration de l'étape 10                                       |

---

## Bilan du binôme

**Points réussis :** les règles métier sont appliquées côté serveur (prix copié dans la ligne, total recalculé, droits par rôle et par propriétaire, suppression logique) ; les listes restent rapides avec 10 000 produits ; les filtres et le tri sont conservés dans l'adresse.

**Difficultés principales du projet :** les fusions de branches (routes et design modifiés en même temps), et la règle à appliquer aux données liées lors des suppressions.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** GET pour lire et filtrer (paramètres dans l'adresse), POST pour modifier, suivi d'une redirection pour éviter le double envoi au rafraîchissement ; jeton CSRF ; requêtes préparées avec paramètres liés ; colonnes de tri choisies dans une liste autorisée ; contraintes `CHECK`, `UNIQUE` et clés étrangères dans SQLite.

**Points à reprendre avec l'enseignant :** le choix entre blocage et cascade pour l'effacement définitif des données liées, et le contenu attendu de la note de recherche.
