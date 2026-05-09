# Database Design

## Database

Recommended database name:

```text
esc_food_hub
```

The MVP database should keep menu management, PC stations, orders, order items, and status history separate.

## Tables

### admins

Stores admin/staff accounts.

Suggested columns:

- `id`
- `name`
- `username`
- `password_hash`
- `is_active`
- `created_at`
- `updated_at`

Rules:

- Store only password hashes, never plain text passwords.
- Usernames should be unique.

### pc_stations

Stores registered cafe computer stations.

Suggested columns:

- `id`
- `pc_code`
- `station_name`
- `ip_address`
- `is_active`
- `created_at`
- `updated_at`

Rules:

- `pc_code` should be unique, such as `PC-01`.
- `ip_address` is optional for MVP unless the cafe uses stable static IPs.

### menu_categories

Stores menu groupings.

Suggested columns:

- `id`
- `name`
- `sort_order`
- `is_active`
- `created_at`
- `updated_at`

Examples:

- Meals
- Snacks
- Drinks
- Add-ons

### menu_items

Stores food and drink items.

Suggested columns:

- `id`
- `category_id`
- `name`
- `description`
- `price`
- `is_available`
- `is_active`
- `image_path`
- `created_at`
- `updated_at`

Rules:

- Use `is_available` for temporary availability changes.
- Use `is_active` for hidden or discontinued items.
- Keep prices in the database and compute totals server-side.
- Store menu upload paths in `image_path`; uploaded files live under `public/assets/uploads/menu/`.

### orders

Stores order headers.

Suggested columns:

- `id`
- `order_number`
- `pc_station_id`
- `status`
- `payment_method`
- `total_amount`
- `notes`
- `created_at`
- `updated_at`
- `completed_at`

Allowed statuses:

- `pending`
- `preparing`
- `ready`
- `delivered`
- `cancelled`

Billing method:

- `time_bill`: Food order total is added to the customer's PC/session bill.

### order_items

Stores order line items.

Suggested columns:

- `id`
- `order_id`
- `menu_item_id`
- `item_name_snapshot`
- `price_snapshot`
- `quantity`
- `subtotal`
- `created_at`

Rules:

- Store item name and price snapshots so old orders remain accurate even if the menu changes later.

### order_status_logs

Stores status changes for audit trail and troubleshooting.

Suggested columns:

- `id`
- `order_id`
- `old_status`
- `new_status`
- `changed_by_admin_id`
- `created_at`

## Relationships

- One admin can create many status log entries.
- One PC station can have many orders.
- One category can have many menu items.
- One order has many order items.
- One order has many status logs.

## Seed Data

Initial seed data should include:

- One admin account
- PC stations from `PC-01` up to the number of cafe stations
- Basic menu categories
- Sample menu items for local testing

## Data Safety

- Avoid destructive schema changes once test data exists.
- Use database backups before schema updates.
- Do not store real credentials or secrets in seed files.
