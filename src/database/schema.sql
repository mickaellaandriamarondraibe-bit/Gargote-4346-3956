PRAGMA foreign_keys = OFF;

DROP TABLE IF EXISTS "UserPreference";
DROP TABLE IF EXISTS "EmailVerificationToken";
DROP TABLE IF EXISTS "OrderStatusHistory";
DROP TABLE IF EXISTS "AuditLog";
DROP TABLE IF EXISTS "OrderLine";
DROP TABLE IF EXISTS "Order";
DROP TABLE IF EXISTS "Statut";
DROP TABLE IF EXISTS "ProductIngredient";
DROP TABLE IF EXISTS "Ingredient";
DROP TABLE IF EXISTS "Product";
DROP TABLE IF EXISTS "Category";
DROP TABLE IF EXISTS "Customer";
DROP TABLE IF EXISTS "User";
DROP TABLE IF EXISTS "Role";
DROP TABLE IF EXISTS "PasswordResetToken";
DROP TABLE IF EXISTS "PasswordResetRequest";

PRAGMA foreign_keys = ON;

CREATE TABLE "Role" (
    id_role INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT COLLATE NOCASE NOT NULL UNIQUE
        CHECK (length(trim(nom)) > 0),
    description TEXT
);

CREATE TABLE "User" (
    id_utilisateur INTEGER PRIMARY KEY AUTOINCREMENT,
    id_role INTEGER NOT NULL,
    nom_complet TEXT NOT NULL
        CHECK (length(trim(nom_complet)) >= 2),
    email TEXT COLLATE NOCASE NOT NULL UNIQUE
        CHECK (instr(email, '@') > 1),
    mot_de_passe_hache TEXT NOT NULL
        CHECK (length(mot_de_passe_hache) > 0),
    actif INTEGER NOT NULL DEFAULT 1
        CHECK (actif IN (0, 1)),
    email_verifie_le TEXT DEFAULT NULL,
    FOREIGN KEY (id_role) REFERENCES "Role" (id_role)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE "Customer" (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_complet TEXT NOT NULL
        CHECK (length(trim(nom_complet)) >= 2),
    telephone TEXT NOT NULL UNIQUE
        CHECK (length(trim(telephone)) > 0),
    email TEXT COLLATE NOCASE UNIQUE
        CHECK (email IS NULL OR instr(email, '@') > 1),
    adresse TEXT,
    supprime_le TEXT DEFAULT NULL
);

CREATE TABLE "Category" (
    id_categorie INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT COLLATE NOCASE NOT NULL UNIQUE
        CHECK (length(trim(nom)) > 0),
    description TEXT,
    supprime_le TEXT DEFAULT NULL
);

CREATE TABLE "Product" (
    id_produit INTEGER PRIMARY KEY AUTOINCREMENT,
    id_categorie INTEGER NOT NULL,
    nom TEXT COLLATE NOCASE NOT NULL
        CHECK (length(trim(nom)) > 0),
    description TEXT,
    prix INTEGER NOT NULL
        CHECK (prix >= 0),
    stock INTEGER NOT NULL DEFAULT 0
        CHECK (stock >= 0),
    disponible INTEGER NOT NULL DEFAULT 1
        CHECK (disponible IN (0, 1)),
    supprime_le TEXT DEFAULT NULL,
    UNIQUE (id_categorie, nom),
    FOREIGN KEY (id_categorie) REFERENCES "Category" (id_categorie)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE "Ingredient" (
    id_ingredient INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT COLLATE NOCASE NOT NULL UNIQUE
        CHECK (length(trim(nom)) > 0),
    supprime_le TEXT DEFAULT NULL
);

CREATE TABLE "ProductIngredient" (
    id_produit INTEGER NOT NULL,
    id_ingredient INTEGER NOT NULL,
    quantite REAL NOT NULL
        CHECK (quantite > 0),
    unite TEXT NOT NULL
        CHECK (length(trim(unite)) > 0),
    PRIMARY KEY (id_produit, id_ingredient),
    FOREIGN KEY (id_produit) REFERENCES "Product" (id_produit)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    FOREIGN KEY (id_ingredient) REFERENCES "Ingredient" (id_ingredient)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE "Statut" (
    id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT COLLATE NOCASE NOT NULL UNIQUE
        CHECK (code IN ('draft', 'validated', 'delivered', 'cancelled')),
    libelle TEXT COLLATE NOCASE NOT NULL UNIQUE
        CHECK (length(trim(libelle)) > 0),
    description TEXT
);

CREATE TABLE "Order" (
    id_commande INTEGER PRIMARY KEY AUTOINCREMENT,
    id_client INTEGER NOT NULL,
    id_utilisateur INTEGER NOT NULL,
    id_statut INTEGER NOT NULL,
    montant_total INTEGER NOT NULL DEFAULT 0
        CHECK (montant_total >= 0),
    note TEXT,
    date_commande TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_client) REFERENCES "Customer" (id_client)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    FOREIGN KEY (id_utilisateur) REFERENCES "User" (id_utilisateur)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    FOREIGN KEY (id_statut) REFERENCES "Statut" (id_statut)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE "OrderLine" (
    id_ligne_commande INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_produit INTEGER NOT NULL,
    quantite INTEGER NOT NULL
        CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL
        CHECK (prix_unitaire >= 0),
    UNIQUE (id_commande, id_produit),
    FOREIGN KEY (id_commande) REFERENCES "Order" (id_commande)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES "Product" (id_produit)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE "AuditLog" (
    id_journal INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER,
    action TEXT NOT NULL
        CHECK (length(trim(action)) > 0),
    type_entite TEXT NOT NULL
        CHECK (length(trim(type_entite)) > 0),
    id_entite INTEGER,
    details TEXT,
    date_action TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES "User" (id_utilisateur)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);

CREATE INDEX idx_user_role
    ON "User" (id_role);

CREATE INDEX idx_product_categorie
    ON "Product" (id_categorie);

CREATE INDEX idx_order_client
    ON "Order" (id_client);

CREATE INDEX idx_order_utilisateur
    ON "Order" (id_utilisateur);

CREATE INDEX idx_order_statut
    ON "Order" (id_statut);

-- Historique des changements de statut d'une commande (niveau 3, étape 4).
CREATE TABLE "OrderStatusHistory" (
    id_historique INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_ancien_statut INTEGER NOT NULL,
    id_nouveau_statut INTEGER NOT NULL,
    id_utilisateur INTEGER,
    date_changement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_commande) REFERENCES "Order" (id_commande) ON DELETE CASCADE,
    FOREIGN KEY (id_ancien_statut) REFERENCES "Statut" (id_statut),
    FOREIGN KEY (id_nouveau_statut) REFERENCES "Statut" (id_statut),
    FOREIGN KEY (id_utilisateur) REFERENCES "User" (id_utilisateur) ON DELETE SET NULL
);

CREATE INDEX idx_historique_commande
    ON "OrderStatusHistory" (id_commande);

CREATE INDEX idx_order_date
    ON "Order" (date_commande);

CREATE INDEX idx_order_line_produit
    ON "OrderLine" (id_produit);

CREATE INDEX idx_audit_utilisateur
    ON "AuditLog" (id_utilisateur);

-- Mot de passe oublié (niveau 3, partie 1, étape 1).
CREATE TABLE "PasswordResetToken" (
    id_token INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL,
    token_hache TEXT NOT NULL UNIQUE,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expire_le TEXT NOT NULL,
    utilise_le TEXT DEFAULT NULL,
    FOREIGN KEY (id_utilisateur) REFERENCES "User" (id_utilisateur)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE INDEX idx_password_reset_user
    ON "PasswordResetToken" (id_utilisateur);

CREATE INDEX idx_password_reset_expiration
    ON "PasswordResetToken" (expire_le);

-- Demandes de réinitialisation, pour limiter leur nombre (3 par adresse et par heure).
CREATE TABLE "PasswordResetRequest" (
    id_demande INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT COLLATE NOCASE NOT NULL,
    demande_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_password_reset_request_email_date
    ON "PasswordResetRequest" (email, demande_le);

-- Vérification de l'adresse e-mail (niveau 3, partie 1, étape 2).
CREATE TABLE IF NOT EXISTS "EmailVerificationToken" (
    id_token INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL,
    type TEXT NOT NULL
        CHECK (type IN ('inscription', 'changement_email')),
    email_cible TEXT NOT NULL,
    token_hache TEXT NOT NULL UNIQUE,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expire_le TEXT NOT NULL,
    utilise_le TEXT DEFAULT NULL,
    FOREIGN KEY (id_utilisateur)
        REFERENCES "User" (id_utilisateur)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_email_verification_user
ON "EmailVerificationToken" (id_utilisateur, type);

CREATE INDEX IF NOT EXISTS idx_email_verification_expiration
ON "EmailVerificationToken" (expire_le);

-- Préférences de chaque utilisateur (niveau 3, partie 2, étape 3).
-- Une ligne par utilisateur au plus ; sans ligne, les valeurs par défaut s'appliquent (français, notifications actives).
CREATE TABLE "UserPreference" (
    id_utilisateur INTEGER PRIMARY KEY,
    langue TEXT NOT NULL DEFAULT 'fr'
        CHECK (langue IN ('fr', 'en')),
    notifications INTEGER NOT NULL DEFAULT 1
        CHECK (notifications IN (0, 1)),
    modifie_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES "User" (id_utilisateur)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);
