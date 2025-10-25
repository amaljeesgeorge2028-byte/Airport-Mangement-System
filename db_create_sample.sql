-- db_create_sample.sql
DROP DATABASE IF EXISTS airportdb;
CREATE DATABASE airportdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE airportdb;

-- users table (simple username/password - passwords stored hashed)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  fullname VARCHAR(255)
);

-- flights table
CREATE TABLE flights (
  id INT AUTO_INCREMENT PRIMARY KEY,
  flight_no VARCHAR(50) NOT NULL,
  airline VARCHAR(150) NOT NULL,
  status ENUM('Takeoff','Landed','Waiting') NOT NULL DEFAULT 'Waiting',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- sample admin user (password: KOC8422)
INSERT INTO users (username, password_hash, fullname)
VALUES ('AMSKOCHI', SHA2('KOC8422',256), 'Admin User');

-- sample flights
INSERT INTO flights (flight_no, airline, status) VALUES
('AI101','Air India','Waiting'),
('QR202','Qatar Airways','Takeoff'),
('EK303','Emirates','Landed');
