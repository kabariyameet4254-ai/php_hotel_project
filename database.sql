CREATE DATABASE IF NOT EXISTS hotel_nepture_inn;
USE hotel_nepture_inn;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    room_type VARCHAR(50),
    guest_count INT,
    guest_name VARCHAR(100),
    aadhar_no VARCHAR(20),
    check_in DATE,
    check_out DATE,
    status ENUM('Booked', 'Cancelled') DEFAULT 'Booked'
);

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    attendance_days INT,
    hours_worked INT,
    salary_per_day DECIMAL(10,2)
);

-- Pehla nu table kadhi ne navu advance table banavishu
DROP TABLE IF EXISTS rooms;

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    total_rooms INT DEFAULT 5, -- Darek room ni capacity 5 chhe
    image_url VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    message TEXT NOT NULL,
    rating INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO rooms (room_name, price, total_rooms, image_url) VALUES
('Standard Room', 1500, 5, 'images/2_bad.webp'),
('Deluxe Twin Room', 2500, 5, 'images/rrom(1).webp'),
('Super Deluxe Room', 4000, 5, 'images/ROOM(2).webp'),
('Premium Suite', 6500, 5, 'images/inside room.webp');

-- Default Admin Entry (Password: 01)
INSERT INTO users (username, password, role) VALUES ('Admin', '$2y$10$0fmSKwLFGh8qbaPihVDMK.Bb7zec5yxFwANzqBWvgCn0wl2WoEwjO', 'admin');
