# Schéma du modèle de données

Ce diagramme présente les 11 tables de l'application Gargote et leurs relations.

```mermaid
erDiagram
    Role ||--o{ User : "attribue"
    User ||--o{ Order : "saisit"
    Customer ||--o{ Order : "passe"
    Category ||--o{ Product : "contient"
    Product ||--o{ ProductIngredient : "utilise"
    Ingredient ||--o{ ProductIngredient : "compose"
    Statut ||--o{ Order : "definit"
    Order ||--o{ OrderLine : "contient"
    Product ||--o{ OrderLine : "apparait dans"
    User |o--o{ AuditLog : "realise"

    Role {
        INTEGER id_role PK
        TEXT nom UK
        TEXT description
    }

    User {
        INTEGER id_utilisateur PK
        INTEGER id_role FK
        TEXT nom_complet
        TEXT email UK
        TEXT mot_de_passe_hache
        INTEGER actif
    }

    Customer {
        INTEGER id_client PK
        TEXT nom_complet
        TEXT telephone UK
        TEXT email UK
        TEXT adresse
        TEXT supprime_le
    }

    Category {
        INTEGER id_categorie PK
        TEXT nom UK
        TEXT description
        TEXT supprime_le
    }

    Product {
        INTEGER id_produit PK
        INTEGER id_categorie FK
        TEXT nom
        TEXT description
        INTEGER prix
        INTEGER stock
        INTEGER disponible
        TEXT supprime_le
    }

    Ingredient {
        INTEGER id_ingredient PK
        TEXT nom UK
        TEXT supprime_le
    }

    ProductIngredient {
        INTEGER id_produit PK, FK
        INTEGER id_ingredient PK, FK
        REAL quantite
        TEXT unite
    }

    Statut {
        INTEGER id_statut PK
        TEXT code UK
        TEXT libelle UK
        TEXT description
    }

    Order {
        INTEGER id_commande PK
        INTEGER id_client FK
        INTEGER id_utilisateur FK
        INTEGER id_statut FK
        INTEGER montant_total
        TEXT note
        TEXT date_commande
    }

    OrderLine {
        INTEGER id_ligne_commande PK
        INTEGER id_commande FK
        INTEGER id_produit FK
        INTEGER quantite
        INTEGER prix_unitaire
    }

    AuditLog {
        INTEGER id_journal PK
        INTEGER id_utilisateur FK
        TEXT action
        TEXT type_entite
        INTEGER id_entite
        TEXT details
        TEXT date_action
    }
```

## Légende

- `PK` : clé primaire.
- `FK` : clé étrangère.
- `UK` : valeur unique.
- `||` : exactement un élément.
- `o{` : zéro, un ou plusieurs éléments.
- `|o` : zéro ou un élément.

La table `ProductIngredient` possède une clé primaire composée de `id_produit` et `id_ingredient`.

La description affichée sur la page de détail vient de `Product`. La liste des ingrédients est obtenue en reliant `Product`, `ProductIngredient` et `Ingredient`.
