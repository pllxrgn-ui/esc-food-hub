# Architecture

## System Overview

ESC Food Hub will run as a local web application inside the cafe's Local Area Network. A server PC runs XAMPP with Apache, PHP, and MySQL. Customer PCs open the customer ordering page through the server's local IP address. Staff use the admin dashboard to receive and manage orders.

```text
Customer PC Browser
  -> LAN
  -> Apache/PHP on Server PC
  -> MySQL Database
  -> Admin Dashboard Browser
```

## Recommended MVP Architecture

Use a simple PHP full-stack structure that keeps responsibilities separated:

```text
public/
  index.php
  customer/
  admin/
src/
  config/
  controllers/
  services/
  repositories/
  validators/
  views/
  helpers/
database/
  schema.sql
  seed.sql
docs/
```

## Responsibility Boundaries

- Public pages handle routing and request entry points.
- Controllers receive HTTP requests and return responses or views.
- Services contain business rules such as order creation, status changes, and menu availability rules.
- Repositories contain database queries.
- Validators check input before services receive it.
- Views render customer and admin interfaces.
- Config files hold database connection settings and application constants.

## Main Runtime Areas

### Customer Area

Customers can view menu items, build an order, submit it from their PC station, and check status updates.

### Admin Area

Admins can log in, view incoming orders, change order status, and manage menu items, prices, and availability.

### Database Layer

MySQL stores admin accounts, PC stations, menu data, orders, order items, and order status history.

## PC Station Identification

The research document mentions MAC address identification. For a browser-based PHP application, direct MAC address detection is not reliable because browsers do not expose client MAC addresses for security reasons.

Recommended MVP approach:

- Register each PC station in the system.
- Use fixed station URLs such as `customer/index.php?station=PC-01`, or store the assigned station code locally on each cafe PC.
- Optionally map local IP addresses to PC stations later if the network uses stable static IPs.

## Real-Time Strategy

For the MVP, use AJAX polling:

- Customer page checks the latest order status every few seconds.
- Admin dashboard checks incoming orders every few seconds.

This is simpler to build and easier to run on XAMPP than WebSockets. WebSockets can be considered later if the system needs faster updates.

## Security Notes

- Hash admin passwords using PHP password hashing.
- Protect all admin pages with authenticated sessions.
- Validate every submitted order and menu update.
- Do not trust prices submitted from the browser. Use database prices when computing totals.
- Keep database credentials in local config and do not commit real secrets.

