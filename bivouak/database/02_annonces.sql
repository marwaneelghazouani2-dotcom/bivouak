-- ====================================================================
-- Annonces : CATEGORIE, ANNONCE, PHOTO, OPTION_PREMIUM, ACTION_MODERATION
-- Propriétaire : Taha
-- Extrait de la base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers database/01 à 05 s'exécutent dans l'ordre : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Compatible MySQL 8.0.16+ / MariaDB 10.5+.
-- ====================================================================
SET NAMES utf8mb4;

CREATE TABLE CATEGORIE (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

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

CREATE TABLE ACTION_MODERATION (
    id_action INT AUTO_INCREMENT PRIMARY KEY,
    id_admin INT NOT NULL,
    type_action VARCHAR(50) NOT NULL,
    cible_type ENUM('annonce','evaluation_client','evaluation_partenaire','client','partenaire') NOT NULL,
    cible_id INT NOT NULL,
    motif TEXT,
    date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_admin) REFERENCES ADMINISTRATEUR(id_admin) ON DELETE RESTRICT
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

-- Annonces visibles dans la recherche et sur la carte : active ET partenaire non bloqué (RG3, RG6)

CREATE VIEW V_ANNONCE_VISIBLE AS
SELECT a.*
FROM ANNONCE a
JOIN PARTENAIRE p ON p.id_partenaire = a.id_partenaire
WHERE a.statut = 'Active' AND p.statut_compte = 'actif';

-- Annonces premium affichées sur la page d'accueil (BF-02, RG8)

CREATE VIEW V_ANNONCE_PREMIUM_ACTIVE AS
SELECT v.*, o.date_fin AS premium_jusqu_au
FROM V_ANNONCE_VISIBLE v
JOIN OPTION_PREMIUM o ON o.id_annonce = v.id_annonce
WHERE CURDATE() BETWEEN o.date_debut AND o.date_fin;

-- Catégories de départ (gérées ensuite par l'administrateur, BF-51)

INSERT INTO CATEGORIE (libelle, description) VALUES
 ('Camping', 'Tentes, sacs de couchage, réchauds, mobilier de camping'),
 ('Randonnée', 'Sacs à dos, bâtons, équipement de marche en montagne'),
 ('Sports nautiques', 'Kayaks, paddles, palmes, masques, combinaisons'),
 ('Vélo et cyclisme', 'Vélos, casques, accessoires de cyclisme'),
 ('Pêche', 'Cannes, moulinets, équipement de pêche'),
 ('Escalade', 'Cordes, harnais, chaussons, matériel d''escalade'),
 ('Sports de plage', 'Raquettes, ballons, parasols, jeux de plage'),
 ('Jeux de plein air', 'Pétanque, badminton, jeux de société extérieurs'),
 ('Sports d''hiver', 'Skis, snowboards, raquettes à neige');
