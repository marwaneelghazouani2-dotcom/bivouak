-- ====================================================================
-- Réservations : PERIODE_INDISPONIBLE, RESERVATION (RG9 à RG14, BF-30)
-- Propriétaire : Ilyass
-- Extrait de la base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers database/01 à 05 s'exécutent dans l'ordre : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Compatible MySQL 8.0.16+ / MariaDB 10.5+.
-- ====================================================================
SET NAMES utf8mb4;

CREATE TABLE PERIODE_INDISPONIBLE (
    id_periode INT AUTO_INCREMENT PRIMARY KEY,
    id_annonce INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif VARCHAR(255),
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE CASCADE,
    CHECK (date_fin >= date_debut)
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

-- Index de disponibilité

CREATE INDEX idx_resa_dispo        ON RESERVATION (id_annonce, statut, date_debut, date_fin);

-- Contrôles d'une réservation (RG9, RG10, RG13, BF-30)

DELIMITER $$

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
    -- Contrôle seulement si les dates, l'annonce ou la livraison changent, ou si une
    -- réservation refusée/annulée redevient active. Un simple changement de statut
    -- (Confirmee -> En cours -> Terminee) reste possible même si l'annonce a été
    -- archivée entre-temps : les réservations confirmées restent valables (RG6).
    IF NEW.date_debut <> OLD.date_debut
       OR NEW.date_fin <> OLD.date_fin
       OR NEW.id_annonce <> OLD.id_annonce
       OR NEW.avec_livraison <> OLD.avec_livraison
       OR (OLD.statut IN ('Refusee', 'Annulee') AND NEW.statut NOT IN ('Refusee', 'Annulee')) THEN
        CALL verifier_reservation(OLD.id_reservation, NEW.id_annonce, NEW.date_debut,
                                  NEW.date_fin, NEW.statut, NEW.avec_livraison);
    END IF;
END$$

DELIMITER ;

-- Montant d'une location (RG11)

CREATE VIEW V_RESERVATION_MONTANT AS
SELECT r.*,
       DATEDIFF(r.date_fin, r.date_debut) + 1 AS nb_jours,
       (DATEDIFF(r.date_fin, r.date_debut) + 1) * r.prix_jour_applique
         + r.frais_livraison AS montant_total
FROM RESERVATION r;
