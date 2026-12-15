-- Mise à jour additive pour les bases déjà initialisées avec les anciens champs
-- d'évaluation. Ce script est réexécutable sans recréer les tables existantes.
SET NAMES utf8mb4;

ALTER TABLE EVALUATION_CLIENT
    ADD COLUMN IF NOT EXISTS criteres_objet JSON NULL,
    ADD COLUMN IF NOT EXISTS criteres_partenaire JSON NULL;

ALTER TABLE EVALUATION_PARTENAIRE
    ADD COLUMN IF NOT EXISTS criteres_client JSON NULL;

CREATE TABLE IF NOT EXISTS RECLAMATION (
    id_reclamation INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT,
    id_partenaire INT,
    id_conversation INT,
    motif VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    statut ENUM('Nouvelle','En cours','Traitee') DEFAULT 'Nouvelle',
    date_reclamation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_client) REFERENCES CLIENT(id_client) ON DELETE SET NULL,
    FOREIGN KEY (id_partenaire) REFERENCES PARTENAIRE(id_partenaire) ON DELETE SET NULL,
    FOREIGN KEY (id_conversation) REFERENCES CONVERSATION(id_conversation) ON DELETE SET NULL
) ENGINE=InnoDB;
