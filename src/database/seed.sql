PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- Comptes de démonstration : le mot de passe est Gargote123!
-- Seul son hash est enregistré dans la base.
INSERT INTO "Role" (id_role, nom, description) VALUES
    (1, 'visiteur', 'Personne non connectée'),
    (2, 'utilisateur', 'Employé qui saisit les commandes'),
    (3, 'gestionnaire', 'Responsable de l''activité de la gargote'),
    (4, 'administrateur', 'Responsable des comptes et des droits');

INSERT INTO "User" (
    id_utilisateur,
    id_role,
    nom_complet,
    email,
    mot_de_passe_hache,
    actif,
    email_verifie_le
) VALUES
    -- Comptes de démonstration : adresses déjà vérifiées, pour se connecter sans passer par le lien.
    (1, 4, 'Admin Gargote', 'admin@gargote.mg', '$2y$10$8doBpd8EfrBtnkbKwzr0ouNwTnhugL35LmYSH038hNAdWODwx4h2O', 1, '2026-12-08 08:00:00'),
    (2, 3, 'Soa Gestionnaire', 'gestionnaire@gargote.mg', '$2y$10$8doBpd8EfrBtnkbKwzr0ouNwTnhugL35LmYSH038hNAdWODwx4h2O', 1, '2026-12-08 08:00:00'),
    (3, 2, 'Tiana Mpiasa', 'utilisateur@gargote.mg', '$2y$10$8doBpd8EfrBtnkbKwzr0ouNwTnhugL35LmYSH038hNAdWODwx4h2O', 1, '2026-12-08 08:00:00');

INSERT INTO "Customer" (
    id_client,
    nom_complet,
    telephone,
    email,
    adresse
) VALUES
    (1, 'Jean Rakoto', '0340000001', 'jean.rakoto@example.com', 'Analakely'),
    (2, 'Fara Rasoanaivo', '0340000002', 'fara.rasoanaivo@example.com', 'Ankadifotsy'),
    (3, 'Miora Randria', '0340000003', NULL, 'Tsaralalana');

INSERT INTO "Category" (
    id_categorie,
    nom,
    description
) VALUES
    (1, 'Vary sy laoka', 'Riz accompagné de différents types de laoka'),
    (2, 'Sakafo maivana', 'Petits-déjeuners et goûters'),
    (3, 'Zava-pisotro', 'Boissons froides et chaudes'),
    (4, 'Desserts', 'Desserts et douceurs malgaches');

INSERT INTO "Product" (
    id_produit,
    id_categorie,
    nom,
    description,
    prix,
    stock,
    disponible
) VALUES
    (1, 1, 'Vary sy hen''omby ritra', 'Riz accompagné de viande de bœuf mijotée', 8000, 15, 1),
    (2, 1, 'Vary sy akoho sauce', 'Riz accompagné de poulet en sauce', 7500, 12, 1),
    (3, 1, 'Vary sy trondro endasina', 'Riz accompagné de poisson frit', 7000, 8, 1),
    (4, 2, 'Mofo gasy', 'Petit gâteau malgache préparé à base de riz', 1000, 30, 1),
    (5, 3, 'Jus de voasary', 'Jus d''orange frais', 3000, 10, 1),
    (6, 4, 'Koba ravina', 'Dessert malgache à base de riz et de banane', 2500, 10, 1);

INSERT INTO "Ingredient" (id_ingredient, nom) VALUES
    (1, 'Riz'),
    (2, 'Viande de bœuf'),
    (3, 'Poulet'),
    (4, 'Poisson'),
    (5, 'Tomate'),
    (6, 'Oignon'),
    (7, 'Huile'),
    (8, 'Sel'),
    (9, 'Farine de riz'),
    (10, 'Sucre'),
    (11, 'Orange'),
    (12, 'Eau'),
    (13, 'Banane'),
    (14, 'Arachide');

INSERT INTO "ProductIngredient" (
    id_produit,
    id_ingredient,
    quantite,
    unite
) VALUES
    (1, 1, 250, 'g'),
    (1, 2, 150, 'g'),
    (1, 5, 50, 'g'),
    (1, 6, 20, 'g'),
    (1, 7, 10, 'ml'),
    (1, 8, 2, 'g'),
    (2, 1, 250, 'g'),
    (2, 3, 150, 'g'),
    (2, 5, 60, 'g'),
    (2, 6, 20, 'g'),
    (2, 7, 10, 'ml'),
    (2, 8, 2, 'g'),
    (3, 1, 250, 'g'),
    (3, 4, 180, 'g'),
    (3, 7, 20, 'ml'),
    (3, 8, 2, 'g'),
    (4, 9, 100, 'g'),
    (4, 10, 20, 'g'),
    (4, 12, 80, 'ml'),
    (5, 11, 3, 'piece'),
    (5, 10, 10, 'g'),
    (5, 12, 100, 'ml'),
    (6, 9, 100, 'g'),
    (6, 10, 20, 'g'),
    (6, 13, 1, 'piece'),
    (6, 14, 30, 'g');

INSERT INTO "Statut" (id_statut, code, libelle, description) VALUES
    (1, 'draft', 'Brouillon', 'Commande en cours de saisie'),
    (2, 'validated', 'Validée', 'Commande confirmée'),
    (3, 'delivered', 'Livrée', 'Commande remise au client'),
    (4, 'cancelled', 'Annulée', 'Commande annulée');

INSERT INTO "Order" (
    id_commande,
    id_client,
    id_utilisateur,
    id_statut,
    montant_total,
    note,
    date_commande
) VALUES
    (1, 1, 3, 3, 19000, 'Commande à emporter', '2026-12-08 08:30:00'),
    (2, 2, 3, 2, 10500, 'Sans piment', '2026-12-08 09:15:00'),
    (3, 3, 2, 1, 7000, NULL, '2026-12-08 10:00:00');

INSERT INTO "OrderLine" (
    id_ligne_commande,
    id_commande,
    id_produit,
    quantite,
    prix_unitaire
) VALUES
    (1, 1, 1, 2, 8000),
    (2, 1, 5, 1, 3000),
    (3, 2, 2, 1, 7500),
    (4, 2, 4, 3, 1000),
    (5, 3, 3, 1, 7000);

INSERT INTO "AuditLog" (
    id_journal,
    id_utilisateur,
    action,
    type_entite,
    id_entite,
    details,
    date_action
) VALUES
    (1, 3, 'creation_commande', 'Order', 1, 'Création de la commande numéro 1', '2026-12-08 08:25:00'),
    (2, 3, 'livraison_commande', 'Order', 1, 'Commande numéro 1 livrée', '2026-12-08 08:45:00'),
    (3, 3, 'creation_commande', 'Order', 2, 'Création de la commande numéro 2', '2026-12-08 09:10:00');

-- Statuts : 1 brouillon, 2 validée, 3 livrée. Changements faits par le gestionnaire (2).
INSERT INTO "OrderStatusHistory" (
    id_commande,
    id_ancien_statut,
    id_nouveau_statut,
    id_utilisateur,
    date_changement
) VALUES
    (1, 1, 2, 2, '2026-12-08 08:35:00'),
    (1, 2, 3, 2, '2026-12-08 08:45:00'),
    (2, 1, 2, 2, '2026-12-08 09:20:00');

-- Préférences de démonstration : le gestionnaire lit l'application en anglais
-- et l'utilisateur a coupé les notifications. L'administrateur n'a pas de ligne :
-- il garde les valeurs par défaut (français, notifications actives).
INSERT INTO "UserPreference" (id_utilisateur, langue, notifications) VALUES
    (2, 'en', 1),
    (3, 'fr', 0);

COMMIT;
