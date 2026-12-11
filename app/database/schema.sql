PRAGMA foreign_keys = ON;

CREATE TABLE role
(
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(255) UNIQUE NOT NULL
);

CREATE TABLE langue
(
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    code    VARCHAR(10) UNIQUE NOT NULL,
    libelle VARCHAR(255)
);

CREATE TABLE etat_exemplaire
(
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(255) UNIQUE NOT NULL
);

CREATE TABLE utilisateur
(
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    nom              VARCHAR(255) NOT NULL,
    email            VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe     VARCHAR(255) NOT NULL,          -- hachage (password_hash), jamais en clair
    id_role          INTEGER NOT NULL,
    id_langue        INTEGER NOT NULL,
    notifications    INTEGER NOT NULL DEFAULT 1,     -- 1 = oui, 0 = non (vérifié côté PHP)
    actif            INTEGER NOT NULL DEFAULT 1,     -- 0 = compte bloqué par l'administrateur
    tentatives_echec INTEGER NOT NULL DEFAULT 0,     -- limite de tentatives de connexion
    bloque_jusqua    TEXT,                           -- blocage temporaire (AAAA-MM-JJ HH:MM:SS)
    token_reset      VARCHAR(255),                   -- hachage SHA-256 du jeton de réinitialisation
    token_expire     TEXT,                           -- expiration du jeton
    email_verified_at TEXT,                          -- NULL tant que l'adresse courante n'est pas vérifiée
    pending_email   VARCHAR(255),                    -- nouvelle adresse, conservée en attente de confirmation
    email_verification_token VARCHAR(64),             -- hachage SHA-256 du jeton
    email_verification_expires TEXT,
    email_verification_sent_at TEXT,
    date_creation    TEXT NOT NULL DEFAULT CURRENT_DATE,
    FOREIGN KEY (id_role)   REFERENCES role (id)   ON DELETE RESTRICT,
    FOREIGN KEY (id_langue) REFERENCES langue (id) ON DELETE RESTRICT
);

CREATE TABLE password_reset_requests
(
    email_hash  VARCHAR(64) NOT NULL,
    requested_at TEXT NOT NULL
);

CREATE TABLE email_verification_requests
(
    email_hash  VARCHAR(64) NOT NULL,
    requested_at TEXT NOT NULL
);

CREATE TABLE categorie
(
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(255) UNIQUE NOT NULL
);

CREATE TABLE livre
(
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    titre            VARCHAR(255) NOT NULL,
    auteur           VARCHAR(255) NOT NULL,
    annee            INTEGER,                        -- année vérifiée côté PHP
    prix             DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (prix >= 0),
    seuil_stock      INTEGER CHECK (seuil_stock IS NULL OR seuil_stock > 0),
    id_categorie     INTEGER NOT NULL,
    supprime         INTEGER NOT NULL DEFAULT 0,     -- suppression logique : 1 = dans la corbeille
    date_suppression TEXT,
    FOREIGN KEY (id_categorie) REFERENCES categorie (id) ON DELETE RESTRICT
);

CREATE TABLE exemplaire
(
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    id_livre INTEGER NOT NULL,
    code     VARCHAR(50) UNIQUE NOT NULL,            -- ex. BK-0001
    id_etat  INTEGER NOT NULL,
    FOREIGN KEY (id_livre) REFERENCES livre (id)           ON DELETE RESTRICT,
    FOREIGN KEY (id_etat)  REFERENCES etat_exemplaire (id) ON DELETE RESTRICT
);

CREATE TABLE emprunt
(
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur     INTEGER NOT NULL,
    date_emprunt       TEXT NOT NULL DEFAULT CURRENT_DATE,
    date_retour_prevue TEXT NOT NULL,
    date_retour_reelle TEXT,
    status             VARCHAR(20) NOT NULL DEFAULT 'draft'
                       CHECK (status IN ('draft', 'validated', 'delivered', 'cancelled')),
    total_price        DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (total_price >= 0),
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id) ON DELETE RESTRICT
);

CREATE TABLE historique_statut_emprunt
(
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    id_emprunt     INTEGER NOT NULL,
    ancien_statut  VARCHAR(20),
    nouveau_statut VARCHAR(20) NOT NULL
                   CHECK (nouveau_statut IN ('draft', 'validated', 'delivered', 'cancelled')),
    id_utilisateur INTEGER,
    date_changement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (ancien_statut IS NULL OR ancien_statut IN ('draft', 'validated', 'delivered', 'cancelled')),
    FOREIGN KEY (id_emprunt) REFERENCES emprunt (id) ON DELETE CASCADE,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id) ON DELETE SET NULL
);

CREATE TABLE detail_emprunt
(
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    id_emprunt    INTEGER NOT NULL,
    id_exemplaire INTEGER NOT NULL,
    unit_price    DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (unit_price >= 0),
    UNIQUE (id_emprunt, id_exemplaire),
    FOREIGN KEY (id_emprunt)    REFERENCES emprunt (id)     ON DELETE CASCADE,
    FOREIGN KEY (id_exemplaire) REFERENCES exemplaire (id) ON DELETE RESTRICT
);

-- Journal d'audit des actions sensibles.
CREATE TABLE journal
(
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER,                          -- NULL autorisé si l'utilisateur est supprimé
    action         VARCHAR(100) NOT NULL,            -- ex. suppression_logique
    cible          VARCHAR(255) NOT NULL,            -- ex. livre #12
    date_action    TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id) ON DELETE SET NULL
);

CREATE INDEX idx_livre_titre         ON livre (titre);
CREATE INDEX idx_livre_categorie     ON livre (id_categorie);
CREATE INDEX idx_exemplaire_livre    ON exemplaire (id_livre);
CREATE INDEX idx_emprunt_utilisateur ON emprunt (id_utilisateur);
CREATE INDEX idx_emprunt_retour      ON emprunt (date_retour_prevue);
CREATE INDEX idx_historique_statut_emprunt_date ON historique_statut_emprunt (id_emprunt, date_changement, id);
CREATE INDEX idx_detail_emprunt_emprunt    ON detail_emprunt (id_emprunt);
CREATE INDEX idx_detail_emprunt_exemplaire ON detail_emprunt (id_exemplaire);
CREATE INDEX idx_utilisateur_token_reset ON utilisateur (token_reset);
CREATE INDEX idx_utilisateur_email_verification_token ON utilisateur (email_verification_token);
CREATE UNIQUE INDEX idx_utilisateur_pending_email ON utilisateur (pending_email) WHERE pending_email IS NOT NULL;
CREATE INDEX idx_password_reset_requests_email_date ON password_reset_requests (email_hash, requested_at);
CREATE INDEX idx_email_verification_requests_email_date ON email_verification_requests (email_hash, requested_at);
CREATE INDEX idx_journal_action ON journal (action);
CREATE INDEX idx_journal_id_utilisateur ON journal (id_utilisateur);
CREATE INDEX idx_journal_date_action ON journal (date_action);
