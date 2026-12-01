-- ====================================================================
-- Administration : CATEGORIE, ACTION_MODERATION
-- Propriétaire : Lamiae
-- Base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers s'exécutent dans l'ordre des numéros : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Les données de démonstration vont à la fin.
-- ====================================================================
SET NAMES utf8mb4;

CREATE TABLE CATEGORIE (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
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

CREATE TABLE RECLAMATION (
    id_reclamation INT AUTO_INCREMENT PRIMARY KEY,
    auteur_type ENUM('client','partenaire') NOT NULL,
    auteur_id INT NOT NULL,
    objet VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    statut ENUM('ouverte','en_cours','traitee') DEFAULT 'ouverte',
    traitement TEXT,
    id_admin INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_traitement DATETIME,
    FOREIGN KEY (id_admin) REFERENCES ADMINISTRATEUR(id_admin) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Catégories de départ (BF-51)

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