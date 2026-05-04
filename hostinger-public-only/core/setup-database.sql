-- Créer la base de données
CREATE DATABASE IF NOT EXISTS taxidue;

-- Utiliser la base
USE taxidue;

-- Créer la table reservations
CREATE TABLE IF NOT EXISTS reservations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    pickup VARCHAR(255) NOT NULL,
    destination VARCHAR(255) NOT NULL,
    datetime DATETIME NOT NULL,
    message TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insérer des données de test
INSERT INTO reservations (name, phone, pickup, destination, datetime, message) VALUES
('Jean Dupont', '+33 6 12 34 56 78', 'Villerupt Centre', 'Aéroport Luxembourg', '2024-12-25 10:00:00', 'Besoin aide bagages'),
('Marie Martin', '+33 6 98 76 54 32', 'Thionville Gare', 'Luxembourg Ville', '2024-12-26 14:30:00', NULL),
('Pierre Dubois', '+33 7 11 22 33 44', 'Longwy', 'Thionville', '2024-12-27 08:00:00', 'Transport médical');
