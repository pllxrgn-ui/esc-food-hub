# Development Notes

## 2026-05-09 - Session Summary

### Completed

- Reviewed the provided research document: `C:\Users\yatzv\Downloads\okay-nani.docx`.
- Identified the project as a LAN-based food ordering system for ESC Internet Cafe/Food Hub.
- Created initial project documentation before implementation.
- Defined recommended MVP stack: PHP, MySQL, XAMPP, HTML, CSS, and JavaScript.
- Documented a realistic PC station identification approach.

### Files Changed

- `README.md`
- `docs/architecture.md`
- `docs/features.md`
- `docs/database.md`
- `docs/api.md`
- `docs/dev-notes.md`

### Decisions Made

- The MVP should follow the document-aligned PHP/XAMPP/MySQL stack unless changed later.
- MAC address detection should not be treated as the MVP approach because browser-based PHP applications cannot reliably access client MAC addresses.
- The MVP should use registered PC station codes, fixed station URLs, or local station assignment.
- AJAX polling is the preferred MVP real-time strategy because it is simpler to run with XAMPP than WebSockets.
- Admin pages must be protected by login sessions.
- Order totals must be calculated server-side using database prices.

### How to Test

- No application code exists yet.
- Verify documentation by reading the files under `docs/`.
- When implementation starts, use the stack's actual commands and XAMPP setup instead of inventing test commands early.

### Next Steps

- Confirm whether to proceed with PHP/XAMPP/MySQL implementation.
- Scaffold the project folders.
- Create the MySQL schema and seed files.
- Implement customer menu and order submission first.
- Implement admin login and dashboard after the first customer order flow works.

## 2026-05-09 - Implementation Session

### Completed

- Chose the school-document-aligned PHP/XAMPP/MySQL stack.
- Added a PHP project scaffold with separated public pages, services, repositories, validators, config, and database files.
- Added MySQL schema and seed SQL.
- Added customer menu, order submission, and order status pages.
- Added admin login/logout, active orders dashboard, order status updates, and menu management.
- Added lightweight PHP tests for order-service behavior.
- Added a Superpowers implementation plan under `docs/superpowers/plans/`.

### Files Changed

- `.gitignore`
- `.env.example`
- `README.md`
- `database/schema.sql`
- `database/seed.sql`
- `docs/api.md`
- `docs/dev-notes.md`
- `docs/superpowers/plans/2026-05-09-esc-food-hub-mvp.md`
- `public/`
- `src/`
- `tests/`

### Decisions Made

- The app uses plain PHP instead of Laravel to stay close to the school document's XAMPP/PHP technical background.
- The customer station is passed as a PC code, such as `PC-01`, instead of using MAC address detection.
- Order totals are calculated in `OrderService` from database item prices.
- Historical order line items store item name and price snapshots.
- Menu item deletion is implemented as hide/restore so historical order records remain safe.

### How to Test

- Install or enable PHP/XAMPP first. PHP was not available on PATH during this session.
- Import `database/schema.sql`, then `database/seed.sql`.
- Copy `.env.example` to `.env` and confirm database credentials.
- Run `php tests/run.php`.
- Run `php -S localhost:8000 -t public`.
- Test `http://localhost:8000/customer/index.php?station=PC-01`.
- Test `http://localhost:8000/admin/login.php` with `admin` / `password`.

### Next Steps

- Run PHP syntax and test verification once PHP is installed or available through XAMPP.
- Add CSRF protection to admin POST actions before real deployment.
- Add better AJAX endpoints for dashboard and customer status polling.
- Add sales history and completed-order views.

## 2026-05-09 - Billing and Frontend Visual Pass

### Completed

- Removed the customer-facing payment method selector.
- Changed order creation so food totals are added to the PC/session bill through the `time_bill` billing method.
- Added local PNG menu images for seeded items.
- Improved the customer menu layout, typography, spacing, order panel, and mobile responsiveness.
- Added a live customer-side order summary for selected quantities.
- Made menu seed data idempotent and cleaned duplicate local menu rows caused by earlier seed re-imports.

### Files Changed

- `database/schema.sql`
- `database/seed.sql`
- `docs/api.md`
- `docs/database.md`
- `docs/dev-notes.md`
- `docs/features.md`
- `public/assets/app.css`
- `public/assets/customer.js`
- `public/assets/images/menu/`
- `public/customer/index.php`
- `public/customer/create-order.php`
- `public/customer/order-status.php`
- `public/admin/dashboard.php`
- `src/Repositories/MenuRepository.php`
- `src/Services/OrderService.php`
- `src/Validators/OrderValidator.php`
- `tests/OrderServiceTest.php`

### Decisions Made

- Billing is no longer chosen by the customer.
- The database still keeps a `payment_method` field for compatibility, but the only valid MVP value is `time_bill`.
- Food images are stored locally so the XAMPP app works offline on the cafe LAN.

### How to Test

- Run `D:\ProgramFiles\xampp\php\php.exe tests\run.php`.
- Open `http://localhost:8000/customer/index.php?station=PC-01`.
- Select quantities and confirm the order summary updates.
- Submit an order and verify it appears in the admin dashboard as a PC time bill.

## 2026-05-09 - Admin Image Upload and Visual Refinement

### Completed

- Added admin image upload support for menu item creation and updates.
- Added server-side upload validation for JPG, PNG, and WebP files up to 3 MB.
- Stored uploaded menu photos under `public/assets/uploads/menu/`.
- Preserved existing item photos when an admin edits an item without uploading a replacement.
- Improved customer and admin visual design with stronger hero sections, patterned background, warmer panels, richer buttons, admin thumbnails, and clearer form hierarchy.

### Files Changed

- `.gitignore`
- `docs/api.md`
- `docs/database.md`
- `docs/dev-notes.md`
- `docs/features.md`
- `public/admin/menu.php`
- `public/admin/save-menu-item.php`
- `public/assets/app.css`
- `public/assets/uploads/menu/.gitkeep`
- `src/Repositories/MenuRepository.php`
- `src/Services/MenuImageUploadService.php`
- `tests/MenuImageUploadServiceTest.php`
- `tests/run.php`

### Decisions Made

- Uploaded images are treated as local project/runtime assets so the system works on the cafe LAN without external image hosting.
- Admin uploads are validated by file extension, MIME type, upload status, and size before saving.
- Runtime uploaded images are ignored by git except for the `.gitkeep` folder marker.

### How to Test

- Log in at `http://localhost:8000/admin/login.php`.
- Open `http://localhost:8000/admin/menu.php`.
- Upload or replace a menu item photo.
- Open `http://localhost:8000/customer/index.php?station=PC-01` and confirm the customer card uses the uploaded photo.

## 2026-05-09 - Prepublish Review Hardening

### Completed

- Ran final automated and browser-level prepublish checks.
- Added CSRF token generation and validation for admin login and admin POST actions.
- Added CSRF test coverage.
- Confirmed README screenshots exist and render from repo-local paths.
- Confirmed runtime upload and output folders are ignored by git.

### Files Changed

- `docs/api.md`
- `docs/dev-notes.md`
- `public/admin/dashboard.php`
- `public/admin/login.php`
- `public/admin/menu.php`
- `public/admin/save-menu-item.php`
- `public/admin/update-order-status.php`
- `src/Support/csrf.php`
- `tests/CsrfTest.php`
- `tests/run.php`

### Decisions Made

- Customer ordering remains open on the LAN by PC station code.
- Admin-changing actions require a valid server-generated CSRF token.
- The public seed keeps `admin` / `password` for demo setup, but the README warns to change it before real use.

### How to Test

- Run `D:\ProgramFiles\xampp\php\php.exe tests\run.php`.
- Log in through the admin form and confirm dashboard access.
- Try admin status updates and menu saves through the rendered forms.
- Confirm direct admin access redirects to login when unauthenticated.
