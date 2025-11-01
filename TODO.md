# Agriculture Equipment Rental Management System - TODO

## Database Setup
- [x] Create rental_management.sql with tables: users (add aadhaar for farmers), equipment, bookings

## Core Files
- [x] Create db_connect.php for MySQL connection
- [x] Create CSS/style.css for basic styling
- [x] Create /uploads/ directory for equipment images

## Authentication
- [x] Create register.php (user registration with role selection, Aadhaar for farmers)
- [x] Create login.php (user login with sessions)
- [x] Create logout.php

## Main Pages
- [x] Create index.php (home page with equipment listing and "Book Now")
- [x] Create home.php (role-based dashboard after login)

## Equipment Management
- [x] Create add_equipment.php (owners add equipment)
- [x] Create view_equipment.php (view all equipment with search/filter)

## Booking System
- [x] Create book_equipment.php (farmers book equipment, verify Aadhaar)
- [x] Create my_bookings.php (farmers view booking history)
- [x] Create owner_dashboard.php (owners view equipment and bookings)
- [x] Create approve_booking.php (owners approve/reject bookings)

## Enhancements
- [x] Add simulated payment confirmation (alert after approval)
- [x] Add basic JavaScript for confirmations and search functionality

## Testing
- [x] Test user registration and login
- [x] Test equipment CRUD operations
- [x] Test booking process with Aadhaar verification
- [x] Test approval and simulated payment
