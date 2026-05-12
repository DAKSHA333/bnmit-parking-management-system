# BNMIT Parking Management System

## Abstract

BNMIT Parking Management System is a DBMS mini project that manages campus parking data using PHP, MySQL, and Bootstrap. It stores users, vehicles, parking slots, parking entries, payments, penalties, and login users in related database tables. The project demonstrates CRUD operations, primary keys, foreign keys, joins, aggregate reports, and basic role-based access.

## Features

- Login for Admin and User roles
- Dashboard with DBMS summary cards
- CRUD for users, vehicles, parking slots, parking entries, payments, and penalties
- Dropdowns for related records such as user, vehicle, slot, and entry
- Slot status update when parking entries are active or completed
- Reports using JOIN and GROUP BY queries
- Basic validation for required fields, email, contact number, unique values, positive amounts, and non-negative duration

## Tech Stack

- Frontend: HTML, CSS, Bootstrap, JavaScript through Bootstrap CDN
- Backend: PHP
- Database: MySQL
- Local Server: XAMPP

## Database Tables

- users
- vehicles
- parking_slots
- parking_entries
- payments
- penalties
- login_users

## How To Run In XAMPP

1. Copy the folder `parking_dbms` to `C:\xampp\htdocs\parking_dbms`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin.
4. Import `database.sql`.
5. Visit `http://localhost/parking_dbms/index.php`.

## Login Credentials

Admin:
- username: admin
- password: password
- role: Admin

Student/User:
- username: student
- password: password
- role: User

Faculty/User:
- username: faculty
- password: password
- role: User

Visitor/User:
- username: visitor
- password: password
- role: User

## DBMS Concepts Used

- ER model
- Primary key
- Foreign key
- Unique constraints
- NOT NULL constraints
- Normalization up to 3NF
- Joins
- GROUP BY
- CRUD operations
- Aggregate reports
- Role-based access
