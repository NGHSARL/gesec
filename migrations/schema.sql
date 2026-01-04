-- migrations/schema.sql
-- SQL script to create all tables for GESEC

CREATE DATABASE IF NOT EXISTS `gesec` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gesec`;

-- users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `mot_de_passe_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','superviseur','agent') NOT NULL DEFAULT 'agent',
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- opportunites
CREATE TABLE IF NOT EXISTS `opportunites` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(255) NOT NULL,
  `type` VARCHAR(50) NOT NULL,
  `contact_client` VARCHAR(255) DEFAULT NULL,
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `statut` ENUM('en attente','acceptée','refusée','client direct') DEFAULT 'en attente'
) ENGINE=InnoDB;

-- dossiers_clients
CREATE TABLE IF NOT EXISTS `dossiers_clients` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom_client` VARCHAR(255) NOT NULL,
  `contact_principal` VARCHAR(255) DEFAULT NULL,
  `adresse_site` VARCHAR(255) DEFAULT NULL,
  `telephone_email` VARCHAR(255) DEFAULT NULL,
  `statut` ENUM('nouveau','en cours','terminé') DEFAULT 'nouveau',
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `notes` TEXT
) ENGINE=InnoDB;

-- missions_supervision
CREATE TABLE IF NOT EXISTS `missions_supervision` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `dossier_client_id` INT NOT NULL,
  `nom_mission` VARCHAR(255) NOT NULL,
  `date_planification` DATE DEFAULT NULL,
  `superviseur_id` INT DEFAULT NULL,
  `rapport_mission` TEXT,
  `rapport_fichiers` TEXT,
  `besoins_materiels` TEXT,
  `besoins_humains` TEXT,
  `statut` ENUM('en attente','en cours','terminé') DEFAULT 'en attente',
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`dossier_client_id`) REFERENCES `dossiers_clients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`superviseur_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- agents
CREATE TABLE IF NOT EXISTS `agents` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `contact` VARCHAR(255),
  `competences` TEXT,
  `disponibilite` ENUM('disponible','occupé','congé') DEFAULT 'disponible'
) ENGINE=InnoDB;

-- mission_agents (assignment pivot)
CREATE TABLE IF NOT EXISTS `mission_agents` (
  `mission_id` INT NOT NULL,
  `agent_id` INT NOT NULL,
  `affectation_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`mission_id`, `agent_id`),
  FOREIGN KEY (`mission_id`) REFERENCES `missions_supervision`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`agent_id`) REFERENCES `agents`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- paiements
CREATE TABLE IF NOT EXISTS `paiements` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `dossier_client_id` INT NOT NULL,
  `montant_du` DECIMAL(12,2) NOT NULL,
  `montant_paye` DECIMAL(12,2) DEFAULT 0,
  `date_echeance` DATE DEFAULT NULL,
  `statut` ENUM('payé','partiel','en retard') DEFAULT 'en retard',
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`dossier_client_id`) REFERENCES `dossiers_clients`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- notifications
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `type` ENUM('mission','paiement','info') NOT NULL,
  `message` TEXT NOT NULL,
  `lu` TINYINT(1) DEFAULT 0,
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- basic indices
CREATE INDEX idx_missions_statut ON missions_supervision (statut);
CREATE INDEX idx_agents_disponibilite ON agents (disponibilite);
CREATE INDEX idx_paiements_date ON paiements (date_echeance);

-- audit logs
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `entity_type` VARCHAR(100) NOT NULL,
  `entity_id` INT DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL,
  `data` JSON DEFAULT NULL,
  `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- sample admin - run the setup script to create a secure password
-- INSERT INTO users (nom,prenom,email,mot_de_passe_hash,role) VALUES ('Admin','System','admin@example.com','$2y$10$EXAMPLEHASH', 'admin');
