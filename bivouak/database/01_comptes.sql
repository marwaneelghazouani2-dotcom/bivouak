-- ====================================================================
-- Comptes : CLIENT, PARTENAIRE, ADMINISTRATEUR (RG2, RG3)
-- Propriétaire : Ilyass
-- Extrait de la base « Location de matériel de loisirs » (MCD/MLD validé, 18 tables, RG1 à RG24).
-- Les fichiers database/01 à 05 s'exécutent dans l'ordre : une clé étrangère ne vise
-- qu'une table d'un fichier précédent. Compatible MySQL 8.0.16+ / MariaDB 10.5+.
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
