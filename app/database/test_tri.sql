
BEGIN TRANSACTION;

WITH RECURSIVE nombres(n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM nombres WHERE n < 100000
)
INSERT INTO livre (
    titre,
    auteur,
    annee,
    id_categorie,
    supprime,
    date_suppression
)
SELECT
    CASE
        WHEN n % 100 = 0 THEN 'Soleil et univers ' || n
        WHEN n % 100 = 1 THEN 'Programmation avancée ' || n
        ELSE 'Livre de test ' || n
    END,
    'Auteur test ' || n,
    1900 + (n % 127),
    1 + (n % 5),
    0,
    NULL
FROM nombres;

-- Générer un exemplaire disponible par livre ajouté

INSERT INTO exemplaire (id_livre, code, id_etat)
SELECT
    id,
    'TEST-' || id,
    1
FROM livre
WHERE id > (
    SELECT COALESCE(MAX(id), 0) - 99999
    FROM livre
);

COMMIT;
