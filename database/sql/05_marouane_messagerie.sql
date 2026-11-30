-- ====================================================================
-- Messagerie et agent : CONVERSATION, MESSAGE, NOTIFICATION, JOURNAL_EMAIL
-- Propriétaire : Marouane
-- Base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers s'exécutent dans l'ordre des numéros : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Les données de démonstration vont à la fin.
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

-- Données de démonstration : Mehdi (client 1) écrit au partenaire de l'annonce 1 (Youssef)
INSERT INTO CONVERSATION (id_client, id_annonce) VALUES (1, 1);
INSERT INTO MESSAGE (id_conversation, num_message, contenu, expediteur_type) VALUES
 (1, 1, 'Bonjour, la tente est-elle disponible le week-end du 12 décembre ?', 'CLIENT'),
 (1, 2, 'Bonjour Mehdi, oui elle est libre à ces dates.', 'PARTENAIRE');
