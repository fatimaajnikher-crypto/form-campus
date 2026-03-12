-- Base de données FormCampus
CREATE DATABASE IF NOT EXISTS formcampus;
USE formcampus;

-- Table formations
CREATE TABLE IF NOT EXISTS formations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(100) NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    description TEXT,
    duree INT NOT NULL,
    prix DECIMAL(10, 2) NOT NULL
);

-- Table inscriptions
CREATE TABLE IF NOT EXISTS inscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    tel VARCHAR(20),
    id_formation INT NOT NULL,
    commentaire TEXT,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_formation) REFERENCES formations(id)
);

-- Table users (admin)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Données d'exemple pour formations
INSERT INTO formations (titre, categorie, description, duree, prix) VALUES
('HTML & CSS Fondamentaux', 'Web', 'Apprenez les bases du HTML et CSS pour créer des sites web modernes', 40, 299.99),
('JavaScript Avancé', 'Web', 'Maîtrisez JavaScript et les frameworks modernes', 60, 399.99),
('PHP & MySQL', 'Backend', 'Développement backend avec PHP et base de données MySQL', 50, 349.99),
('React.js', 'Frontend', 'Créez des applications web dynamiques avec React', 55, 449.99),
('Node.js & Express', 'Backend', 'Développement serveur avec Node.js et Express', 45, 379.99);

-- Compte admin de test
INSERT INTO users (login, password) VALUES
('admin', 'admin123');
-- password: admin123