TMJ Tailoring-Makeup-Jewellery Management System (XAMPP - Windows)

1) Start Apache and MySQL in XAMPP Control Panel.
2) Open phpMyAdmin: http://localhost/phpmyadmin
3) Create/import database using file: database.sql
4) Project URL:
   http://localhost/project/project%20code/tailoring_makeup_jewellery/

Default DB config in config.php:
- host: localhost
- user: root
- password: (empty)
- database: tmj_management

Flow:
- Splash screen (5 sec) -> Login/Register -> Dashboard -> Modules
- Modules linked in header: Home, Tailoring, Makeup, Jewellery, Booking, Feedback, Cart
- Profile name visible at top-right after login.

New modules:
- Profile page with image upload: profile.php
- Admin Login: admin_login.php
- Admin Dashboard Modules:
  - admin_dashboard.php
  - admin_users.php
  - admin_bookings.php
  - admin_feedback.php
  - admin_services.php
- Invoice page (PDF via browser print): invoice.php?booking_id=#

To make a user admin in phpMyAdmin SQL:
UPDATE users SET role='admin' WHERE email='yourmail@example.com';

Admin URLs:
- Login: http://localhost/project/project%20code/tailoring_makeup_jewellery/admin_login.php
