CREATE DATABASE IF NOT EXISTS bts_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
USE bts_db;
CREATE TABLE IF NOT EXISTS etudiants (
    matricule INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    sexe ENUM('H', 'F') NOT NULL,
    adresse VARCHAR(255),
    tel VARCHAR(15),
    dateNaissance DATE,
    filiere ENUM('DWFS', 'MI', 'PME', 'ENGER') NOT NULL,
    annee VARCHAR(10) NOT NULL,
    typeBac ENUM('SM', 'PC', 'SVT') NOT NULL
);