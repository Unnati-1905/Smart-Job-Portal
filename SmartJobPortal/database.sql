-- ============================================
-- Smart Job Portal - Database SQL Script
-- Database: smart_job_portal
-- ============================================

CREATE DATABASE IF NOT EXISTS smart_job_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_job_portal;

-- ============================================
-- Table: users
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table: jobs
-- ============================================
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    company VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    salary VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table: applications
-- ============================================
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_id INT NOT NULL,
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Sample Data: Jobs
-- ============================================
INSERT INTO jobs (title, company, location, salary, description) VALUES
('Senior PHP Developer', 'TechCorp Solutions', 'Mumbai, India', '₹8,00,000 - ₹12,00,000/yr',
 'We are looking for an experienced PHP Developer to join our growing team. You will be responsible for building and maintaining web applications using PHP, MySQL, and modern frameworks. Requirements: 4+ years PHP experience, strong MySQL knowledge, REST API design, Git proficiency.'),

('React Frontend Engineer', 'InnovateTech', 'Bangalore, India', '₹10,00,000 - ₹15,00,000/yr',
 'Join our frontend team to build beautiful, performant React applications. You will collaborate with designers and backend engineers. Requirements: 3+ years React.js, TypeScript, Redux, CSS-in-JS, and testing experience.'),

('Full Stack Developer', 'StartupHub', 'Remote', '₹6,00,000 - ₹9,00,000/yr',
 'Exciting opportunity to work in a fast-paced startup environment. Build full-stack features from concept to deployment. Requirements: Node.js, React, MongoDB or MySQL, Docker basics, agile mindset.'),

('Data Analyst', 'DataWise Analytics', 'Pune, India', '₹5,00,000 - ₹8,00,000/yr',
 'Analyze complex datasets and deliver actionable insights to business stakeholders. Requirements: Python, SQL, Power BI or Tableau, Excel, strong communication skills.'),

('UI/UX Designer', 'Creative Pixels', 'Hyderabad, India', '₹4,00,000 - ₹7,00,000/yr',
 'Design intuitive and visually stunning user interfaces for web and mobile applications. Requirements: Figma, Adobe XD, user research skills, prototyping, responsive design knowledge.'),

('DevOps Engineer', 'CloudBase Systems', 'Remote', '₹9,00,000 - ₹14,00,000/yr',
 'Manage and optimize our cloud infrastructure on AWS/GCP. Implement CI/CD pipelines, monitor systems, and ensure high availability. Requirements: AWS/GCP, Docker, Kubernetes, Terraform, Jenkins/GitHub Actions.'),

('Mobile Developer (Android)', 'AppFactory', 'Delhi, India', '₹7,00,000 - ₹11,00,000/yr',
 'Build high-quality native Android applications with clean architecture. Requirements: Kotlin, Android SDK, MVVM, REST APIs, Firebase, Play Store publishing experience.'),

('Project Manager', 'GlobalTech', 'Chennai, India', '₹8,00,000 - ₹13,00,000/yr',
 'Lead cross-functional teams to deliver software projects on time and within budget. Requirements: PMP/Scrum certification, JIRA, 5+ years PM experience, strong stakeholder management.');
