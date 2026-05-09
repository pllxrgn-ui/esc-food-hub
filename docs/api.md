# API and Route Plan

This project is expected to start as a PHP/XAMPP application. The routes below can be implemented as PHP endpoints or controller actions.

## Response Style

For AJAX endpoints, use JSON responses:

```json
{
  "success": true,
  "data": {},
  "message": "Request completed."
}
```

For errors:

```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Please select at least one item."
  }
}
```

## Authentication Routes

### POST /auth/login

Logs in an admin user.

Request fields:

- `username`
- `password`

Success:

- Starts an admin session.

### POST /auth/logout

Logs out the current admin session.

## Customer Routes

### GET /customer/menu

Returns active menu categories and items.

Expected behavior:

- Show active items.
- Mark unavailable items clearly.
- Do not expose hidden or inactive items.

### POST /customer/orders

Creates a customer order.

Request fields:

- `pc_code`
- `items`
- `notes`

Validation:

- PC station must exist and be active.
- Order must contain at least one item.
- Quantities must be positive numbers.
- Items must exist and be available.
- Total must be computed on the server from database prices.
- Billing method is server-controlled and defaults to the PC session bill.

### GET /customer/orders/{order_number}

Returns the current order details and status for the customer.

## Admin Routes

Admin POST routes require an authenticated admin session and a valid `csrf_token` submitted from the rendered form.

### GET /admin/orders/active

Returns active orders for the dashboard.

Active statuses:

- `pending`
- `preparing`
- `ready`

### GET /admin/orders/{id}

Returns a single order with line items and status history.

### PATCH /admin/orders/{id}/status

Updates order status.

Request fields:

- `status`

Validation:

- Admin must be logged in.
- Status must be one of the allowed order statuses.
- Delivered orders should set `completed_at`.

### GET /admin/menu

Returns menu items and categories for management.

Implemented as:

```text
GET /admin/menu.php
```

### POST /admin/menu-items

Creates a menu item.

Implemented as:

```text
POST /admin/save-menu-item.php
```

Request fields:

- `category_id`
- `name`
- `description`
- `price`
- `is_available`
- `image` optional JPG, PNG, or WebP file up to 3 MB

### PATCH /admin/menu-items/{id}

Updates a menu item.

Implemented through `POST /admin/save-menu-item.php` with `action=update`.

Optional uploaded image files replace the customer-facing item photo. If no file is uploaded, the existing image path is preserved.

### PATCH /admin/menu-items/{id}/availability

Updates only availability.

Request fields:

- `is_available`

### DELETE /admin/menu-items/{id}

Soft-deactivates a menu item.

Implemented through `POST /admin/save-menu-item.php` with `action=deactivate`.

Expected behavior:

- Do not physically delete old menu items if they are referenced by historical orders.
- Set `is_active` to false.

## Error Cases

Handle these clearly:

- Invalid login
- Expired admin session
- Missing PC station
- Unavailable menu item
- Empty order
- Invalid quantity
- Database connection failure
- Invalid status transition
