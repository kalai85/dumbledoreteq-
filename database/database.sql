-- DUMBLEDORE TEQ Training Institute Database
-- This file contains the complete database structure

-- Create Database
CREATE DATABASE IF NOT EXISTS dumbledore_teq;
USE dumbledore_teq;

-- Create Students Registration Table
CREATE TABLE IF NOT EXISTS student_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone_number VARCHAR(20) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    course_duration VARCHAR(50) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    certificate_number VARCHAR(50) UNIQUE,
    completion_date DATETIME,
    status ENUM('registered', 'in_progress', 'completed') DEFAULT 'registered'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Admin/Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    duration_weeks INT NOT NULL,
    technologies JSON,
    internship_support BOOLEAN DEFAULT TRUE,
    project_details TEXT,
    available_timings JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Course Data
INSERT INTO courses (course_name, description, duration_weeks, technologies, internship_support, project_details, available_timings) VALUES
(
    'Web Development',
    'Master modern web development with HTML5, CSS3, JavaScript, and popular frameworks. Learn responsive design, databases, and backend development.',
    12,
    '["HTML5", "CSS3", "JavaScript", "Bootstrap", "PHP", "MySQL", "React", "Node.js"]',
    TRUE,
    'Build 5+ real-world projects including e-commerce website, social media platform, and SaaS applications',
    '["9:00 AM - 12:00 PM", "2:00 PM - 5:00 PM", "6:00 PM - 9:00 PM"]'
),
(
    'Mobile App Development',
    'Develop native and cross-platform mobile applications. Learn Flutter, React Native, and Android development with hands-on projects.',
    10,
    '["Flutter", "Dart", "React Native", "Java", "Firebase", "Android Studio"]',
    TRUE,
    'Create 3+ production-ready mobile applications for iOS and Android platforms',
    '["9:00 AM - 12:00 PM", "2:00 PM - 5:00 PM", "6:00 PM - 9:00 PM"]'
),
(
    'Digital Marketing',
    'Learn cutting-edge digital marketing strategies including SEO, SEM, social media marketing, content creation, and analytics.',
    8,
    '["SEO", "SEM", "Google Ads", "Facebook Ads", "Content Marketing", "Analytics", "Copywriting"]',
    TRUE,
    'Execute 5+ real marketing campaigns and build a comprehensive digital marketing portfolio',
    '["9:00 AM - 12:00 PM", "2:00 PM - 5:00 PM", "6:00 PM - 9:00 PM"]'
);

-- Create Table for Certificate Tracking
CREATE TABLE IF NOT EXISTS certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    certificate_number VARCHAR(50) UNIQUE NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    issued_date DATETIME NOT NULL,
    completion_percentage INT DEFAULT 100,
    FOREIGN KEY (student_id) REFERENCES student_registrations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Feedback Table (Optional)
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    feedback_text TEXT,
    submitted_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES student_registrations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Indexes for Better Performance
CREATE INDEX idx_email ON student_registrations(email);
CREATE INDEX idx_phone ON student_registrations(phone_number);
CREATE INDEX idx_course ON student_registrations(course_name);
CREATE INDEX idx_status ON student_registrations(status);
CREATE INDEX idx_certificate_number ON student_registrations(certificate_number);
