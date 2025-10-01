DROP DATABASE IF EXISTS user_orders_db;

-- Создать заново
CREATE DATABASE user_orders_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE user_orders_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    user_id INT NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_cost (cost),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert users
INSERT INTO users (name, email) VALUES 
('John Smith', 'john.smith@example.com'),
('Maria Johnson', 'maria.johnson@example.com'),
('Alex Brown', 'alex.brown@example.com'),
('Emma Davis', 'emma.davis@example.com'),
('Mike Wilson', 'mike.wilson@example.com'),
('Sarah Miller', 'sarah.miller@example.com'),
('David Taylor', 'david.taylor@example.com'),
('Lisa Anderson', 'lisa.anderson@example.com'),
('Kevin Martin', 'kevin.martin@example.com'),
('Jennifer Thomas', 'jennifer.thomas@example.com'),
('Robert White', 'robert.white@example.com'),
('Amanda Harris', 'amanda.harris@example.com'),
('Daniel Clark', 'daniel.clark@example.com'),
('Michelle Lewis', 'michelle.lewis@example.com'),
('James Walker', 'james.walker@example.com'),
('Jessica Hall', 'jessica.hall@example.com'),
('Christopher Young', 'christopher.young@example.com'),
('Elizabeth King', 'elizabeth.king@example.com'),
('Matthew Scott', 'matthew.scott@example.com'),
('Stephanie Green', 'stephanie.green@example.com');

-- Insert orders
INSERT INTO orders (title, cost, user_id, status) VALUES 
-- Orders for John Smith (user_id = 1)
('MacBook Pro 16"', 2500.00, 1, 'completed'),
('iPhone 15 Pro', 1200.00, 1, 'completed'),
('AirPods Pro', 250.00, 1, 'processing'),
('Magic Mouse', 80.00, 1, 'pending'),

-- Orders for Maria Johnson (user_id = 2)
('iPad Pro 12.9"', 1100.00, 2, 'completed'),
('iPad Case', 50.00, 2, 'completed'),
('Apple Pencil', 130.00, 2, 'completed'),
('Magic Keyboard', 300.00, 2, 'processing'),

-- Orders for Alex Brown (user_id = 3)
('Gaming Laptop ASUS ROG', 1800.00, 3, 'completed'),
('Gaming Mouse Razer', 70.00, 3, 'completed'),
('Mechanical Keyboard', 150.00, 3, 'completed'),
('Gaming Monitor 27"', 450.00, 3, 'pending'),

-- Orders for Emma Davis (user_id = 4)
('Samsung Galaxy S24', 1000.00, 4, 'completed'),
('Samsung Watch', 250.00, 4, 'processing'),
('Phone Case', 25.00, 4, 'completed'),
('Wireless Earbuds', 180.00, 4, 'completed'),

-- Orders for Mike Wilson (user_id = 5)
('Canon EOS R6 Camera', 2200.00, 5, 'completed'),
('Camera Lens 50mm', 280.00, 5, 'completed'),
('Camera Tripod', 120.00, 5, 'pending'),
('Camera Bag', 75.00, 5, 'completed'),

-- Orders for Sarah Miller (user_id = 6)
('Dell XPS Laptop', 1400.00, 6, 'completed'),
('External Monitor 24"', 280.00, 6, 'processing'),
('USB-C Dock', 120.00, 6, 'completed'),
('Webcam 4K', 150.00, 6, 'pending'),

-- Orders for David Taylor (user_id = 7)
('PlayStation 5', 500.00, 7, 'completed'),
('Game: Spider-Man 2', 70.00, 7, 'completed'),
('Extra Controller', 75.00, 7, 'completed'),
('Gaming Headset', 120.00, 7, 'processing'),

-- Orders for Lisa Anderson (user_id = 8)
('iMac 24"', 1500.00, 8, 'completed'),
('Magic Trackpad', 130.00, 8, 'completed'),
('External SSD 1TB', 180.00, 8, 'pending'),
('USB-C Cable', 25.00, 8, 'completed'),

-- Orders for Kevin Martin (user_id = 9)
('HP Spectre Laptop', 1300.00, 9, 'processing'),
('Graphics Tablet Wacom', 350.00, 9, 'completed'),
('Laser Printer', 280.00, 9, 'pending'),
('Printer Paper', 12.00, 9, 'completed'),

-- Orders for Jennifer Thomas (user_id = 10)
('Google Pixel 8', 700.00, 10, 'completed'),
('Smart Watch Fitbit', 150.00, 10, 'processing'),
('Fitness Tracker', 55.00, 10, 'completed'),
('Portable Speaker', 85.00, 10, 'pending'),

-- Additional orders
('Wireless Headphones', 120.00, 11, 'completed'),
('Office Chair', 200.00, 12, 'pending'),
('Desk Lamp', 35.00, 13, 'completed'),
('Network Router', 90.00, 14, 'processing'),
('External Hard Drive', 95.00, 15, 'completed'),
('Computer Mouse', 25.00, 16, 'pending'),
('Keyboard', 45.00, 17, 'completed'),
('Monitor Stand', 60.00, 18, 'processing'),
('Laptop Stand', 40.00, 19, 'completed'),
('USB Hub', 30.00, 20, 'pending');