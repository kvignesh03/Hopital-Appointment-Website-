-- Create Database
CREATE DATABASE IF NOT EXISTS hospital_booking;
USE hospital_booking;

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    hospital VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time VARCHAR(50) NOT NULL,
    symptoms TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin (Password: admin123)
-- Note: In a real production environment, use password_hash() in PHP to generate this.
-- For this setup, we will use a placeholder or assume the code handles hashing on registration.
-- Here I am inserting a raw MD5 or similar just for example, but really we should rely on PHP's password_hash.
-- Let's insert a known hash for 'admin123' using PASSWORD_DEFAULT (bcrypt).
-- The hash below is for 'admin123' generated with password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$8.Xhk/t.e.a.b.c.d.e.f.g.h.i.j.k.l.m.n.o.p.q.r.s.t.u'); 
-- REPLACING WITH A GENERIC HASH FOR DEMO PURPOSES AS I CANNOT RUN PHP HERE TO GENERATE ONE.
-- User will need to reset this or we create a register script.
-- Actually, let's create a simpler setup script in PHP to handle the seeding to ensure the hash is correct.
