-- Schéma de base de données pour Gestion Écoles

CREATE DATABASE IF NOT EXISTS gestion_ecoles CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_ecoles;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'parent') DEFAULT 'parent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des classes
CREATE TABLE IF NOT EXISTS classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    level VARCHAR(50) NOT NULL,
    teacher_id INT,
    max_students INT DEFAULT 30,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- Table des enseignants
CREATE TABLE IF NOT EXISTS teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    specialization VARCHAR(100),
    hire_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des élèves
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    date_of_birth DATE,
    class_id INT,
    enrollment_date DATE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
);

-- Table des notes
CREATE TABLE IF NOT EXISTS grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    grade DECIMAL(5, 2),
    date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Table des presences
CREATE TABLE IF NOT EXISTS attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late') DEFAULT 'present',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Insertion de données d'exemple
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@ecoles.fr', SHA2('admin123', 256), 'admin'),
('prof_dupont', 'dupont@ecoles.fr', SHA2('prof123', 256), 'teacher');

INSERT INTO teachers (first_name, last_name, email, phone, specialization, hire_date) VALUES
('Jean', 'Dupont', 'dupont@ecoles.fr', '0612345678', 'Mathématiques', '2020-09-01'),
('Marie', 'Martin', 'martin@ecoles.fr', '0687654321', 'Français', '2021-09-01');

INSERT INTO classes (name, level, teacher_id, max_students) VALUES
('Classe 6ème A', '6ème', 1, 30),
('Classe 5ème B', '5ème', 2, 28);

INSERT INTO students (first_name, last_name, email, phone, date_of_birth, class_id, enrollment_date, status) VALUES
('Alice', 'Bernard', 'alice@ecoles.fr', NULL, '2012-05-10', 1, '2024-09-01', 'active'),
('Bob', 'Durand', 'bob@ecoles.fr', NULL, '2013-08-22', 1, '2024-09-01', 'active'),
('Charlie', 'Laurent', 'charlie@ecoles.fr', NULL, '2011-12-15', 2, '2024-09-01', 'active');
