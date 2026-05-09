# ESC Food Hub

ESC Food Hub is a LAN-based food ordering system for an internet cafe and food hub. The goal is to let customers place food and drink orders directly from their assigned computer station while staff receive, prepare, and deliver those orders to the correct PC.

This repository contains the planning documentation and first PHP/XAMPP implementation pass for the project.

## Screenshots

### Customer Menu

![Customer menu with food cards and live order summary](docs/screenshots/customer-menu.png)

### Delivered Order Status

![Delivered order status with order again button](docs/screenshots/order-status-delivered.png)

### Admin Dashboard

![Admin dashboard for active orders](docs/screenshots/admin-dashboard.png)

### Admin Menu Management

![Admin menu management with image upload controls](docs/screenshots/admin-menu-management.png)

## Product Goal

Reduce manual ordering delays, miscommunication, and customer movement inside the cafe by providing a local ordering system that works over the cafe's LAN.

## Target Users

- Customers using ESC internet cafe PCs
- Food hub staff who receive and prepare orders
- Admin or manager who maintains menu items, prices, availability, and order records

## Recommended Stack

The research document is aligned with a PHP/XAMPP/MySQL implementation. The recommended MVP stack is:

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Local server: XAMPP
- Network: Local Area Network access through the server PC
- Authentication: PHP sessions for admin access
- Near real-time updates: AJAX polling for MVP

## Documentation

- [Architecture](docs/architecture.md)
- [Features](docs/features.md)
- [API](docs/api.md)
- [Database](docs/database.md)
- [Development Notes](docs/dev-notes.md)

## Local Setup

1. Install XAMPP with PHP 8+ and MySQL/MariaDB.
2. Copy `.env.example` to `.env`.
3. Create the database by importing:
   - `database/schema.sql`
   - `database/seed.sql`
4. Serve the `public/` directory through Apache/XAMPP, or run the PHP built-in server from the project root:

```powershell
php -S localhost:8000 -t public
```

5. Open:
   - Customer page: `http://localhost:8000/customer/index.php?station=PC-01`
   - Admin page: `http://localhost:8000/admin/login.php`

Seed admin login:

- Username: `admin`
- Password: `password`

Change the seed password before real use.

## Verification

When PHP is installed or available through XAMPP, run:

```powershell
php tests/run.php
```

## Current Status

The first MVP slice is scaffolded:

- Customer menu and order submission
- Customer order status page
- Admin login/logout
- Admin active orders dashboard
- Admin order status updates
- Admin menu item creation/editing/availability management
- MySQL schema and seed data
