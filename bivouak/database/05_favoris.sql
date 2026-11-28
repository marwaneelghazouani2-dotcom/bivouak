-- ====================================================================
-- Favoris : FAVORI (BF-15)
-- Propriétaire : Lamiae
-- Extrait de la base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers database/01 à 05 s'exécutent dans l'ordre : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Compatible MySQL 8.0.16+ / MariaDB 10.5+.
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
