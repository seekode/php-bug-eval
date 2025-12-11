-- Base de données pour le contrôle PHP - Gestion de Tâches
-- Créer la base de données si elle n'existe pas
CREATE DATABASE IF NOT EXISTS `database`;
USE `database`;




-- Table des tâches
CREATE TABLE IF NOT EXISTS `tasks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `status` ENUM('pending', 'done') DEFAULT 'pending',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Données de test
INSERT INTO `tasks` (`title`, `description`, `status`) VALUES
('Apprendre PHP', 'Comprendre les bases de PHP et la POO', 'done'),
('Créer un projet MVC', 'Mettre en place une architecture MVC simple', 'pending'),
('Debugger du code', 'Trouver et corriger les bugs dans le code', 'pending');
