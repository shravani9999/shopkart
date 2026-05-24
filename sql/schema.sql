-- ShopKart database schema
-- Run this in phpMyAdmin (or `mysql -u root shopkart < sql/schema.sql`)
-- after creating an empty database named `shopkart`.

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    category VARCHAR(80) DEFAULT 'General',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed: sample products so the homepage isn't empty on first run.
INSERT INTO products (name, slug, description, price, stock, category) VALUES
('Wireless Mouse', 'wireless-mouse', 'A comfortable 2.4 GHz wireless mouse with USB receiver. Ideal for office and travel.', 599.00, 25, 'Accessories'),
('Mechanical Keyboard', 'mechanical-keyboard', '87-key tenkeyless mechanical keyboard with blue switches and RGB backlight.', 3499.00, 12, 'Accessories'),
('USB-C Hub 7-in-1', 'usb-c-hub-7-in-1', 'Expand your laptop with HDMI, USB 3.0, SD card and PD charging in one tidy hub.', 1899.00, 18, 'Accessories'),
('Noise-Cancelling Headphones', 'noise-cancelling-headphones', 'Over-ear Bluetooth headphones with active noise cancellation and 30-hour battery life.', 4999.00, 9, 'Audio'),
('27-inch 4K Monitor', '27-inch-4k-monitor', 'IPS 4K monitor with HDR10 support, ideal for design and development workflows.', 24999.00, 5, 'Displays'),
('Ergonomic Office Chair', 'ergonomic-office-chair', 'Mesh-back ergonomic chair with lumbar support and adjustable armrests.', 8999.00, 7, 'Furniture');
