# VehServ - Online Vehicle Service Booking System

A PHP/MySQL web application for booking vehicle service appointments online.

## Setup

1. Place the project folder inside your web server root (e.g., `C:\laragon\www\` or `C:\xampp\htdocs\`)
2. Import `vehicle_service_db.sql` into phpMyAdmin (creates database `vehicle_service_db`)
3. Update DB credentials in `includes/config.php` if needed
4. Access at `http://localhost/vehicle_service`

## Default Login Credentials

| Role      | Email                    | Password    |
|-----------|--------------------------|-------------|
| Admin     | admin@vehicleservice.com | admin123    |
| Mechanic  | rajesh@vs.com            | mechanic123 |
| User      | user1@gmail.com          | user123     |

## Project Structure

| Path | Description |
|------|-------------|
| `index.php` | Public homepage (services, about, contact form, reviews) |
| `login.php` / `register.php` | User authentication |
| `includes/config.php` | DB connection, helper functions, site-wide config |
| `includes/header.php` / `footer.php` | Shared layout (navbar, footer, JS) |
| `admin/` | Admin panel — manage bookings, services, mechanics, users, messages |
| `user/` | User dashboard — book services, manage vehicles, checkout, reviews |
| `mechanic/` | Mechanic panel — view assigned jobs, update booking status |
| `css/` / `js/` / `lib/` | Stylesheets, scripts, and third-party libraries |
| `assets/` | Additional CSS/JS |
| `img/` | Images and carousel graphics |

## Features

- Three user roles: User, Mechanic, Admin
- Online booking with date/time/mechanic selection
- Online payment (Card / UPI) — mock implementation
- Review system with star ratings
- Admin reply system for contact messages
- Responsive UI (Bootstrap 5)

## Tech Stack

PHP 8, MySQL 8, Bootstrap 5, jQuery, Font Awesome
