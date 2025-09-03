CREATE DATABASE IF NOT EXISTS crud_candidats CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE crud_candidats;

-- Création de la table candidats
CREATE TABLE IF NOT EXISTS candidats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    note INT NOT NULL CHECK (note >= 0 AND note <= 20),
    poste VARCHAR(150) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertion de données d'exemple
INSERT INTO candidats (nom, prenom, email, note, poste) VALUES
('Dupont', 'Jean', 'jean.dupont@email.com', 18, 'Développeur Full-Stack'),
('Martin', 'Marie', 'marie.martin@email.com', 16, 'Designer UX/UI'),
('Bernard', 'Paul', 'paul.bernard@email.com', 14, 'Chef de projet'),
('Dubois', 'Sophie', 'sophie.dubois@email.com', 19, 'Data Scientist'),
('Moreau', 'Lucas', 'lucas.moreau@email.com', 12, 'Développeur Frontend'),
('Leroy', 'Emma', 'emma.leroy@email.com', 17, 'DevOps Engineer');

-- Vérification
SELECT * FROM candidats ORDER BY note DESC;