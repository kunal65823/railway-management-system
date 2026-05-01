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
    status ENUM('Confirmed', 'Waitlisted', 'Cancelled', 'Pending') DEFAULT 'Pending',
    payment_status ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Pending',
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
-- Mumbai to Delhi Route
('12001', 'Shatabdi Express', 'Mumbai', 'Delhi', '06:00:00', '22:00:00', 150, 145, 1200.00, 'Shatabdi'),
('12002', 'Rajdhani Express', 'Delhi', 'Mumbai', '16:35:00', '08:35:00', 200, 185, 1800.00, 'Rajdhani'),
('12009', 'Flying Ranee', 'Mumbai', 'Delhi', '14:30:00', '06:30:00', 180, 172, 1350.00, 'Superfast'),
('12010', 'August Kranti Raj', 'Mumbai', 'Delhi', '18:30:00', '10:30:00', 160, 158, 1400.00, 'Rajdhani'),

-- Pune to Mumbai Route
('12007', 'Deccan Queen', 'Pune', 'Mumbai', '07:15:00', '10:25:00', 100, 92, 350.00, 'Express'),
('12011', 'Indrayani Express', 'Pune', 'Mumbai', '11:15:00', '14:25:00', 120, 105, 380.00, 'Express'),
('12012', 'Sinhagad Express', 'Pune', 'Mumbai', '16:30:00', '19:40:00', 140, 130, 400.00, 'Superfast'),

-- Bangalore to Delhi Route
('12006', 'Karnataka Exp', 'Bangalore', 'Delhi', '20:00:00', '07:30:00', 250, 245, 1400.00, 'Express'),
('12013', 'Bangalore Mail', 'Bangalore', 'Delhi', '17:30:00', '08:45:00', 220, 210, 1550.00, 'Superfast'),

-- Pune to Bangalore Route
('12003', 'Duronto Express', 'Pune', 'Bangalore', '07:15:00', '19:30:00', 180, 175, 950.00, 'Superfast'),
('12014', 'Solapur Express', 'Pune', 'Bangalore', '15:45:00', '04:00:00', 160, 148, 900.00, 'Express'),

-- Hyderabad to Chennai Route
('12004', 'Garib Rath', 'Hyderabad', 'Chennai', '08:00:00', '18:00:00', 200, 188, 650.00, 'Express'),
('12015', 'Charminar Express', 'Hyderabad', 'Chennai', '21:30:00', '07:15:00', 180, 165, 700.00, 'Superfast'),

-- Mumbai to Goa Route
('12005', 'Jan Shatabdi', 'Mumbai', 'Goa', '05:30:00', '12:30:00', 120, 115, 750.00, 'Shatabdi'),
('12016', 'Konkan Railway', 'Mumbai', 'Goa', '10:15:00', '17:45:00', 150, 140, 800.00, 'Express'),

-- Mumbai to Amritsar Route
('12008', 'Golden Temple Mail', 'Mumbai', 'Amritsar', '21:30:00', '23:45:00', 180, 170, 1600.00, 'Express'),

-- Delhi to Bangalore Route
('12017', 'Karnataka Sampark Kranti', 'Delhi', 'Bangalore', '15:00:00', '07:30:00', 200, 195, 1450.00, 'Superfast'),
('12018', 'YPR Express', 'Delhi', 'Bangalore', '22:00:00', '10:15:00', 220, 208, 1500.00, 'Express'),

-- Chennai to Bangalore Route
('12019', 'Shatabdi Express', 'Chennai', 'Bangalore', '06:30:00', '12:45:00', 140, 135, 550.00, 'Shatabdi'),
('12020', 'Chennai Mail', 'Chennai', 'Bangalore', '19:45:00', '02:00:00', 180, 170, 600.00, 'Express'),

-- Kolkata to Delhi Route
('12021', 'Rajdhani Express', 'Kolkata', 'Delhi', '17:55:00', '09:55:00', 200, 192, 1700.00, 'Rajdhani'),
('12022', 'Poorva Express', 'Kolkata', 'Delhi', '19:05:00', '11:50:00', 250, 238, 1400.00, 'Express'),

-- Hyderabad to Delhi Route
('12023', 'Telangana Express', 'Hyderabad', 'Delhi', '18:55:00', '09:15:00', 200, 188, 1550.00, 'Superfast'),
('12024', 'Hussain Sagar Express', 'Hyderabad', 'Delhi', '06:00:00', '20:30:00', 180, 175, 1600.00, 'Express'),

-- Lucknow to Delhi Route
('12025', 'Lucknow Mail', 'Lucknow', 'Delhi', '22:15:00', '07:00:00', 200, 195, 900.00, 'Express'),
('12026', 'Gomti Express', 'Lucknow', 'Delhi', '14:00:00', '23:30:00', 180, 172, 850.00, 'Express'),

-- Additional popular routes
('12027', 'Tamil Nadu Express', 'Delhi', 'Chennai', '20:30:00', '13:45:00', 250, 240, 1650.00, 'Superfast'),
('12028', 'South Express', 'Delhi', 'Chennai', '22:40:00', '16:30:00', 220, 208, 1700.00, 'Express'),
('12029', 'Mysore Express', 'Bangalore', 'Mysore', '07:30:00', '10:45:00', 120, 115, 250.00, 'Local'),
('12030', 'Mysore Fast Passenger', 'Bangalore', 'Mysore', '15:00:00', '18:00:00', 100, 95, 230.00, 'Local');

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
