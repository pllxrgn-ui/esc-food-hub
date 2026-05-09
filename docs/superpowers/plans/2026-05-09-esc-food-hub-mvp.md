# ESC Food Hub MVP Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build the first school-document-aligned PHP/XAMPP/MySQL vertical slice for ESC Food Hub.

**Architecture:** Use a simple PHP application with public entry points, service classes for business rules, repositories for database access, validators for untrusted input, and MySQL schema/seed files. The MVP proves the core flow: a customer submits an order from a PC station and admin/staff can view and update it.

**Tech Stack:** PHP, MySQL, XAMPP, HTML, CSS, JavaScript, AJAX polling.

---

## File Structure

- `public/`: browser-accessible pages and AJAX endpoints.
- `public/assets/`: CSS and JavaScript.
- `src/Config/`: application and database configuration.
- `src/Database/`: PDO connection factory.
- `src/Repositories/`: database access classes.
- `src/Services/`: order, menu, and auth business logic.
- `src/Support/`: common helpers.
- `src/Validators/`: request validation.
- `database/`: schema and seed SQL.
- `tests/`: lightweight PHP tests that can run without Composer.

## Tasks

### Task 1: Project Foundation

**Files:**
- Create: `.gitignore`
- Create: `.env.example`
- Create: `src/Support/autoload.php`
- Create: `src/Support/env.php`
- Create: `src/Support/response.php`
- Create: `src/Config/app.php`
- Create: `src/Config/database.php`
- Create: `src/Database/Connection.php`

- [ ] Add root config and helper files.
- [ ] Verify PHP syntax once PHP is available.

### Task 2: Database Schema

**Files:**
- Create: `database/schema.sql`
- Create: `database/seed.sql`
- Modify: `docs/database.md`

- [ ] Add normalized tables for admins, stations, categories, items, orders, order items, and status logs.
- [ ] Add seed data for one admin, PC stations, categories, and menu items.

### Task 3: TDD Order Creation Service

**Files:**
- Create: `tests/OrderServiceTest.php`
- Create: `tests/run.php`
- Create: `src/Services/OrderService.php`
- Create: `src/Validators/OrderValidator.php`

- [ ] Write tests for empty orders, unavailable items, and successful order total calculation.
- [ ] Implement validator and order service to pass those tests.

### Task 4: Database Repositories

**Files:**
- Create: `src/Repositories/MenuRepository.php`
- Create: `src/Repositories/OrderRepository.php`
- Create: `src/Repositories/AdminRepository.php`
- Create: `src/Repositories/StationRepository.php`

- [ ] Add repository methods needed by customer and admin pages.
- [ ] Keep SQL parameterized with PDO prepared statements.

### Task 5: Customer Flow

**Files:**
- Create: `public/index.php`
- Create: `public/customer/index.php`
- Create: `public/customer/create-order.php`
- Create: `public/customer/order-status.php`
- Create: `public/assets/app.css`
- Create: `public/assets/customer.js`

- [ ] Render menu grouped by category.
- [ ] Submit orders with PC code and quantities.
- [ ] Show clear success and error states.

### Task 6: Admin Flow

**Files:**
- Create: `src/Services/AuthService.php`
- Create: `public/admin/login.php`
- Create: `public/admin/logout.php`
- Create: `public/admin/dashboard.php`
- Create: `public/admin/update-order-status.php`
- Create: `public/assets/admin.js`

- [ ] Protect dashboard with admin session.
- [ ] Show active orders.
- [ ] Allow status updates.

### Task 7: Documentation and Verification

**Files:**
- Modify: `README.md`
- Modify: `docs/api.md`
- Modify: `docs/dev-notes.md`

- [ ] Add setup notes.
- [ ] Add verification commands.
- [ ] Record known limitations.

