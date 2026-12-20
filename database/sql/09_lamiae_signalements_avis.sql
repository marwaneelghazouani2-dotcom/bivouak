-- Signalements des avis publiés par les clients ou les partenaires.
-- À exécuter après 06_lamiae_evaluations.sql (ou 08_lamiae_evaluations_upgrade.sql).
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS SIGNALEMENT_AVIS (
    id_signalement INT AUTO_INCREMENT PRIMARY KEY,
    id_eval_client INT NULL,
    id_eval_partenaire INT NULL,
    id_client INT NULL,
    id_partenaire INT NULL,
    motif VARCHAR(100) NOT NULL,
    description TEXT NULL,
    statut ENUM('Nouvelle','En cours','Traitee') DEFAULT 'Nouvelle',
    date_signalement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_eval_client) REFERENCES EVALUATION_CLIENT(id_eval_client) ON DELETE CASCADE,
    FOREIGN KEY (id_eval_partenaire) REFERENCES EVALUATION_PARTENAIRE(id_eval_partenaire) ON DELETE CASCADE,
    FOREIGN KEY (id_client) REFERENCES CLIENT(id_client) ON DELETE RESTRICT,
    FOREIGN KEY (id_partenaire) REFERENCES PARTENAIRE(id_partenaire) ON DELETE RESTRICT,
    UNIQUE KEY uq_signalement_client_avis_client (id_eval_client, id_client),
    UNIQUE KEY uq_signalement_client_avis_partenaire (id_eval_client, id_partenaire),
    UNIQUE KEY uq_signalement_partenaire_avis_client (id_eval_partenaire, id_client),
    UNIQUE KEY uq_signalement_partenaire_avis_partenaire (id_eval_partenaire, id_partenaire),
    INDEX idx_signalement_avis_statut_date (statut, date_signalement),
    CHECK (
        (id_eval_client IS NOT NULL AND id_eval_partenaire IS NULL)
        OR (id_eval_client IS NULL AND id_eval_partenaire IS NOT NULL)
    ),
    CHECK (
        (id_client IS NOT NULL AND id_partenaire IS NULL)
        OR (id_client IS NULL AND id_partenaire IS NOT NULL)
    )
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS SIGNALEMENT_ANNONCE (
    id_signalement INT AUTO_INCREMENT PRIMARY KEY,
    id_annonce INT NOT NULL,
    id_client INT NULL,
    id_partenaire INT NULL,
    motif VARCHAR(100) NOT NULL,
    description TEXT NULL,
    statut ENUM('Nouvelle','En cours','Traitee') DEFAULT 'Nouvelle',
    date_signalement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_annonce) REFERENCES ANNONCE(id_annonce) ON DELETE CASCADE,
    FOREIGN KEY (id_client) REFERENCES CLIENT(id_client) ON DELETE RESTRICT,
    FOREIGN KEY (id_partenaire) REFERENCES PARTENAIRE(id_partenaire) ON DELETE RESTRICT,
    UNIQUE KEY uq_signalement_annonce_client (id_annonce, id_client),
    UNIQUE KEY uq_signalement_annonce_partenaire (id_annonce, id_partenaire),
    INDEX idx_signalement_annonce_statut_date (statut, date_signalement),
    CHECK (
        (id_client IS NOT NULL AND id_partenaire IS NULL)
        OR (id_client IS NULL AND id_partenaire IS NOT NULL)
    )
) ENGINE=InnoDB;
