-- =====================================================================
-- Base de données du projet : script de création
-- Importé automatiquement par Docker au premier lancement.
-- En production : à importer dans le phpMyAdmin d'InfinityFree
-- APRÈS avoir remplacé les mots de passe de démonstration.
--
-- Comptes de démonstration (publics, pour le développement UNIQUEMENT) :
--   admin.demo / Admin-Demo-2026   (rôle admin)
--   user.demo  / User-Demo-2026    (rôle utilisateur)
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Table des utilisateurs (fournie, à conserver)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateurs (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identifiant   VARCHAR(50)  NOT NULL UNIQUE,
    mot_de_passe  VARCHAR(255) NOT NULL,          -- hash produit par password_hash(), jamais le mot de passe en clair
    nom           VARCHAR(100) NOT NULL,
    role          ENUM('admin', 'utilisateur') NOT NULL DEFAULT 'utilisateur',
    cree_le       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO utilisateurs (identifiant, mot_de_passe, nom, role) VALUES
('admin.demo', '$2y$10$q/wILNo1VgQXvf4Nf6s/D.ulT1cajJD3Z0BNFC2VMThiX/xaWcDf.', 'Administrateur de démonstration', 'admin'),
('user.demo',  '$2y$10$kNNEzAC2Cd1Xlvg1.9eu7OZiiM6NuXrWAxuQPfR.h1oKmEOhT8.r2', 'Utilisateur de démonstration',    'utilisateur');

-- ---------------------------------------------------------------------
-- Table d'EXEMPLE pour le CRUD (à supprimer à la fin du projet)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(50)  NOT NULL UNIQUE,
    description  VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (nom, description) VALUES
('Informatique', 'Ordinateurs, écrans, périphériques'),
('Audiovisuel',  'Vidéoprojecteurs, enceintes, caméras'),
('Mobilier',     NULL);

-- ---------------------------------------------------------------------
-- VOS TABLES : ajoutez-les ci-dessous (une PR par évolution de la base)
-- ---------------------------------------------------------------------
