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

- [ ] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [ ] Les rôles et la protection des routes fonctionnent
- [ ] Les clients : liste, détail, création, modification et suppression avec confirmation
- [ ] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [ ] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| #  | Étape                                         | Statut   | Date de fin |
| -- | ---------------------------------------------- | -------- | ----------- |
| 1  | Produits et catégories                        | À faire | …          |
| 2  | Commandes et lignes de commande                | À faire | …          |
| 3  | Tri, recherche et filtres                      | À faire | …          |
| 4  | Formulaires complets                           | À faire | …          |
| 5  | Suppression logique et suppression définitive | À faire | …          |
| 6  | Tableau de bord                                | À faire | …          |
| 7  | Profil et paramètres                          | À faire | …          |
| 8  | Navigation et retours à l'utilisateur         | À faire | …          |
| 9  | Design finalisé                               | À faire | …          |
| 10 | Jalon final et démonstration                  | À faire | …          |

---

## Étape 1 : Produits et catégories

| Fonction                                                            | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------- | ---- | ---- | ---------------------------------------- |
| Tables `Category` et `Product` ajoutées au schéma             | [X]  | 08/12/2026   | ETU1                                       |
| Liste des produits avec leur catégorie                             | [X]  | 11/12/2026   | ETU2                                       |
| Détail d'un produit                                                | [X]  | 11/12/2026   | ETU2                                       |
| Création et modification d'un produit (prix, stock, catégorie)    | [X]  | 11/12/2026   | ETU2                                       |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [X]  | 11/12/2026   | ETU2                                       |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

…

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

| Fonction                                                                | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ----------------------------------------------------------------------- | ---- | ---- | ---------------------------------------- |
| Tri par colonne sur l'ensemble des données (côté serveur)            | [x]  | 12/12/2026 | ETU2 |
| Recherche textuelle avec délai de déclenchement                       | [x]  | 12/12/2026 | ETU2 |
| Filtres (statut, date, catégorie)                                      | [x]  | 12/12/2026 | ETU2 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x]  | 12/12/2026 | ETU2 |
| Message clair quand aucun résultat ne correspond                       | [x]  | 12/12/2026 | ETU2 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

1. Sur la page Produits, le formulaire envoie la catégorie choisie dans l’URL avec la méthode GET.
2. Le contrôleur `ProductController` vérifie que l’identifiant reçu est un entier positif et le transmet au modèle `Product`.
3. Le modèle ajoute `AND p.id_categorie = :categorie` à la clause `WHERE` et lie l’identifiant à `:categorie` pour compter et lister les produits correspondants.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [ ] Message d'erreur affiché près du champ concerné
- [ ] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [ ] Validation côté serveur au moins aussi stricte que côté client
- [ ] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire                                | Règles de validation                                                  | Message d'erreur affiché                                   |
| ----------------------------------------- | ---------------------------------------------------------------------- | ----------------------------------------------------------- |
| Nouvelle commande                         | Client obligatoire et existant                                         | « Choisissez un client. »                                 |
| Nouvelle commande / Modifier une commande | Chaque ligne : produit existant et disponible, quantité entre 1 et 99 | « Choisissez un produit et une quantité entre 1 et 99. » |
| Nouvelle commande / Modifier une commande | Au moins un produit                                                    | « Ajoutez au moins un produit. »                          |
| Nouvelle commande / Modifier une commande | Jeton CSRF valide                                                      | « Le formulaire a expiré. Rechargez la page. »           |
|                                           |                                                                        |                                                             |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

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

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [X] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages) : voir `docs/charte-graphique.md`
- [X] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [X] Contraste du texte vérifié avec un outil (valeur mesurée : texte principal 15,5:1 sur blanc, texte secondaire 6,8:1, texte blanc sur bouton rouge 6,0:1 — calcul WCAG, minimum demandé 4,5:1)
- [X] Affichage correct sur téléphone (testé en 390 px : menu sur deux lignes, tableaux qui défilent horizontalement, formulaires en pleine largeur)
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [X] Dépôt Git propre, avec un historique de commits lisible
- [X] `README` à jour (installation, lancement, comptes de démonstration)
- [X] `schema.sql` et `seed.sql` à jour
- [X] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [X] S'inscrire, puis se connecter
- [X] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [X] Créer une commande de deux lignes pour ce client
- [X] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [X] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [X] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [X] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [X] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : 8dcaa1f053299e530a670ef670bedb80ee837954**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
| ------ | -------------- | ------------------------- | ------------------------ | ------------------------------------- |
| …     | …             | …                        | …                       | …                                    |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ------ | --------- | -------------- | -------- |
| …   | …     | …        | …             | …       |

---

## Répartition globale du travail

| Membre           | Principales contributions |
| ---------------- | ------------------------- |
| Membre 1 (ETU 1) | …                        |
| Membre 2 (ETU 2) | …                        |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
