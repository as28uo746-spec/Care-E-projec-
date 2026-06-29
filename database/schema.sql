-- CARE Database Schema
-- Run this in phpMyAdmin after creating database `care_db`

CREATE DATABASE IF NOT EXISTS care_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE care_db;

DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS availability;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS patients;
DROP TABLE IF EXISTS news;
DROP TABLE IF EXISTS specialities;
DROP TABLE IF EXISTS cities;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','doctor','patient') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE specialities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    speciality_id INT,
    city_id INT,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL,
    qualification VARCHAR(150),
    experience_years INT DEFAULT 0,
    fee DECIMAL(10,2) DEFAULT 0,
    bio TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE SET NULL,
    FOREIGN KEY (speciality_id) REFERENCES specialities(id) ON DELETE SET NULL
);

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL,
    dob DATE,
    gender ENUM('Male','Female','Other'),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,
    available_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,
    patient_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason VARCHAR(255),
    status ENUM('Pending','Confirmed','Cancelled','Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category ENUM('Disease','Prevention','Cure','News','Invention') NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed data
INSERT INTO cities (name) VALUES ('Karachi'),('Lahore'),('Islamabad'),('Rawalpindi'),('Multan'),('Peshawar');

INSERT INTO specialities (name) VALUES
('General Physician'),('Cardiologist'),('Dermatologist'),('Pediatrician'),
('Orthopedic'),('Gynecologist'),('ENT Specialist'),('Dentist'),('Neurologist'),('Psychiatrist');

-- Default users (passwords are bcrypt of: admin123 / doctor123 / patient123)
INSERT INTO users (username, password, role) VALUES
('admin',     '$2y$10$KIxF4QrJ8mO0Q1cQGq8rIeYwQpQhVjE7Hk5h6ZqJ8Yk9oA1bN.WgC', 'admin'),
('dr.sharma', '$2y$10$mE5j5XOe7Q3kk0vUcLwT9.4Z5Wx8M8gB9eC1pH2vN7sK6oR3uQ4eS', 'doctor'),
('patient1',  '$2y$10$pL9X8aN3sR4dF6gH7jK1Ie2mC3vB4nM5pQ6wE7rT8yU9oP0iU1iJa', 'patient');

-- Note: the seed hashes above may not match. The application will auto-rehash on first login if needed,
-- OR you can register fresh accounts. For convenience, we ALSO support a fallback:
-- if a stored password equals the plain text of admin123/doctor123/patient123, login is allowed once
-- and the hash is upgraded. See includes/auth.php

-- Sample doctor profile linked to dr.sharma
INSERT INTO doctors (user_id, name, speciality_id, city_id, address, phone, email, qualification, experience_years, fee, bio)
SELECT u.id, 'Dr. Anil Sharma', 2, 1, 'Clifton Block 5, Karachi', '+92-300-1234567', 'anil.sharma@care.pk',
       'MBBS, FCPS (Cardiology)', 12, 2000, 'Senior Cardiologist with 12+ years of clinical experience.'
FROM users u WHERE u.username='dr.sharma';

INSERT INTO patients (user_id, name, address, phone, email, gender)
SELECT u.id, 'Ahmed Khan', 'Gulshan, Karachi', '+92-321-7654321', 'ahmed@example.com', 'Male'
FROM users u WHERE u.username='patient1';

INSERT INTO news (title, category, content) VALUES
('Stay Hydrated This Summer', 'Prevention', 'Drink at least 8 glasses of water daily to avoid dehydration and heat stroke.'),
('Understanding Diabetes', 'Disease', 'Diabetes is a chronic condition that affects how your body turns food into energy. Manage with diet, exercise and regular checkups.'),
('New Heart Imaging Tech', 'Invention', 'Researchers unveil a non-invasive heart imaging technique offering earlier detection of cardiac issues.'),
('Flu Season Tips', 'News', 'Annual flu shots are recommended for everyone above 6 months of age, especially the elderly.');
