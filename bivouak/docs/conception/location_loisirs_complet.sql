-- ====================================================================
-- BASE DE DONNÉES COMPLÈTE : Location de matériel de loisirs
-- Projet Programmation Web Avancée - ENSA Tétouan 2026-2027
-- Conforme au MCD/MLD validé (18 tables) et aux règles RG1 à RG24
-- Compatible MySQL 8.0.16+ / MariaDB 10.5+ (CHECK appliqués)
-- Contenu : 1) tables  2) index  3) triggers  4) vues  5) catégories
-- ====================================================================
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS location_loisirs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE location_loisirs;
CREATE TABLE CLIENT (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    surnom VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    nom_complet VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    secret_2fa VARCHAR(255),
    statut_compte ENUM('actif','bloque') DEFAULT 'actif',
    notifications_actives BOOLEAN DEFAULT TRUE,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE PARTENAIRE (
    id_partenaire INT AUTO_INCREMENT PRIMARY KEY,
    surnom VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    nom_complet VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    secret_2fa VARCHAR(255),
    statut_compte ENUM('actif','bloque') DEFAULT 'actif',
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE ADMINISTRATEUR (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    nom_complet VARCHAR(100) NOT NULL,
    secret_2fa VARCHAR(255)
) ENGINE=InnoDB;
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
CREATE TABLE PERIODE_INDISPONIBLE (
    id_periode INT AUTO_INCREMENT PRIMARY KEY,
    id_annonce INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(255),
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE CASCADE,
    CHECK (date_fin >= date_debut)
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
CREATE TABLE RESERVATION (
    id_reservation INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    id_annonce INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    avec_livraison BOOLEAN DEFAULT FALSE,
    frais_livraison DECIMAL(10,2) DEFAULT 0.00,
    prix_jour_applique DECIMAL(10,2) NOT NULL,
    statut ENUM('En attente','Confirmee','En cours','Terminee','Refusee','Annulee') DEFAULT 'En attente',
    date_demande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_confirmation DATETIME,
    date_envoi_formulaires DATETIME,
    FOREIGN KEY (id_client) REFERENCES CLIENT(id_client) ON DELETE RESTRICT,
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE RESTRICT,
    CHECK (date_fin >= date_debut),
    CHECK (prix_jour_applique > 0),
    CHECK (frais_livraison >= 0)
) ENGINE=InnoDB;
CREATE TABLE EVALUATION_CLIENT (
    id_eval_client INT AUTO_INCREMENT PRIMARY KEY,
    id_reservation INT NOT NULL UNIQUE,
    note_objet TINYINT NOT NULL,
    note_partenaire TINYINT NOT NULL,
    commentaire TEXT,
    date_evaluation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut_publication ENUM('En attente','Publie','Masque') DEFAULT 'En attente',
    date_publication DATETIME,
    FOREIGN KEY (id_reservation) REFERENCES RESERVATION(id_reservation) ON DELETE CASCADE,
    CHECK (note_objet BETWEEN 1 AND 5),
    CHECK (note_partenaire BETWEEN 1 AND 5)
) ENGINE=InnoDB;
CREATE TABLE EVALUATION_PARTENAIRE (
    id_eval_partenaire INT AUTO_INCREMENT PRIMARY KEY,
    id_reservation INT NOT NULL UNIQUE,
    note_client TINYINT NOT NULL,
    commentaire TEXT,
    date_evaluation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut_publication ENUM('En attente','Publie','Masque') DEFAULT 'En attente',
    date_publication DATETIME,
    FOREIGN KEY (id_reservation) REFERENCES RESERVATION(id_reservation) ON DELETE CASCADE,
    CHECK (note_client BETWEEN 1 AND 5)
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
CREATE TABLE JOURNAL_EMAIL (
    id_email INT AUTO_INCREMENT PRIMARY KEY,
    id_reservation INT,
    destinataire VARCHAR(150) NOT NULL,
    type_email VARCHAR(50) NOT NULL,
    sujet VARCHAR(255) NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut_envoi ENUM('envoye','echec','en_attente') DEFAULT 'en_attente',
    FOREIGN KEY (id_reservation) REFERENCES RESERVATION(id_reservation) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE CONVERSATION (
    id_conversation INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    id_annonce INT NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (id_client, id_annonce),
    FOREIGN KEY (id_client) REFERENCES CLIENT(id_client) ON DELETE CASCADE,
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE MESSAGE (
    id_conversation INT NOT NULL,
    num_message INT NOT NULL,
    contenu TEXT NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expediteur_type ENUM('CLIENT','PARTENAIRE') NOT NULL,
    lu BOOLEAN DEFAULT FALSE,
    PRIMARY KEY (id_conversation, num_message),
    FOREIGN KEY (id_conversation) REFERENCES CONVERSATION(id_conversation) ON DELETE CASCADE
) ENGINE=InnoDB;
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


-- ===== 2. Index de performance (recherche, carte, disponibilité) =====
CREATE INDEX idx_annonce_recherche ON ANNONCE (statut, ville, prix_jour);
CREATE INDEX idx_annonce_geo       ON ANNONCE (latitude, longitude);
CREATE INDEX idx_resa_dispo        ON RESERVATION (id_annonce, statut, date_debut, date_fin);
CREATE INDEX idx_premium_periode   ON OPTION_PREMIUM (id_annonce, date_debut, date_fin);

DELIMITER $$

-- ===== 3. Contrôles d'une réservation (RG9, RG10, RG13, BF-30) =====
CREATE PROCEDURE verifier_reservation(
    IN p_id_reservation INT, IN p_id_annonce INT,
    IN p_debut DATE, IN p_fin DATE,
    IN p_statut VARCHAR(20), IN p_livraison BOOLEAN)
BEGIN
    DECLARE v_statut_annonce VARCHAR(20);
    DECLARE v_livraison_ok BOOLEAN;

    -- Une réservation refusée ou annulée libère les dates : pas de contrôle
    IF p_statut NOT IN ('Refusee', 'Annulee') THEN

        SELECT statut, livraison_possible INTO v_statut_annonce, v_livraison_ok
        FROM ANNONCE WHERE id_annonce = p_id_annonce;

        IF v_statut_annonce <> 'Active' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Annonce non active : réservation impossible';
        END IF;

        -- RG10 : dates comprises dans la période de disponibilité
        IF NOT EXISTS (SELECT 1 FROM ANNONCE
                       WHERE id_annonce = p_id_annonce
                         AND date_debut_dispo <= p_debut AND date_fin_dispo >= p_fin) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Dates hors de la période de disponibilité (RG10)';
        END IF;

        -- BF-30 : dates bloquées par le partenaire
        IF EXISTS (SELECT 1 FROM PERIODE_INDISPONIBLE
                   WHERE id_annonce = p_id_annonce
                     AND date_debut <= p_fin AND date_fin >= p_debut) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Dates bloquées par le partenaire';
        END IF;

        -- RG9 : pas de chevauchement avec une autre réservation active
        IF EXISTS (SELECT 1 FROM RESERVATION
                   WHERE id_annonce = p_id_annonce
                     AND id_reservation <> p_id_reservation
                     AND statut IN ('En attente','Confirmee','En cours','Terminee')
                     AND date_debut <= p_fin AND date_fin >= p_debut) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Chevauchement avec une autre réservation (RG9)';
        END IF;

        -- RG13 : livraison seulement si le partenaire l'accepte
        IF p_livraison AND NOT v_livraison_ok THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Livraison non proposée pour cet objet (RG13)';
        END IF;
    END IF;
END$$

CREATE TRIGGER trg_reservation_bi BEFORE INSERT ON RESERVATION FOR EACH ROW
BEGIN
    CALL verifier_reservation(0, NEW.id_annonce, NEW.date_debut, NEW.date_fin,
                              NEW.statut, NEW.avec_livraison);
END$$

CREATE TRIGGER trg_reservation_bu BEFORE UPDATE ON RESERVATION FOR EACH ROW
BEGIN
    CALL verifier_reservation(OLD.id_reservation, NEW.id_annonce, NEW.date_debut,
                              NEW.date_fin, NEW.statut, NEW.avec_livraison);
END$$

-- ===== 4. Option premium : annonce active, une seule période à la fois (RG8) =====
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

-- ===== 5. Évaluation seulement après une location terminée (CU6, CU12) =====
CREATE TRIGGER trg_eval_client_bi BEFORE INSERT ON EVALUATION_CLIENT FOR EACH ROW
BEGIN
    IF (SELECT statut FROM RESERVATION WHERE id_reservation = NEW.id_reservation) <> 'Terminee' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Évaluation possible seulement pour une réservation terminée';
    END IF;
END$$

CREATE TRIGGER trg_eval_partenaire_bi BEFORE INSERT ON EVALUATION_PARTENAIRE FOR EACH ROW
BEGIN
    IF (SELECT statut FROM RESERVATION WHERE id_reservation = NEW.id_reservation) <> 'Terminee' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Évaluation possible seulement pour une réservation terminée';
    END IF;
END$$

DELIMITER ;

-- ===== 6. Vues : données calculées, non stockées (RG11, RG20) =====
CREATE VIEW V_RESERVATION_MONTANT AS
SELECT r.*,
       DATEDIFF(r.date_fin, r.date_debut) + 1 AS nb_jours,
       (DATEDIFF(r.date_fin, r.date_debut) + 1) * r.prix_jour_applique
         + r.frais_livraison AS montant_total
FROM RESERVATION r;

CREATE VIEW V_NOTE_PARTENAIRE AS
SELECT a.id_partenaire, ROUND(AVG(e.note_partenaire), 2) AS note_moyenne, COUNT(*) AS nb_avis
FROM EVALUATION_CLIENT e
JOIN RESERVATION r ON r.id_reservation = e.id_reservation
JOIN ANNONCE a     ON a.id_annonce     = r.id_annonce
WHERE e.statut_publication = 'Publie'
GROUP BY a.id_partenaire;

CREATE VIEW V_NOTE_ANNONCE AS
SELECT r.id_annonce, ROUND(AVG(e.note_objet), 2) AS note_moyenne, COUNT(*) AS nb_avis
FROM EVALUATION_CLIENT e
JOIN RESERVATION r ON r.id_reservation = e.id_reservation
WHERE e.statut_publication = 'Publie'
GROUP BY r.id_annonce;

CREATE VIEW V_NOTE_CLIENT AS
SELECT r.id_client, ROUND(AVG(e.note_client), 2) AS note_moyenne, COUNT(*) AS nb_avis
FROM EVALUATION_PARTENAIRE e
JOIN RESERVATION r ON r.id_reservation = e.id_reservation
WHERE e.statut_publication = 'Publie'
GROUP BY r.id_client;

-- Annonces visibles dans la recherche et sur la carte :
-- active ET partenaire non bloqué (RG3, RG6)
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

-- ===== 7. Catégories de départ (gérées ensuite par l'administrateur, BF-51) =====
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
