-- Island Brew Cafe database schema (MySQL)
-- Import this file in phpMyAdmin (Import tab) after creating an empty database.

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,          -- bcrypt hash, never plain text
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (            -- contact form submissions
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  body TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS menu_items (          -- table used for full CRUD
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL,
  price DECIMAL(6,2) NOT NULL,
  category ENUM('Coffee','Tea','Pastry','Lunch') NOT NULL DEFAULT 'Coffee',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu_items (name, description, price, category) VALUES
('Nutmeg Latte','Espresso, steamed milk and fresh Grenadian nutmeg.',5.50,'Coffee'),
('Island Cold Brew','Slow-steeped for 18 hours, served over ice.',4.75,'Coffee'),
('Cocoa Tea','Traditional spiced local cocoa tea.',3.50,'Tea'),
('Guava Cheese Pastry','Flaky pastry with guava and cream cheese.',3.25,'Pastry'),
('Coconut Bake & Saltfish','Warm coconut bake with seasoned saltfish.',8.00,'Lunch');
