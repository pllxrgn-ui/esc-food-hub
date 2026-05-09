USE esc_food_hub;

INSERT INTO admins (name, username, password_hash)
VALUES
  ('ESC Admin', 'admin', '$2y$10$CTkNn4KumicEs8x.40THFujAoEtgh/vJCms4myVdPWykyxARFNKBa')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  password_hash = VALUES(password_hash),
  is_active = 1;

INSERT INTO pc_stations (pc_code, station_name)
VALUES
  ('PC-01', 'Computer Station 1'),
  ('PC-02', 'Computer Station 2'),
  ('PC-03', 'Computer Station 3'),
  ('PC-04', 'Computer Station 4'),
  ('PC-05', 'Computer Station 5')
ON DUPLICATE KEY UPDATE station_name = VALUES(station_name);

INSERT INTO menu_categories (id, name, sort_order)
VALUES
  (1, 'Meals', 1),
  (2, 'Snacks', 2),
  (3, 'Drinks', 3)
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);

INSERT INTO menu_items (category_id, name, description, price, is_available, is_active, image_path)
VALUES
  (1, 'Burger', 'Classic cafe burger for quick meals.', 55.00, 1, 1, '/assets/images/menu/burger.png'),
  (1, 'Hotdog Sandwich', 'Simple hotdog sandwich for gaming sessions.', 45.00, 1, 1, '/assets/images/menu/hotdog-sandwich.png'),
  (2, 'Fries', 'Crispy fries served hot.', 35.00, 1, 1, '/assets/images/menu/fries.png'),
  (2, 'Nachos', 'Snack plate with cheese sauce.', 50.00, 1, 1, '/assets/images/menu/nachos.png'),
  (3, 'Iced Tea', 'Cold house iced tea.', 25.00, 1, 1, '/assets/images/menu/iced-tea.png'),
  (3, 'Bottled Water', 'Clean bottled water.', 20.00, 1, 1, '/assets/images/menu/bottled-water.png')
ON DUPLICATE KEY UPDATE
  category_id = VALUES(category_id),
  description = VALUES(description),
  price = VALUES(price),
  is_available = VALUES(is_available),
  is_active = VALUES(is_active),
  image_path = VALUES(image_path);
