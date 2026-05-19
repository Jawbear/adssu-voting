-- ============================================
-- ONLINE VOTING SYSTEM DATABASE (VB.NET RE-USE)
-- Includes original Laravel schema + new VB tables
-- ============================================

CREATE DATABASE IF NOT EXISTS online_voting_system;
USE online_voting_system;

-- 1. ORIGINAL LARAVEL TABLES
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    student_id VARCHAR(50),
    program_id INT NULL,
    google_id VARCHAR(255) NULL,
    avatar VARCHAR(255) NULL,
    role ENUM('super_admin', 'admin', 'voter') DEFAULT 'voter',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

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

CREATE TABLE IF NOT EXISTS programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    college VARCHAR(150) NOT NULL,
    name VARCHAR(200) NOT NULL,
    abbreviation VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS election_program (
    election_id INT NOT NULL,
    program_id INT NOT NULL,
    PRIMARY KEY (election_id, program_id),
    FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE,
    FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE
);

ALTER TABLE users ADD FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE SET NULL;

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

-- ==================== NEW VB.NET TABLES ====================

CREATE TABLE IF NOT EXISTS otp_verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    otp VARCHAR(10) NOT NULL,
    form_data TEXT,
    expires_at DATETIME NOT NULL,
    is_used BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ==================== SEED PROGRAMS ====================
INSERT IGNORE INTO programs (id, college, name, abbreviation) VALUES
(1, 'College of Agriculture', 'BS Agriculture major in Horticulture', 'BSA-Hort'),
(2, 'College of Agriculture', 'BS Agriculture major in Animal Science', 'BSA-AnSci'),
(3, 'College of Agriculture', 'BS Agriculture major in Agronomy', 'BSA-Agro'),
(4, 'College of Agriculture', 'BS Agroforestry', 'BSAF'),
(5, 'College of Agriculture', 'BS Agribusiness', 'BSAB'),
(6, 'College of Agriculture', 'Diploma in Inland Fisheries Technology', 'DIFT'),
(7, 'College of Computing and Information Sciences', 'BS Information System', 'BSIS'),
(8, 'College of Computing and Information Sciences', 'BS Information Technology', 'BSIT'),
(9, 'College of Engineering and Industrial Technology', 'BS Electronics Engineering', 'BSECE'),
(10, 'College of Engineering and Industrial Technology', 'BS Agricultural and Biosystems Engineering', 'BSABE'),
(11, 'College of Engineering and Industrial Technology', 'BS Civil Engineering', 'BSCE'),
(12, 'College of Engineering and Industrial Technology', 'Bachelor of Industrial Technology major in Civil Technology', 'BIT-CT'),
(13, 'College of Engineering and Industrial Technology', 'Bachelor of Industrial Technology major in Electronics Technology', 'BIT-ET'),
(14, 'College of Engineering and Industrial Technology', 'Bachelor of Industrial Technology major in Welding and Fabrication Technology', 'BIT-WFT'),
(15, 'College of Engineering and Industrial Technology', 'Bachelor of Industrial Technology major in HVRAC', 'BIT-HVRAC'),
(16, 'College of Teacher Education', 'Bachelor of Elementary Education', 'BEED'),
(17, 'College of Teacher Education', 'BSEd major in English', 'BSEd-Eng'),
(18, 'College of Teacher Education', 'BSEd major in Science', 'BSEd-Sci'),
(19, 'College of Teacher Education', 'BSEd major in Mathematics', 'BSEd-Math'),
(20, 'College of Teacher Education', 'BTLEd major in Industrial Arts', 'BTLEd-IA'),
(21, 'College of Teacher Education', 'BTLEd major in Agri-Fishery Arts', 'BTLEd-AFA'),
(22, 'College of Teacher Education', 'BTLEd major in Home Economics', 'BTLEd-HE'),
(23, 'College of Teacher Education', 'Bachelor of Arts in English Language', 'BAEL'),
(24, 'College of Arts and Sciences', 'BS Biology', 'BSBio'),
(25, 'College of Arts and Sciences', 'BS Applied Mathematics', 'BSAMath'),
(26, 'College of Arts and Sciences', 'BS Environmental Science', 'BSES'),
(27, 'College of Business Administration', 'BS Entrepreneurship', 'BSEntrep');

-- ==================== SEED USERS ====================
-- Uses legacy password matching "admin123" and "voter123" directly since we check plain-text in Verifier
INSERT IGNORE INTO users (id, username, password, full_name, email, role, status) VALUES
(1, 'superadmin', 'admin123', 'System Administrator', 'admin@voting.com', 'super_admin', 'active'),
(2, 'admin', 'admin123', 'Election Officer', 'officer@voting.com', 'admin', 'active'),
(3, 'voter1', 'voter123', 'Juan Dela Cruz', 'juan@adssu.edu.ph', 'voter', 'active');
