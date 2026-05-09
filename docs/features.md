# Features

## Product Summary

ESC Food Hub is a LAN-based ordering system for internet cafe users. It lets customers order food and drinks directly from their computer station, while staff receive the order on an admin dashboard and deliver it to the correct PC.

## MVP Goals

- Let customers order without leaving their seat.
- Let staff receive orders with the correct PC station.
- Let admins manage menu items, prices, and availability.
- Track order status from submission to delivery.
- Run locally through XAMPP and MySQL inside the cafe LAN.

## User Roles

### Customer

Customers use the system from a cafe PC. They do not need an account for the MVP.

Customer capabilities:

- View menu items
- See item availability
- Add items and quantities to an order
- Review order details before submission
- Submit an order from the assigned PC station
- See order status updates

### Admin or Staff

Admin/staff users operate the food hub dashboard.

Admin capabilities:

- Log in securely
- View incoming orders
- See the PC station attached to each order
- Update order status
- Manage menu items
- Upload or replace menu item photos
- Update item prices and availability
- Review completed orders

## Core Customer Workflow

1. Customer opens the ESC Food Hub ordering page on a cafe PC.
2. System identifies the station as a PC code such as `PC-01`.
3. Customer views available food and drink items.
4. Customer selects items and quantities.
5. Customer reviews item names, quantities, prices, and total.
6. Customer submits the order.
7. Order is saved and shown to staff.
8. Customer receives status updates.
9. Staff delivers the order to the customer's PC station.
10. The food order total is added to the customer's PC/session bill.

## Core Admin Workflow

1. Admin logs in.
2. Admin opens the dashboard.
3. Admin sees active orders ordered by submission time.
4. Admin updates order status as it moves through preparation.
5. Admin marks the order delivered after staff completes delivery.
6. Admin updates menu prices or availability as needed.

## Order Statuses

Use a small fixed set of statuses for MVP:

- `pending`: Order submitted and waiting for staff review.
- `preparing`: Staff is preparing the order.
- `ready`: Order is ready for delivery.
- `delivered`: Order was delivered and completed.
- `cancelled`: Order was cancelled.

## Acceptance Criteria

- Customer can load the menu from a cafe PC over the LAN.
- Customer can submit an order with at least one item.
- System stores the correct PC station for each order.
- Admin can view incoming orders without refreshing manually, using periodic updates.
- Admin can change order status.
- Customer can see the latest status for their submitted order.
- Admin can create, edit, deactivate, and update availability for menu items.
- Admin can upload a menu item photo and the customer menu displays the updated image.
- The order total is calculated using server-side database prices.
- Admin pages are inaccessible without login.

## Non-Goals for MVP

These are intentionally out of scope for the first version:

- Public internet ordering
- Mobile app
- Customer account registration
- Separate cash, GCash, or online payment processing
- Receipt printer integration
- Inventory tracking
- Loyalty points
- Advanced reports and analytics
- Cloud hosting

## Later Enhancements

- WebSocket-based real-time updates
- Sales reports by day, week, and month
- Printable receipts
- Low-stock tracking
- Admin roles and permissions
- Static IP to PC station mapping
- Backup and restore tools
