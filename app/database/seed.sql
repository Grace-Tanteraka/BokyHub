INSERT INTO role (id, nom) VALUES
(1, 'utilisateur'),
(2, 'gestionnaire'),
(3, 'administrateur');

INSERT INTO langue (id, code, libelle) VALUES
(1, 'fr', 'Français'),
(2, 'en', 'English');

INSERT INTO etat_exemplaire (id, nom) VALUES
(1, 'disponible'),
(2, 'emprunte'),
(3, 'indisponible');

-- Mot de passe:
-- admin : admin123
-- gestionnaire : gest123
-- utilisateur : user123
INSERT INTO utilisateur (id, nom, email, mot_de_passe, id_role, id_langue, notifications, actif) VALUES
(1, 'Admin BokyHub', 'admin@bokyhub.mg',  '$2y$10$WSJ.1Onv9ZIMQbnQOxWMmOlyNW9TJ.btQWJXCmz1w6K1SgvfUij9a', 3, 1, 1, 1),
(2, 'Rasoa',         'rasoa@bokyhub.mg',  '$2y$10$wivOQWUc18L.vmylzfGG8evwdALplUXo1oty4evRCkaQ.AsPJ3IEu', 2, 1, 1, 1),
(3, 'Rakoto',        'rakoto@bokyhub.mg', '$2y$10$IUiL55LtgOWh/YxTOE1euut70ltxT7S.IG9HT8KtMCTN5RSF.2e/C', 1, 1, 1, 1),
(4, 'Andry',         'andry@bokyhub.mg',  '$2y$10$IUiL55LtgOWh/YxTOE1euut70ltxT7S.IG9HT8KtMCTN5RSF.2e/C', 1, 2, 0, 1),
(5, 'Fanja',         'fanja@bokyhub.mg',  '$2y$10$IUiL55LtgOWh/YxTOE1euut70ltxT7S.IG9HT8KtMCTN5RSF.2e/C', 1, 1, 1, 0);

UPDATE utilisateur SET email_verified_at = CURRENT_TIMESTAMP;

INSERT INTO categorie (id, nom) VALUES
(1, 'Roman'),
(2, 'Science-fiction'),
(3, 'Histoire'),
(4, 'Informatique'),
(5, 'Jeunesse');

INSERT INTO livre (id, titre, auteur, annee, prix, id_categorie, supprime, date_suppression) VALUES
(1,  'Les Misérables',                  'Victor Hugo',              1862, 25000.00, 1, 0, NULL),
(2,  'L''Étranger',                     'Albert Camus',             1942, 18000.00, 1, 0, NULL),
(3,  'Dune',                            'Frank Herbert',            1965, 30000.00, 2, 0, NULL),
(4,  'Fondation',                       'Isaac Asimov',             1951, 28000.00, 2, 0, NULL),
(5,  'Sapiens',                         'Yuval Noah Harari',        2011, 32000.00, 3, 0, NULL),
(6,  'Histoire de Madagascar',          'Hubert Deschamps',         1960, 27000.00, 3, 0, NULL),
(7,  'Clean Code',                      'Robert C. Martin',         2008, 45000.00, 4, 0, NULL),
(8,  'Introduction à l''algorithmique', 'Thomas H. Cormen',         1990, 50000.00, 4, 0, NULL),
(9,  'Le Petit Prince',                 'Antoine de Saint-Exupéry', 1943, 15000.00, 5, 0, NULL),
(10, 'Vendredi ou la Vie sauvage',      'Michel Tournier',          1971, 16000.00, 5, 1, date('now', '-10 days'));

-- ------------------------------------------------------------
-- Exemplaires
-- États : 1 disponible, 2 emprunté, 3 indisponible
-- ------------------------------------------------------------
INSERT INTO exemplaire (id, id_livre, code, id_etat) VALUES
(1,  1,  'BK-0001', 2),
(2,  1,  'BK-0002', 2),
(3,  2,  'BK-0003', 1),
(4,  3,  'BK-0004', 2),
(5,  3,  'BK-0005', 1),
(6,  4,  'BK-0006', 1),
(7,  5,  'BK-0007', 1),
(8,  6,  'BK-0008', 1),
(9,  7,  'BK-0009', 2),
(10, 7,  'BK-0010', 1),
(11, 8,  'BK-0011', 1),
(12, 9,  'BK-0012', 2),
(13, 9,  'BK-0013', 1),
(14, 10, 'BK-0014', 3);

INSERT INTO emprunt (id, id_utilisateur, date_emprunt, date_retour_prevue, date_retour_reelle, status) VALUES
(1, 3, date('now', '-20 days'), date('now', '-6 days'),  NULL, 'delivered'),
(2, 4, date('now', '-3 days'),  date('now', '+11 days'), NULL, 'delivered'),
(3, 3, date('now', '-5 days'),  date('now', '+9 days'),  NULL, 'delivered'),
(4, 4, date('now', '-1 days'),  date('now', '+13 days'), NULL, 'delivered'),
(5, 3, date('now', '-30 days'), date('now', '-16 days'), date('now', '-18 days'), 'delivered'),
(6, 4, date('now', '-40 days'), date('now', '-26 days'), date('now', '-27 days'), 'delivered');

INSERT INTO detail_emprunt (id, id_emprunt, id_exemplaire, unit_price) VALUES
(1, 1, 4, 30000.00),
(2, 1, 2, 25000.00),
(3, 2, 1, 25000.00),
(4, 3, 9, 45000.00),
(5, 4, 12, 15000.00),
(6, 5, 3, 18000.00),
(7, 6, 7, 32000.00);

UPDATE emprunt
SET total_price = (
    SELECT COALESCE(SUM(unit_price), 0)
    FROM detail_emprunt
    WHERE id_emprunt = emprunt.id
);

INSERT INTO journal (id_utilisateur, action, cible, date_action) VALUES
(2, 'suppression_logique', 'livre #10', datetime('now', '-10 days'));