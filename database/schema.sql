-- Base de données de l'application scolaire (MySQL 5.7+ / MariaDB 10.3+)
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS ecole CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecole;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'secretaire') NOT NULL DEFAULT 'secretaire',
    cree_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS classes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE,
    niveau VARCHAR(80) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS enseignants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NULL,
    email VARCHAR(150) NULL,
    specialite VARCHAR(100) NULL,
    cree_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS matieres (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    coefficient DECIMAL(4,1) NOT NULL DEFAULT 1,
    enseignant_id INT UNSIGNED NULL,
    FOREIGN KEY (enseignant_id) REFERENCES enseignants(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS eleves (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NULL,
    sexe ENUM('M', 'F') NOT NULL DEFAULT 'M',
    classe_id INT UNSIGNED NULL,
    telephone_parent VARCHAR(30) NULL,
    adresse VARCHAR(255) NULL,
    cree_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (classe_id) REFERENCES classes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    eleve_id INT UNSIGNED NOT NULL,
    matiere_id INT UNSIGNED NOT NULL,
    trimestre TINYINT UNSIGNED NOT NULL,
    type_eval ENUM('Devoir', 'Composition') NOT NULL DEFAULT 'Devoir',
    valeur DECIMAL(4,2) NOT NULL,
    UNIQUE KEY une_note (eleve_id, matiere_id, trimestre, type_eval),
    FOREIGN KEY (eleve_id) REFERENCES eleves(id) ON DELETE CASCADE,
    FOREIGN KEY (matiere_id) REFERENCES matieres(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Frais dus par un élève (scolarité, inscription, uniforme...)
CREATE TABLE IF NOT EXISTS frais (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    eleve_id INT UNSIGNED NOT NULL,
    libelle VARCHAR(120) NOT NULL,
    montant_du DECIMAL(12,0) NOT NULL,
    date_echeance DATE NULL,
    FOREIGN KEY (eleve_id) REFERENCES eleves(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Versements effectués sur un frais
CREATE TABLE IF NOT EXISTS paiements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    frais_id INT UNSIGNED NOT NULL,
    montant DECIMAL(12,0) NOT NULL,
    date_paiement DATE NOT NULL,
    mode VARCHAR(30) NOT NULL DEFAULT 'Espèces',
    FOREIGN KEY (frais_id) REFERENCES frais(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS absences (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    eleve_id INT UNSIGNED NOT NULL,
    date_absence DATE NOT NULL,
    justifiee TINYINT(1) NOT NULL DEFAULT 0,
    motif VARCHAR(255) NULL,
    FOREIGN KEY (eleve_id) REFERENCES eleves(id) ON DELETE CASCADE
) ENGINE=InnoDB;
