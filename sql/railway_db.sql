-- ============================================
-- RAILWAY RESERVATION SYSTEM - DATABASE SETUP
-- Run this in phpMyAdmin SQL tab
-- ============================================

CREATE DATABASE IF NOT EXISTS railway_db;
USE railway_db;

-- TRAINS TABLE
CREATE TABLE IF NOT EXISTS trains (
    train_id INT AUTO_INCREMENT PRIMARY KEY,
    train_number VARCHAR(10) NOT NULL UNIQUE,
    train_name VARCHAR(100) NOT NULL,
    source VARCHAR(50) NOT NULL,
    destination VARCHAR(50) NOT NULL,
    departure_time TIME NOT NULL,
    arrival_time TIME NOT NULL,
    total_seats INT NOT NULL DEFAULT 100,
    available_seats INT NOT NULL DEFAULT 100,
    fare DECIMAL(8,2) NOT NULL,
    train_type ENUM('Express', 'Superfast', 'Rajdhani', 'Shatabdi', 'Local') DEFAULT 'Express'
);

-- PASSENGERS TABLE
CREATE TABLE IF NOT EXISTS passengers (
    passenger_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL
);

-- RESERVATIONS TABLE
CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    pnr_number VARCHAR(20) NOT NULL UNIQUE,
    train_id INT NOT NULL,
    passenger_id INT NOT NULL,
    journey_date DATE NOT NULL,
    seat_number VARCHAR(10),
    seat_class ENUM('Sleeper', '3AC', '2AC', '1AC', 'General') DEFAULT 'Sleeper',
    status ENUM('Confirmed', 'Waitlisted', 'Cancelled') DEFAULT 'Confirmed',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_fare DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (train_id) REFERENCES trains(train_id),
    FOREIGN KEY (passenger_id) REFERENCES passengers(passenger_id)
);

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SAMPLE TRAIN DATA
INSERT INTO trains (train_number, train_name, source, destination, departure_time, arrival_time, total_seats, available_seats, fare, train_type) VALUES
('12001', 'Shatabdi Express', 'Mumbai', 'Delhi', '06:00:00', '22:00:00', 150, 150, 1200.00, 'Shatabdi'),
('12002', 'Rajdhani Express', 'Delhi', 'Mumbai', '16:35:00', '08:35:00', 200, 200, 1800.00, 'Rajdhani'),
('12003', 'Duronto Express', 'Pune', 'Bangalore', '07:15:00', '19:30:00', 180, 180, 950.00, 'Superfast'),
('12004', 'Garib Rath', 'Hyderabad', 'Chennai', '08:00:00', '18:00:00', 200, 200, 650.00, 'Express'),
('12005', 'Jan Shatabdi', 'Mumbai', 'Goa', '05:30:00', '12:30:00', 120, 120, 750.00, 'Shatabdi'),
('12006', 'Karnataka Exp', 'Bangalore', 'Delhi', '20:00:00', '07:30:00', 250, 250, 1400.00, 'Express'),
('12007', 'Deccan Queen', 'Pune', 'Mumbai', '07:15:00', '10:25:00', 100, 100, 350.00, 'Express'),
('12008', 'Golden Temple Mail', 'Mumbai', 'Amritsar', '21:30:00', '23:45:00', 180, 180, 1600.00, 'Express');

-- VIEW: Reservation details with passenger and train info
CREATE OR REPLACE VIEW reservation_details AS
SELECT 
    r.reservation_id,
    r.pnr_number,
    r.journey_date,
    r.seat_number,
    r.seat_class,
    r.status,
    r.total_fare,
    r.booking_date,
    p.full_name,
    p.age,
    p.gender,
    p.phone,
    p.email,
    t.train_number,
    t.train_name,
    t.source,
    t.destination,
    t.departure_time,
    t.arrival_time
FROM reservations r
JOIN passengers p ON r.passenger_id = p.passenger_id
JOIN trains t ON r.train_id = t.train_id;
