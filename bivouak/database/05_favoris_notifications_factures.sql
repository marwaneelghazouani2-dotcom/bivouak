-- ====================================================================
-- Favoris, notifications, factures : FAVORI (BF-15), NOTIFICATION (BF-13, BF-45), FACTURE (BF-48)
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

CREATE TABLE NOTIFICATION (
    id_notification INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    id_annonce INT,
    type VARCHAR(50) NOT NULL,
    contenu TEXT NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    lue BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (id_client) REFERENCES CLIENT(id_client) ON DELETE CASCADE,
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE FACTURE (
    id_facture INT AUTO_INCREMENT PRIMARY KEY,
    id_reservation INT NOT NULL UNIQUE,
    numero VARCHAR(50) NOT NULL UNIQUE,
    date_emission DATE NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    chemin_pdf VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_reservation) REFERENCES RESERVATION(id_reservation) ON DELETE RESTRICT
) ENGINE=InnoDB;
