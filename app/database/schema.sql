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
    token_reset      VARCHAR(255),                   -- mot de passe oublié
    token_expire     TEXT,                           -- expiration du jeton
    date_creation    TEXT NOT NULL DEFAULT CURRENT_DATE,
    FOREIGN KEY (id_role)   REFERENCES role (id)   ON DELETE RESTRICT,
    FOREIGN KEY (id_langue) REFERENCES langue (id) ON DELETE RESTRICT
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
    id_exemplaire      INTEGER NOT NULL,
    id_utilisateur     INTEGER NOT NULL,
    date_emprunt       TEXT NOT NULL DEFAULT CURRENT_DATE,
    date_retour_prevue TEXT NOT NULL,
    date_retour_reelle TEXT,
    unit_price         DECIMAL(10, 2) NOT NULL DEFAULT 0 CHECK (unit_price >= 0),
    FOREIGN KEY (id_exemplaire)  REFERENCES exemplaire (id)  ON DELETE RESTRICT,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id) ON DELETE RESTRICT
);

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
CREATE INDEX idx_emprunt_exemplaire  ON emprunt (id_exemplaire);
CREATE INDEX idx_emprunt_retour      ON emprunt (date_retour_prevue);