-- ====================================================================
-- Espace public : FAVORI et vues de la recherche et de l'accueil
-- Propriétaire : Lina
-- Base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers s'exécutent dans l'ordre des numéros : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Les données de démonstration vont à la fin.
-- ====================================================================
SET NAMES utf8mb4;

CREATE TABLE FAVORI (
    id_client INT NOT NULL,
    id_annonce INT NOT NULL,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_client, id_annonce),
    FOREIGN KEY (id_client) REFERENCES CLIENT(id_client) ON DELETE CASCADE,
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Annonces visibles dans la recherche et sur la carte : active ET partenaire non bloqué (RG3, RG6)

CREATE VIEW V_ANNONCE_VISIBLE AS
SELECT a.*
FROM ANNONCE a
JOIN PARTENAIRE p ON p.id_partenaire = a.id_partenaire
WHERE a.statut = 'Active' AND p.statut_compte = 'actif';

-- Annonces premium affichées sur l'accueil (BF-02, RG8)

CREATE VIEW V_ANNONCE_PREMIUM_ACTIVE AS
SELECT v.*, o.date_fin AS premium_jusqu_au
FROM V_ANNONCE_VISIBLE v
JOIN OPTION_PREMIUM o ON o.id_annonce = v.id_annonce
WHERE CURDATE() BETWEEN o.date_debut AND o.date_fin;
