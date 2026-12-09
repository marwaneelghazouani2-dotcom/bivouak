-- ====================================================================
-- Comptes : CLIENT, PARTENAIRE, ADMINISTRATEUR (RG2, RG3)
-- Propriétaire : Ilyass
-- Base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers s'exécutent dans l'ordre des numéros : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Les données de démonstration vont à la fin.
-- ====================================================================
SET NAMES utf8mb4;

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

-- Comptes de démonstration (mot de passe : motdepasse)

INSERT INTO CLIENT (surnom, email, mot_de_passe_hash, nom_complet, telephone) VALUES
 ('Mehdi_L', 'mehdi@bivouak.test', '$2y$10$kF0B93/jyFH71XtpA4Zss.3rdM9Jk80SrDYLSSRrWlnsmzOdJHppi', 'Mehdi Client', '+212600000001'),
 ('Sara_B', 'sara@bivouak.test', '$2y$10$kF0B93/jyFH71XtpA4Zss.3rdM9Jk80SrDYLSSRrWlnsmzOdJHppi', 'Sara Cliente', '+212600000003');

INSERT INTO PARTENAIRE (surnom, email, mot_de_passe_hash, nom_complet, telephone) VALUES
 ('Youssef_A', 'youssef@bivouak.test', '$2y$10$kF0B93/jyFH71XtpA4Zss.3rdM9Jk80SrDYLSSRrWlnsmzOdJHppi', 'Youssef Partenaire', '+212600000002');

INSERT INTO ADMINISTRATEUR (email, mot_de_passe_hash, nom_complet) VALUES
 ('admin@bivouak.test', '$2y$10$kF0B93/jyFH71XtpA4Zss.3rdM9Jk80SrDYLSSRrWlnsmzOdJHppi', 'Administrateur Bivouak');
