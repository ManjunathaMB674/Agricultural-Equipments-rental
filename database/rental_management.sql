-- Agriculture Equipment Rental Management System Database

CREATE DATABASE IF NOT EXISTS rental_management;
USE rental_management;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('farmer', 'owner', 'admin') NOT NULL,
    aadhaar VARCHAR(12) NULL, -- Only for farmers
    status ENUM('pending', 'approved') DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Equipment table
CREATE TABLE equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL,
    rent_per_day DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    availability_start DATE NOT NULL,
    availability_end DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    equipment_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
    total_cost DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending', 'paid') DEFAULT 'pending',
    payment_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO users (name, email, password, role, aadhaar) VALUES
('Admin User', 'admin@example.com', '$2y$10$examplehashedpassword', 'admin', NULL),
('Farmer John', 'farmer@example.com', '$2y$10$examplehashedpassword', 'farmer', '123456789012'),
('Owner Jane', 'owner@example.com', '$2y$10$examplehashedpassword', 'owner', NULL);

INSERT INTO equipment (owner_id, name, type, rent_per_day, description, availability_start, availability_end) VALUES
(3, 'Tractor Model X', 'tractor', 500.00, 'Powerful tractor for farming', '2023-01-01', '2023-12-31'),
(3, 'Harvester Y', 'harvester', 800.00, 'Efficient harvester', '2023-01-01', '2023-12-31');
