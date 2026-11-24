
CREATE DATABASE IF NOT EXISTS internconnect
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE internconnect;

-- 1. User accounts
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM(
        'student',
        'organisation',
        'cds',
        'admin'
    ) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Student profiles
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    registration_number VARCHAR(30) UNIQUE,
    programme VARCHAR(100),
    location VARCHAR(100),
    available_from DATE,
    available_to DATE,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- 3. Host organisation profiles
CREATE TABLE host_organisations (
    organisation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    organisation_name VARCHAR(150) NOT NULL,
    industry VARCHAR(100),
    location VARCHAR(100),
    phone VARCHAR(30),
    website VARCHAR(255),
    description TEXT,
    verification_status ENUM(
        'Draft',
        'Pending Verification',
        'Verified',
        'Rejected'
    ) DEFAULT 'Draft',
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- 4. Skills catalogue
CREATE TABLE skills (
    skill_id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(100) NOT NULL UNIQUE
);

-- 5. Student skills
CREATE TABLE student_skills (
    student_id INT NOT NULL,
    skill_id INT NOT NULL,
    PRIMARY KEY (student_id, skill_id),
    FOREIGN KEY (student_id)
        REFERENCES students(student_id),
    FOREIGN KEY (skill_id)
        REFERENCES skills(skill_id)
);

-- 6. Attachment opportunities
CREATE TABLE opportunities (
    opportunity_id INT AUTO_INCREMENT PRIMARY KEY,
    organisation_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    required_programme VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    application_deadline DATE NOT NULL,
    status ENUM(
        'Draft',
        'Pending Verification',
        'Approved',
        'Rejected',
        'Published'
    ) DEFAULT 'Draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organisation_id)
        REFERENCES host_organisations(organisation_id)
);

-- 7. Opportunity skill requirements
CREATE TABLE opportunity_skills (
    opportunity_id INT NOT NULL,
    skill_id INT NOT NULL,
    PRIMARY KEY (opportunity_id, skill_id),
    FOREIGN KEY (opportunity_id)
        REFERENCES opportunities(opportunity_id),
    FOREIGN KEY (skill_id)
        REFERENCES skills(skill_id)
);

-- 8. Student applications
CREATE TABLE applications (
    application_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    opportunity_id INT NOT NULL,
    application_message TEXT,
    status ENUM(
        'Submitted',
        'Under Review',
        'Accepted',
        'Rejected'
    ) DEFAULT 'Submitted',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE (student_id, opportunity_id),
    FOREIGN KEY (student_id)
        REFERENCES students(student_id),
    FOREIGN KEY (opportunity_id)
        REFERENCES opportunities(opportunity_id)
);
