-- ============================================
-- ONLINE VOTING SYSTEM DATABASE
-- Database: online_voting_system
-- ============================================

CREATE DATABASE IF NOT EXISTS online_voting_system;
USE online_voting_system;

-- ==================== USERS TABLE ====================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    student_id VARCHAR(50),
    program_id INT NULL,
    role ENUM('super_admin', 'admin', 'voter') DEFAULT 'voter',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ==================== ELECTIONS TABLE ====================
CREATE TABLE IF NOT EXISTS elections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('pending', 'active', 'closed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ==================== POSITIONS TABLE ====================
CREATE TABLE IF NOT EXISTS positions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    election_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    max_votes INT DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE
);

-- ==================== CANDIDATES TABLE ====================
CREATE TABLE IF NOT EXISTS candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    position_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    party VARCHAR(100),
    platform TEXT,
    photo_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (position_id) REFERENCES positions(id) ON DELETE CASCADE
);

-- ==================== VOTES TABLE ====================
CREATE TABLE IF NOT EXISTS votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voter_id INT NOT NULL,
    election_id INT NOT NULL,
    position_id INT NOT NULL,
    candidate_id INT NOT NULL,
    voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (voter_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE,
    FOREIGN KEY (position_id) REFERENCES positions(id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE,
    UNIQUE KEY unique_vote (voter_id, election_id, position_id)
);

-- ==================== PROGRAMS TABLE ====================
CREATE TABLE IF NOT EXISTS programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    college VARCHAR(150) NOT NULL,
    name VARCHAR(200) NOT NULL,
    abbreviation VARCHAR(30) NOT NULL
);

-- ==================== ELECTION-PROGRAM PIVOT ====================
CREATE TABLE IF NOT EXISTS election_program (
    election_id INT NOT NULL,
    program_id INT NOT NULL,
    PRIMARY KEY (election_id, program_id),
    FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE,
    FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE
);

-- Add foreign key for users.program_id
ALTER TABLE users ADD FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE SET NULL;

-- ==================== SEED PROGRAMS ====================
INSERT INTO programs (college, name, abbreviation) VALUES
('College of Agriculture', 'BS Agriculture major in Horticulture', 'BSA-Hort'),
('College of Agriculture', 'BS Agriculture major in Animal Science', 'BSA-AnSci'),
('College of Agriculture', 'BS Agriculture major in Agronomy', 'BSA-Agro'),
('College of Agriculture', 'BS Agroforestry', 'BSAF'),
('College of Agriculture', 'BS Agribusiness', 'BSAB'),
('College of Agriculture', 'Diploma in Inland Fisheries Technology', 'DIFT'),
('College of Computing and Information Sciences', 'BS Information System', 'BSIS'),
('College of Computing and Information Sciences', 'BS Information Technology', 'BSIT'),
('College of Engineering and Industrial Technology', 'BS Electronics Engineering', 'BSECE'),
('College of Engineering and Industrial Technology', 'BS Agricultural and Biosystems Engineering', 'BSABE'),
('College of Engineering and Industrial Technology', 'BS Civil Engineering', 'BSCE'),
('College of Engineering and Industrial Technology', 'Bachelor of Industrial Technology major in Civil Technology', 'BIT-CT'),
('College of Engineering and Industrial Technology', 'Bachelor of Industrial Technology major in Electronics Technology', 'BIT-ET'),
('College of Engineering and Industrial Technology', 'Bachelor of Industrial Technology major in Welding and Fabrication Technology', 'BIT-WFT'),
('College of Engineering and Industrial Technology', 'Bachelor of Industrial Technology major in HVRAC', 'BIT-HVRAC'),
('College of Teacher Education', 'Bachelor of Elementary Education', 'BEED'),
('College of Teacher Education', 'BSEd major in English', 'BSEd-Eng'),
('College of Teacher Education', 'BSEd major in Science', 'BSEd-Sci'),
('College of Teacher Education', 'BSEd major in Mathematics', 'BSEd-Math'),
('College of Teacher Education', 'BTLEd major in Industrial Arts', 'BTLEd-IA'),
('College of Teacher Education', 'BTLEd major in Agri-Fishery Arts', 'BTLEd-AFA'),
('College of Teacher Education', 'BTLEd major in Home Economics', 'BTLEd-HE'),
('College of Teacher Education', 'Bachelor of Arts in English Language', 'BAEL'),
('College of Arts and Sciences', 'BS Biology', 'BSBio'),
('College of Arts and Sciences', 'BS Applied Mathematics', 'BSAMath'),
('College of Arts and Sciences', 'BS Environmental Science', 'BSES'),
('College of Business Administration', 'BS Entrepreneurship', 'BSEntrep');

-- ==================== SEED USERS ====================
-- Passwords are bcrypt-hashed. Original dev passwords: admin123, voter123
INSERT INTO users (username, password, full_name, email, role, status) VALUES
('superadmin', '$2y$10$5lHe8Bm0zwXwhEP8zswQ3OckrZRTB9tj5mqhFtxu6hnM1u17Oiyde', 'System Administrator', 'admin@voting.com', 'super_admin', 'active'),
('admin', '$2y$10$5lHe8Bm0zwXwhEP8zswQ3OckrZRTB9tj5mqhFtxu6hnM1u17Oiyde', 'Election Officer', 'officer@voting.com', 'admin', 'active'),
('voter1', '$2y$10$B9flB37no7D1uHHcT67lO.d/zV9U4Fbw7WQ9meoS4IN6NMxhkjYVu', 'Juan Dela Cruz', 'juan@student.com', 'voter', 'active'),
('voter2', '$2y$10$B9flB37no7D1uHHcT67lO.d/zV9U4Fbw7WQ9meoS4IN6NMxhkjYVu', 'Maria Santos', 'maria@student.com', 'voter', 'active'),
('voter3', '$2y$10$B9flB37no7D1uHHcT67lO.d/zV9U4Fbw7WQ9meoS4IN6NMxhkjYVu', 'Pedro Reyes', 'pedro@student.com', 'voter', 'active');

-- ==================== SEED ELECTION ====================
INSERT INTO elections (title, description, start_date, end_date, status) VALUES
('Student Council Election 2026', 'Annual student council election for academic year 2026-2027', '2026-04-01', '2026-04-15', 'active');

-- ==================== SEED POSITIONS ====================
INSERT INTO positions (election_id, title, description, max_votes, display_order) VALUES
(1, 'President', 'Head of the Student Council', 1, 1),
(1, 'Vice President', 'Second in command of the Student Council', 1, 2),
(1, 'Secretary', 'Records and documentation officer', 1, 3),
(1, 'Treasurer', 'Financial officer of the council', 1, 4);

-- ==================== SEED CANDIDATES ====================
INSERT INTO candidates (position_id, full_name, party, platform) VALUES
(1, 'John Smith', 'Unity Party', 'Better campus facilities and student welfare programs'),
(1, 'Jane Doe', 'Progress Party', 'Academic excellence and scholarship programs'),
(2, 'Mike Johnson', 'Unity Party', 'Student activities and engagement'),
(2, 'Sarah Williams', 'Progress Party', 'Mental health awareness and support'),
(3, 'Emily Brown', 'Unity Party', 'Transparent documentation and communication'),
(3, 'David Lee', 'Progress Party', 'Digital transformation of records'),
(4, 'Chris Garcia', 'Unity Party', 'Responsible budget management'),
(4, 'Lisa Martinez', 'Progress Party', 'Financial transparency and accountability');
