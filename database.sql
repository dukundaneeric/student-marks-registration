CREATE DATABASE IF NOT EXISTS form_practice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE form_practice;

CREATE TABLE IF NOT EXISTS student_marks (
    mark_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    registration_number VARCHAR(50) NOT NULL,
    student_name VARCHAR(150) NOT NULL,
    module_name VARCHAR(150) NOT NULL,
    assessment_type ENUM('Quiz', 'Assignment', 'Examination') NOT NULL,
    mark DECIMAL(5,2) NOT NULL CHECK (mark >= 0 AND mark <= 100),
    feedback TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO student_marks (registration_number, student_name, module_name, assessment_type, mark, feedback) VALUES
('SWE2304-001', 'Amina Example', 'Advanced Web Technology', 'Quiz', 72.50, 'Good understanding of the core concepts.'),
('SWE2304-001', 'Amina Example', 'Advanced Web Technology', 'Assignment', 81.00, 'Strong implementation and documentation.'),
('SWE2304-002', 'Brian Sample', 'Database Systems', 'Examination', 68.25, NULL);
