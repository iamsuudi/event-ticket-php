# Event Registration & Ticket Management System

A PHP-based web application for managing event registrations and ticket bookings.

## Features

- User registration and authentication
- Event creation and management (admin)
- Ticket type configuration with pricing
- Online ticket booking
- Role-based access control (admin, organizer, attendee)

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

## Installation

1. Import `database.sql` into MySQL
2. Configure database connection in `backend/config/database.php`
3. Set up virtual host pointing to `public/` directory
4. Ensure `uploads/` directory is writable

## Project Structure

- `admin/` - Admin panel pages
- `backend/` - Server-side logic and handlers
- `public/` - Customer-facing pages
- `uploads/` - Event banner images

## License

MIT License
