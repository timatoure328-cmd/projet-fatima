-- Schéma de référence fourni par le professeur, avec les mêmes noms de tables et de colonnes.
CREATE DATABASE IF NOT EXISTS gestion_etudiants
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE gestion_etudiants;

CREATE TABLE IF NOT EXISTS niveaux (
    id_niveau INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS filieres (
    id_filiere INT AUTO_INCREMENT PRIMARY KEY,
    nom_filiere VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS etudiants (
    id_etudiant INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) NOT NULL UNIQUE,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    date_naissance DATE NOT NULL,
    email VARCHAR(100) NOT NULL,
    id_filiere INT NOT NULL,
    id_niveau INT NOT NULL,
    CONSTRAINT fk_etudiant_filiere FOREIGN KEY (id_filiere)
        REFERENCES filieres (id_filiere) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_etudiant_niveau FOREIGN KEY (id_niveau)
        REFERENCES niveaux (id_niveau) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- INSERT IGNORE permet de réimporter le fichier sans dupliquer les trois niveaux.
INSERT IGNORE INTO niveaux (libelle) VALUES ('L1'), ('L2'), ('L3');