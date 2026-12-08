
## 1. `Role` — table supplémentaire

| Colonne         | Type        | Contraintes                       |
| --------------- | ----------- | --------------------------------- |
| `id_role`     | `INTEGER` | Clé primaire, auto-incrémentée |
| `nom`         | `TEXT`    | Obligatoire et unique             |
| `description` | `TEXT`    | Facultatif                        |

Valeurs : `visiteur`, `utilisateur`, `gestionnaire`, `administrateur`.

## 2. `User` — table obligatoire

| Colonne                | Type        | Contraintes                                           |
| ---------------------- | ----------- | ----------------------------------------------------- |
| `id_utilisateur`     | `INTEGER` | Clé primaire, auto-incrémentée                     |
| `id_role`            | `INTEGER` | Clé étrangère vers `Role(id_role)`, obligatoire  |
| `nom_complet`        | `TEXT`    | Obligatoire, au moins 2 caractères                   |
| `email`              | `TEXT`    | Obligatoire et unique                                 |
| `mot_de_passe_hache` | `TEXT`    | Obligatoire, jamais de mot de passe en clair          |
| `actif`              | `INTEGER` | Obligatoire, `0` ou `1`, valeur par défaut `1` |

Un visiteur n’a normalement pas de compte dans `User`.

## 3. `Customer` — table obligatoire

| Colonne         | Type        | Contraintes                                      |
| --------------- | ----------- | ------------------------------------------------ |
| `id_client`   | `INTEGER` | Clé primaire, auto-incrémentée                |
| `nom_complet` | `TEXT`    | Obligatoire, au moins 2 caractères              |
| `telephone`   | `TEXT`    | Obligatoire et unique                            |
| `email`       | `TEXT`    | Facultatif, mais unique s’il est renseigné     |
| `adresse`     | `TEXT`    | Facultatif                                       |
| `supprime_le` | `TEXT`    | Facultatif, utilisé pour la suppression logique |

Un client supprimé reste dans la base pour conserver ses anciennes commandes.

## 4. `Category` — table obligatoire

| Colonne          | Type        | Contraintes                                      |
| ---------------- | ----------- | ------------------------------------------------ |
| `id_categorie` | `INTEGER` | Clé primaire, auto-incrémentée                |
| `nom`          | `TEXT`    | Obligatoire et unique                            |
| `description`  | `TEXT`    | Facultatif                                       |
| `supprime_le`  | `TEXT`    | Facultatif, utilisé pour la suppression logique |

Exemples : plats principaux, boissons, desserts et accompagnements.

## 5. `Product` — table obligatoire

| Colonne          | Type        | Contraintes                                                   |
| ---------------- | ----------- | ------------------------------------------------------------- |
| `id_produit`   | `INTEGER` | Clé primaire, auto-incrémentée                             |
| `id_categorie` | `INTEGER` | Clé étrangère vers `Category(id_categorie)`, obligatoire |
| `nom`          | `TEXT`    | Obligatoire                                                   |
| `description`  | `TEXT`    | Facultatif                                                    |
| `prix`         | `INTEGER` | Obligatoire, montant en ariary supérieur ou égal à `0`   |
| `stock`        | `INTEGER` | Obligatoire, supérieur ou égal à `0`, défaut `0`      |
| `disponible`   | `INTEGER` | Obligatoire, `0` ou `1`, défaut `1`                    |
| `supprime_le`  | `TEXT`    | Facultatif, utilisé pour la suppression logique              |

Le couple `id_categorie` + `nom` doit être unique.

Lorsqu'un utilisateur ouvre le détail d'un produit, sa description vient de `Product` et sa liste d'ingrédients est obtenue grâce à `ProductIngredient`.

## 6. `Ingredient` — table supplémentaire

Cette table contient les ingrédients utilisés pour préparer les produits de la gargote.

| Colonne           | Type        | Contraintes                                      |
| ----------------- | ----------- | ------------------------------------------------ |
| `id_ingredient` | `INTEGER` | Clé primaire, auto-incrémentée                |
| `nom`           | `TEXT`    | Obligatoire et unique                            |
| `supprime_le`   | `TEXT`    | Facultatif, utilisé pour la suppression logique |

Exemples : riz, viande de bœuf, poulet, poisson, tomate, oignon, huile et sel.

Un ingrédient supprimé logiquement reste associé aux anciennes fiches de produits, mais il ne peut plus être ajouté à un nouveau produit.

## 7. `ProductIngredient` — table supplémentaire

Cette table relie les produits à leurs ingrédients. Un produit peut contenir plusieurs ingrédients et un ingrédient peut être utilisé dans plusieurs produits.

| Colonne           | Type        | Contraintes                                                      |
| ----------------- | ----------- | ---------------------------------------------------------------- |
| `id_produit`    | `INTEGER` | Clé étrangère vers `Product(id_produit)`, obligatoire       |
| `id_ingredient` | `INTEGER` | Clé étrangère vers `Ingredient(id_ingredient)`, obligatoire |
| `quantite`      | `REAL`    | Obligatoire, strictement supérieure à `0`                    |
| `unite`         | `TEXT`    | Obligatoire, par exemple `g`, `kg`, `ml` ou `piece`      |

La clé primaire est composée de `id_produit` et `id_ingredient`. Le même ingrédient ne peut donc apparaître qu'une seule fois dans un produit.

Exemple : le produit « Vary sy hen'omby ritra » peut être lié au riz, à la viande de bœuf, à la tomate, à l'oignon, à l'huile et au sel.

## 8. `Statut` — table supplémentaire

Cette table contient les différents états possibles d'une commande.

| Colonne         | Type        | Contraintes                       |
| --------------- | ----------- | --------------------------------- |
| `id_statut`   | `INTEGER` | Clé primaire, auto-incrémentée |
| `code`        | `TEXT`    | Obligatoire et unique             |
| `libelle`     | `TEXT`    | Obligatoire et unique             |
| `description` | `TEXT`    | Facultatif                        |

Valeurs prévues :

| `code`      | `libelle` | Signification               |
| ------------- | ----------- | --------------------------- |
| `draft`     | Brouillon   | Commande en cours de saisie |
| `validated` | Validée    | Commande confirmée         |
| `delivered` | Livrée     | Commande remise au client   |
| `cancelled` | Annulée    | Commande annulée           |

## 9. `Order` — table obligatoire

| Colonne            | Type        | Contraintes                                                 |
| ------------------ | ----------- | ----------------------------------------------------------- |
| `id_commande`    | `INTEGER` | Clé primaire, auto-incrémentée                           |
| `id_client`      | `INTEGER` | Clé étrangère vers `Customer(id_client)`, obligatoire  |
| `id_utilisateur` | `INTEGER` | Clé étrangère vers `User(id_utilisateur)`, obligatoire |
| `id_statut`      | `INTEGER` | Clé étrangère vers `Statut(id_statut)`, obligatoire    |
| `montant_total`  | `INTEGER` | Obligatoire, supérieur ou égal à `0`, défaut `0`    |
| `note`           | `TEXT`    | Facultatif                                                  |
| `date_commande`  | `TEXT`    | Obligatoire, date et heure courantes par défaut            |

Chaque commande possède un seul statut. Une commande est annulée en lui associant le statut dont le code est `cancelled`, plutôt qu'en la supprimant.

## 10. `OrderLine` — table obligatoire

| Colonne               | Type        | Contraintes                                                |
| --------------------- | ----------- | ---------------------------------------------------------- |
| `id_ligne_commande` | `INTEGER` | Clé primaire, auto-incrémentée                          |
| `id_commande`       | `INTEGER` | Clé étrangère vers `Order(id_commande)`, obligatoire  |
| `id_produit`        | `INTEGER` | Clé étrangère vers `Product(id_produit)`, obligatoire |
| `quantite`          | `INTEGER` | Obligatoire, strictement supérieure à `0`              |
| `prix_unitaire`     | `INTEGER` | Obligatoire, supérieur ou égal à `0`                  |

Le couple `id_commande` + `id_produit` doit être unique. Le `prix_unitaire` conserve le prix du produit au moment de la commande.

## 11. `AuditLog` — table supplémentaire

| Colonne            | Type        | Contraintes                                                |
| ------------------ | ----------- | ---------------------------------------------------------- |
| `id_journal`     | `INTEGER` | Clé primaire, auto-incrémentée                          |
| `id_utilisateur` | `INTEGER` | Clé étrangère facultative vers `User(id_utilisateur)` |
| `action`         | `TEXT`    | Obligatoire                                                |
| `type_entite`    | `TEXT`    | Obligatoire                                                |
| `id_entite`      | `INTEGER` | Facultatif                                                 |
| `details`        | `TEXT`    | Facultatif                                                 |
| `date_action`    | `TEXT`    | Obligatoire, date et heure courantes par défaut           |

Exemples d’actions : connexion, création d’un client, modification d’un produit et annulation d’une commande.
