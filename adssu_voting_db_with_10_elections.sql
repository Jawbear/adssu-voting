-- ============================================
-- ONLINE VOTING SYSTEM DATABASE (DOCUMENTATION)
-- Includes original Laravel schema + 10 Seeded Elections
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
INSERT IGNORE INTO users (id, username, password, full_name, email, role, status) VALUES
(1, 'superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin@voting.com', 'super_admin', 'active'),
(2, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Election Officer', 'officer@voting.com', 'admin', 'active'),
(3, 'voter1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Juan Dela Cruz', 'juan@adssu.edu.ph', 'voter', 'active');

-- ==================== SEED ELECTIONS, POSITIONS, AND CANDIDATES ====================
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (1, 'SSG General Election 2026-2027', 'Supreme Student Government General Election for Academic Year 2026-2027. Vote for your student leaders who will represent the entire student body.', '2026-05-20', '2026-05-30', 'active');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (1, 1, 'President', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (1, 1, 'Maria Santos Cruz', 'Laban sa Estudyante', 'Free printing services, extended library hours, and mental health programs.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (2, 1, 'Juan Carlos Reyes', 'Alyansa ng Kabataan', 'Scholarship expansion, campus WiFi upgrade, and student employment opportunities.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (3, 1, 'Angela Marie Diaz', 'Bagong Pag-asa', 'Transparent student fund management and regular accountability reports.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (2, 1, 'Vice President', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (4, 2, 'Mark Anthony Lim', 'Laban sa Estudyante', 'Academic support programs and tutorial services for all courses.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (5, 2, 'Patricia Mae Garcia', 'Alyansa ng Kabataan', 'Student wellness center and counseling services.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (3, 1, 'Secretary', 1, 3);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (6, 3, 'Christine Joy Navarro', 'Laban sa Estudyante', 'Digitized student records and transparent meeting minutes.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (7, 3, 'Roel James Mendoza', 'Bagong Pag-asa', 'Online document request system and fast-track processing.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (4, 1, 'Treasurer', 1, 4);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (8, 4, 'Diana Rose Villanueva', 'Alyansa ng Kabataan', 'Monthly financial reports and student fund transparency.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (9, 4, 'Carlo Miguel Torres', 'Laban sa Estudyante', 'Budget allocation for student activities and organizations.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (5, 1, 'Auditor', 1, 5);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (10, 5, 'Jasmine Faith Ramos', 'Bagong Pag-asa', 'Regular auditing of student fund expenses.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (11, 5, 'Kevin Paul Aquino', 'Alyansa ng Kabataan', 'Strict financial accountability and anti-corruption measures.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (2, 'College of Education Student Council 2026', 'Student Council Election for the College of Education. Only COE students are eligible to vote.', '2026-05-18', '2026-05-25', 'active');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (6, 2, 'President', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (12, 6, 'Michelle Anne Salazar', 'Guro ng Kinabukasan', 'Practice teaching support and resource center.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (13, 6, 'Robert John Castillo', 'Edukasyon Muna', 'Review materials library and board exam preparation seminars.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (7, 2, 'Vice President', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (14, 7, 'Lovely Grace Tan', 'Guro ng Kinabukasan', 'Student teaching partnership programs.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (15, 7, 'Benedict Cruz', 'Edukasyon Muna', 'Modernized classroom equipment and technology integration.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (3, 'College of Engineering Student Council 2026', 'Engineering Student Council Election. Open to all engineering program students.', '2026-06-01', '2026-06-07', 'pending');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (8, 3, 'President', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (16, 8, 'Ryan Christopher Ong', 'TechForward', 'Innovation hub, 3D printing lab, and industry partnerships.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (17, 8, 'Jessica Mae Flores', 'Engineer United', 'Board exam review center and alumni mentorship program.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (9, 3, 'Vice President', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (18, 9, 'Adrian James Santos', 'TechForward', 'Laboratory equipment upgrade and safety improvements.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (19, 9, 'Kimberly Ann Rivera', 'Engineer United', 'Student project funding and research opportunities.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (10, 3, 'Secretary', 1, 3);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (20, 10, 'Lance Matthew Go', 'TechForward', 'Digital communication channels and event notifications.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (21, 10, 'Alyssa Jane Tan', 'Engineer United', 'Organized meeting schedules and transparent proceedings.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (4, 'ADSSU Freshmen Orientation Leader Election', 'Election of student orientation leaders who will guide incoming freshmen during the enrollment period.', '2026-06-10', '2026-06-15', 'pending');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (11, 4, 'Head Orientation Leader', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (22, 11, 'Sophia Marie Lim', 'Welcome Committee', 'Friendly campus tours and comprehensive freshmen guide.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (23, 11, 'Daniel Patrick Reyes', 'Student Ambassadors', 'Peer mentoring system and freshmen buddy program.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (12, 4, 'Assistant Leader', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (24, 12, 'Tracy Anne Bautista', 'Welcome Committee', 'Social integration events and icebreaker activities.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (25, 12, 'Jerico Paul Manalo', 'Student Ambassadors', 'Online freshmen orientation portal and FAQ system.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (5, 'College of Arts and Sciences Council 2026', 'Student council election for the College of Arts and Sciences programs.', '2026-05-22', '2026-05-28', 'active');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (13, 5, 'President', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (26, 13, 'Hannah Grace Reyes', 'Siyensya at Sining', 'Research grants for students and interdisciplinary collaboration.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (27, 13, 'Marcus Lee Tan', 'Liberal Arts Alliance', 'Cultural events, art exhibits, and science fairs.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (14, 5, 'Vice President', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (28, 14, 'Bianca Marie Santos', 'Siyensya at Sining', 'Laboratory access improvements and study group spaces.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (29, 14, 'Paulo Miguel Cruz', 'Liberal Arts Alliance', 'Student journal publication and academic competitions.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (6, 'SSG Mid-Year Special Election', 'Special election to fill vacant SSG senator positions for the remaining academic year.', '2026-03-01', '2026-03-05', 'closed');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (15, 6, 'Senator (Slot 1)', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (30, 15, 'Gerald Vincent Uy', 'Independent', 'Student rights advocacy and campus safety improvements.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (31, 15, 'Rachel Anne Dela Cruz', 'Kabataan Partylist', 'Affordable food options in the canteen and student discounts.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (16, 6, 'Senator (Slot 2)', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (32, 16, 'Kenneth James Ocampo', 'Kabataan Partylist', 'Sports equipment and athletic program support.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (33, 16, 'Erin Mae Pascual', 'Independent', 'Environmental awareness and campus greening project.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (7, 'College of Business Administration Council 2026', 'Student council election for CBA students. Elect your business college representatives.', '2026-05-19', '2026-05-26', 'active');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (17, 7, 'President', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (34, 17, 'Isabella Joy Fernandez', 'Business Leaders', 'Entrepreneurship workshops and startup incubator.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (35, 17, 'Rafael Antonio Garcia', 'Commerce Circle', 'Industry immersion programs and networking events.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (36, 17, 'Camille Rose Hernandez', 'Independent', 'Student business funding and practical application of theories.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (18, 7, 'Vice President', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (37, 18, 'Lawrence David Reyes', 'Business Leaders', 'Case study competitions and business plan contests.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (38, 18, 'Nicole Anne Santiago', 'Commerce Circle', 'Alumni connections and job placement assistance.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (8, 'ADSSU Supreme Student Government 2025-2026', 'Previous academic year SSG election results. This election has concluded.', '2025-05-15', '2025-05-22', 'closed');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (19, 8, 'President', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (39, 19, 'Alexander James Lim', 'Pagbabago Party', 'Student first policy and transparent governance.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (40, 19, 'Catherine Rose Mendoza', 'Samahan ng Estudyante', 'Free WiFi campus-wide and 24/7 library access.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (20, 8, 'Vice President', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (41, 20, 'Emmanuel Joseph Ramos', 'Pagbabago Party', 'Academic excellence program and honors incentives.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (42, 20, 'Stephanie Anne Cruz', 'Samahan ng Estudyante', 'Mental health awareness and counseling services.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (9, 'College of Agriculture Student Council 2026', 'Student council election for College of Agriculture. Farm-to-table advocacy and agricultural innovation.', '2026-06-05', '2026-06-12', 'pending');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (21, 9, 'President', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (43, 21, 'Francis Jerome Villanueva', 'Green Revolution', 'Modern farming techniques training and organic garden project.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (44, 21, 'Mary Joy Dela Peña', 'Agri Youth', 'Farm equipment access and hands-on agricultural research.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (22, 9, 'Vice President', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (45, 22, 'Renz Michael Soriano', 'Green Revolution', 'Sustainable agriculture workshops and field trip programs.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (46, 22, 'Andrea Claire Navarro', 'Agri Youth', 'Community outreach to local farmers and extension services.');
INSERT INTO elections (id, title, description, start_date, end_date, status) VALUES (10, 'ADSSU Publication Staff Election 2026', 'Election of the official student publication editorial staff for the university newspaper and literary folio.', '2026-06-15', '2026-06-20', 'pending');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (23, 10, 'Editor-in-Chief', 1, 1);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (47, 23, 'Trisha Mae Gonzales', 'The Quill Society', 'Digital-first publication and social media presence.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (48, 23, 'Joshua Daniel Cruz', 'Press Freedom Advocates', 'Investigative journalism and student voice amplification.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (24, 10, 'Managing Editor', 1, 2);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (49, 24, 'Kristine Joy Aguilar', 'The Quill Society', 'Regular publication schedule and quality content standards.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (50, 24, 'Michael Angelo Reyes', 'Press Freedom Advocates', 'Writing workshops and journalism training for contributors.');
INSERT INTO positions (id, election_id, title, max_votes, display_order) VALUES (25, 10, 'Layout Artist', 1, 3);
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (51, 25, 'Denise Marie Lopez', 'The Quill Society', 'Modern design aesthetics and multimedia content.');
INSERT INTO candidates (id, position_id, full_name, party, platform) VALUES (52, 25, 'Jerome Paul Santos', 'Press Freedom Advocates', 'Interactive digital publication and infographic reports.');
