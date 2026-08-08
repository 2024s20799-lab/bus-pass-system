-- ================================================================
-- Online Bus Route Scheduling and Season Pass Management System
-- Database Schema
-- Import this file in phpMyAdmin (or run via MySQL CLI) BEFORE
-- running the website.
-- ================================================================

CREATE DATABASE IF NOT EXISTS bus_pass_system;
USE bus_pass_system;

-- ----------------------------------------------------------------
-- Table: users  (citizens + transit administrators)
-- ----------------------------------------------------------------
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  nic VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(15) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('citizen','admin') NOT NULL DEFAULT 'citizen',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------
-- Table: routes  (bus schedules + ticket pricing matrix)
-- ----------------------------------------------------------------
CREATE TABLE routes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bus_no VARCHAR(20) NOT NULL,
  source VARCHAR(100) NOT NULL,
  destination VARCHAR(100) NOT NULL,
  departure_time TIME NOT NULL,
  arrival_time TIME NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------
-- Table: pass_applications  (season pass applications + QR data)
-- ----------------------------------------------------------------
CREATE TABLE pass_applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  route_id INT NOT NULL,
  pass_type ENUM('Student','General') NOT NULL,
  address TEXT NOT NULL,
  id_document VARCHAR(255) NOT NULL,
  status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  qr_data VARCHAR(255) DEFAULT NULL,
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  approved_at TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------------
-- Seed data
-- ----------------------------------------------------------------

-- Default admin account -> email: admin@buspass.lk | password: admin123
INSERT INTO users (full_name, nic, email, phone, password, role) VALUES
('System Admin', '900000000V', 'admin@buspass.lk', '0770000000',
 '$2b$10$xQdORqaaXbLB/amg4t3Vz.P91rHhsAWus745uskyrSOqAAzkkQy1q', 'admin');

-- Sample bus routes
INSERT INTO routes (bus_no, source, destination, departure_time, arrival_time, price) VALUES
('NB-1234', 'Colombo', 'Kandy', '06:00:00', '09:00:00', 450.00),
('NB-5678', 'Negombo', 'Colombo', '07:00:00', '08:00:00', 150.00),
('NB-9012', 'Galle', 'Colombo', '05:30:00', '08:30:00', 350.00),
('NB-3456', 'Kandy', 'Jaffna', '08:00:00', '14:00:00', 900.00),
('NB-7890', 'Colombo', 'Negombo', '17:00:00', '18:00:00', 150.00);
