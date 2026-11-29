-- ====================================================================
-- Annonces : ANNONCE, PHOTO, OPTION_PREMIUM, PERIODE_INDISPONIBLE
-- Propriétaire : Taha
-- Base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers s'exécutent dans l'ordre des numéros : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Les données de démonstration vont à la fin.
-- ====================================================================
SET NAMES utf8mb4;

CREATE TABLE ANNONCE (
    id_annonce INT AUTO_INCREMENT PRIMARY KEY,
    id_partenaire INT NOT NULL,
    id_categorie INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    prix_jour DECIMAL(10,2) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    adresse_exacte TEXT,
    date_debut_dispo DATE NOT NULL,
    date_fin_dispo DATE NOT NULL,
    livraison_possible BOOLEAN DEFAULT FALSE,
    zone_livraison VARCHAR(255),
    tarif_livraison DECIMAL(10,2),
    statut ENUM('Active','Archivee','Supprimee') DEFAULT 'Active',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_partenaire) REFERENCES PARTENAIRE(id_partenaire) ON DELETE RESTRICT,
    FOREIGN KEY (id_categorie) REFERENCES CATEGORIE(id_categorie) ON DELETE RESTRICT,
    CHECK (prix_jour > 0),
    CHECK (date_fin_dispo >= date_debut_dispo),
    CHECK (livraison_possible = FALSE OR (zone_livraison IS NOT NULL AND tarif_livraison IS NOT NULL)),
    CHECK (tarif_livraison IS NULL OR tarif_livraison >= 0)
) ENGINE=InnoDB;

CREATE TABLE PHOTO (
    id_annonce INT NOT NULL,
    num_photo INT NOT NULL,
    url VARCHAR(255) NOT NULL,
    est_principale BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (id_annonce, num_photo),
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE OPTION_PREMIUM (
    id_premium INT AUTO_INCREMENT PRIMARY KEY,
    id_annonce INT NOT NULL,
    duree_jours INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE CASCADE,
    CHECK (duree_jours IN (7,15,30)),
    CHECK (date_fin = DATE_ADD(date_debut, INTERVAL duree_jours DAY))
) ENGINE=InnoDB;

CREATE TABLE PERIODE_INDISPONIBLE (
    id_periode INT AUTO_INCREMENT PRIMARY KEY,
    id_annonce INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(255),
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE CASCADE,
    CHECK (date_fin >= date_debut)
) ENGINE=InnoDB;

-- Index de recherche, de carte et de premium

CREATE INDEX idx_annonce_recherche ON ANNONCE (statut, ville, prix_jour);

CREATE INDEX idx_annonce_geo       ON ANNONCE (latitude, longitude);

CREATE INDEX idx_premium_periode   ON OPTION_PREMIUM (id_annonce, date_debut, date_fin);

-- Option premium : annonce active, une seule période à la fois (RG8)

DELIMITER $$

CREATE TRIGGER trg_premium_bi BEFORE INSERT ON OPTION_PREMIUM FOR EACH ROW
BEGIN
    IF (SELECT statut FROM ANNONCE WHERE id_annonce = NEW.id_annonce) <> 'Active' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Option premium réservée aux annonces actives';
    END IF;
    IF EXISTS (SELECT 1 FROM OPTION_PREMIUM
               WHERE id_annonce = NEW.id_annonce
                 AND date_debut <= NEW.date_fin AND date_fin >= NEW.date_debut) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Une option premium couvre déjà cette période (RG8)';
    END IF;
END$$

DELIMITER ;

-- Annonces de démonstration (partenaire 1)

INSERT INTO ANNONCE (id_partenaire, id_categorie, titre, description, prix_jour, ville, latitude, longitude, date_debut_dispo, date_fin_dispo, livraison_possible, zone_livraison, tarif_livraison) VALUES
 (1, 1, 'Tente 4 places Quechua', 'Tente familiale, double toit imperméable, deux chambres.', 80.00, 'Marrakech', 31.63470000, -8.00890000, '2026-12-01', '2027-01-31', TRUE, 'Marrakech et environs', 30.00),
 (1, 2, 'Sac à dos 65 L', 'Sac de randonnée avec housse de pluie.', 40.00, 'Imlil', 31.13720000, -7.91980000, '2026-12-01', '2027-02-28', FALSE, NULL, NULL);
