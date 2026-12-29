CREATE DATABASE IF NOT EXISTS school_results CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_results;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE classes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE subjects (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE students (
 id INT AUTO_INCREMENT PRIMARY KEY,
 admission_no VARCHAR(50) NOT NULL UNIQUE,
 full_name VARCHAR(150) NOT NULL,
 gender ENUM('Male','Female') NOT NULL,
 class_id INT NOT NULL,
 stream VARCHAR(50) DEFAULT '',
 academic_year YEAR NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE RESTRICT
);

CREATE TABLE exams (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 academic_year YEAR NOT NULL,
 term VARCHAR(50) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE marks (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 subject_id INT NOT NULL,
 exam_id INT NOT NULL,
 mark DECIMAL(5,2) NOT NULL DEFAULT 0,
 UNIQUE KEY uq_mark(student_id,subject_id,exam_id),
 FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE,
 FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
 FOREIGN KEY(exam_id) REFERENCES exams(id) ON DELETE CASCADE
);

INSERT INTO users(username,password) VALUES ('admin',
    '$2y$12$AIyd/phYbzSUgrLk98AjY.ZL/.NrkxVy7FI9zU5E1/eDw9a4dPF.m');
INSERT INTO classes(name) VALUES ('Form I'),('Form II'),('Form III'),('Form IV'),('Form V'),('Form VI');
INSERT INTO subjects(name) VALUES ('Mathematics'),('English'),('Kiswahili'),('Physics'),('Chemistry'),('Biology'),('Geography');
INSERT INTO exams(name,academic_year,term) VALUES ('Terminal Examination',YEAR(CURDATE()),'Term 1');
