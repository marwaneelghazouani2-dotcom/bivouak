-- ====================================================================
-- Agent et messagerie : CONVERSATION, MESSAGE, NOTIFICATION, EVALUATION_CLIENT, EVALUATION_PARTENAIRE, FACTURE, JOURNAL_EMAIL
-- Propriétaire : Marouane
-- Extrait de la base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers database/01 à 05 s'exécutent dans l'ordre : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Compatible MySQL 8.0.16+ / MariaDB 10.5+.
-- ====================================================================
SET NAMES utf8mb4;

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

-- Évaluation seulement après une location terminée (CU6, CU12)

DELIMITER $$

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

-- Notes moyennes, calculées sur les avis publiés (RG20)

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
