DROP DATABASE IF EXISTS bnmit_parking_db;
CREATE DATABASE bnmit_parking_db;
USE bnmit_parking_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    contact_no VARCHAR(15) NOT NULL,
    role ENUM('Student','Faculty','Visitor','Admin') NOT NULL,
    created_date DATE NOT NULL
);

CREATE TABLE vehicles (
    vehicle_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vehicle_number VARCHAR(20) UNIQUE NOT NULL,
    model VARCHAR(50),
    vehicle_type ENUM('Two Wheeler','Four Wheeler') NOT NULL,
    color VARCHAR(30),
    registered_date DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE parking_slots (
    slot_id INT AUTO_INCREMENT PRIMARY KEY,
    slot_number VARCHAR(20) UNIQUE NOT NULL,
    slot_type ENUM('Two Wheeler','Four Wheeler') NOT NULL,
    zone VARCHAR(50) NOT NULL,
    location_desc VARCHAR(150),
    status ENUM('Available','Occupied','Reserved','Maintenance') DEFAULT 'Available'
);

CREATE TABLE parking_entries (
    entry_id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT NOT NULL,
    slot_id INT NOT NULL,
    entry_time DATETIME NOT NULL,
    exit_time DATETIME NULL,
    duration_hours DECIMAL(5,2) DEFAULT 0,
    status ENUM('Active','Completed') DEFAULT 'Active',
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(vehicle_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    FOREIGN KEY (slot_id) REFERENCES parking_slots(slot_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    entry_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_mode ENUM('Cash','UPI','Card') NOT NULL,
    payment_date DATE NOT NULL,
    payment_status ENUM('Paid','Pending') DEFAULT 'Pending',
    FOREIGN KEY (entry_id) REFERENCES parking_entries(entry_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE penalties (
    penalty_id INT AUTO_INCREMENT PRIMARY KEY,
    entry_id INT NOT NULL,
    reason VARCHAR(150) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    issue_date DATE NOT NULL,
    status ENUM('Paid','Unpaid') DEFAULT 'Unpaid',
    FOREIGN KEY (entry_id) REFERENCES parking_entries(entry_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE login_users (
    login_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,
    role ENUM('Admin','User') NOT NULL,
    user_id INT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);

INSERT INTO users (name, email, contact_no, role, created_date) VALUES
('BNMIT Admin', 'admin@bnmit.edu', '9999999999', 'Admin', '2026-05-01'),
('Aarav Sharma', 'aarav@bnmit.edu', '9876543210', 'Student', '2026-05-02'),
('Dr. Kavya Rao', 'kavya@bnmit.edu', '9876500001', 'Faculty', '2026-05-02'),
('Meera Iyer', 'meera@bnmit.edu', '9876500002', 'Student', '2026-05-03'),
('Visitor One', 'visitor1@example.com', '9876500003', 'Visitor', '2026-05-03');

INSERT INTO vehicles (user_id, vehicle_number, model, vehicle_type, color, registered_date) VALUES
(2, 'KA01AB1234', 'Hyundai i20', 'Four Wheeler', 'White', '2026-05-04'),
(2, 'KA01CD5678', 'Royal Enfield Classic', 'Two Wheeler', 'Black', '2026-05-04'),
(3, 'KA05EF9012', 'Honda Activa', 'Two Wheeler', 'Grey', '2026-05-05'),
(4, 'KA02GH3456', 'Toyota Glanza', 'Four Wheeler', 'Red', '2026-05-05'),
(5, 'KA03JK7890', 'TVS Jupiter', 'Two Wheeler', 'Blue', '2026-05-06');

INSERT INTO parking_slots (slot_number, slot_type, zone, location_desc, status) VALUES
('A-01', 'Four Wheeler', 'Zone A', 'Main Block Front', 'Occupied'),
('A-02', 'Four Wheeler', 'Zone A', 'Main Block Front', 'Available'),
('A-03', 'Four Wheeler', 'Zone A', 'Admin Block Side', 'Available'),
('B-01', 'Two Wheeler', 'Zone B', 'Library Lane', 'Occupied'),
('B-02', 'Two Wheeler', 'Zone B', 'Library Lane', 'Available'),
('C-01', 'Four Wheeler', 'Zone C', 'Auditorium Rear', 'Reserved'),
('C-02', 'Two Wheeler', 'Zone C', 'Auditorium Rear', 'Maintenance'),
('D-01', 'Two Wheeler', 'Zone D', 'Canteen Side', 'Available');

INSERT INTO parking_entries (vehicle_id, slot_id, entry_time, exit_time, duration_hours, status) VALUES
(1, 1, '2026-05-11 08:30:00', NULL, 0.00, 'Active'),
(2, 4, '2026-05-11 09:00:00', NULL, 0.00, 'Active'),
(3, 5, '2026-05-10 08:00:00', '2026-05-10 12:00:00', 4.00, 'Completed'),
(4, 2, '2026-05-09 10:00:00', '2026-05-09 13:30:00', 3.50, 'Completed'),
(5, 8, '2026-05-08 09:15:00', '2026-05-08 11:15:00', 2.00, 'Completed');

INSERT INTO payments (entry_id, amount, payment_mode, payment_date, payment_status) VALUES
(3, 60.00, 'UPI', '2026-05-10', 'Paid'),
(4, 70.00, 'Cash', '2026-05-09', 'Paid'),
(5, 40.00, 'Card', '2026-05-08', 'Paid'),
(1, 30.00, 'UPI', '2026-05-11', 'Pending');

INSERT INTO penalties (entry_id, reason, amount, issue_date, status) VALUES
(1, 'Parked beyond permitted campus hours', 100.00, '2026-05-11', 'Unpaid'),
(2, 'Helmet rule violation at parking gate', 50.00, '2026-05-11', 'Unpaid'),
(4, 'Parked outside designated slot', 200.00, '2026-05-09', 'Paid');

INSERT INTO login_users (username, password, role, user_id) VALUES
('admin', 'password', 'Admin', 1),
('student', 'password', 'User', 2),
('faculty', 'password', 'User', 3),
('visitor', 'password', 'User', 5);

-- Report/demo queries:
-- 1. Active Parking Entries
-- SELECT pe.entry_id, u.name, v.vehicle_number, ps.slot_number, pe.entry_time, pe.status
-- FROM parking_entries pe
-- JOIN vehicles v ON pe.vehicle_id = v.vehicle_id
-- JOIN users u ON v.user_id = u.user_id
-- JOIN parking_slots ps ON pe.slot_id = ps.slot_id
-- WHERE pe.status = 'Active';

-- 2. Slot Availability Report
-- SELECT slot_type, status, COUNT(*) AS total_slots
-- FROM parking_slots
-- GROUP BY slot_type, status;

-- 3. Payment Report
-- SELECT p.payment_id, u.name, v.vehicle_number, p.amount, p.payment_mode, p.payment_status, p.payment_date
-- FROM payments p
-- JOIN parking_entries pe ON p.entry_id = pe.entry_id
-- JOIN vehicles v ON pe.vehicle_id = v.vehicle_id
-- JOIN users u ON v.user_id = u.user_id;

-- 4. Penalty Report
-- SELECT pn.penalty_id, u.name, v.vehicle_number, pn.reason, pn.amount, pn.status
-- FROM penalties pn
-- JOIN parking_entries pe ON pn.entry_id = pe.entry_id
-- JOIN vehicles v ON pe.vehicle_id = v.vehicle_id
-- JOIN users u ON v.user_id = u.user_id;

-- 5. User-wise Vehicle Count
-- SELECT u.name, u.role, COUNT(v.vehicle_id) AS total_vehicles
-- FROM users u
-- LEFT JOIN vehicles v ON u.user_id = v.user_id
-- GROUP BY u.user_id, u.name, u.role;

-- 6. Completed Parking Duration Report
-- SELECT pe.entry_id, v.vehicle_number, ps.slot_number, pe.entry_time, pe.exit_time, pe.duration_hours
-- FROM parking_entries pe
-- JOIN vehicles v ON pe.vehicle_id = v.vehicle_id
-- JOIN parking_slots ps ON pe.slot_id = ps.slot_id
-- WHERE pe.status = 'Completed';
