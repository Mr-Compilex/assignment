
CREATE DATABASE cybermind_electronics;
USE cybermind_electronics;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    total_amount DECIMAL(10, 2),
    status VARCHAR(20) DEFAULT 'pending',
    payment_method VARCHAR(50),
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10, 2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert admin user (username: admin, password: admin123)
INSERT INTO users (username, email, password, full_name, is_admin) 
VALUES ('admin', 'admin@cybermind.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 1);

-- Insert sample products
INSERT INTO products (name, description, price, stock, category) VALUES
('iPhone 15 Pro', 'Latest Apple flagship with A17 Pro chip and titanium design', 2499000, 10, 'Mobile Phones'),
('Samsung Galaxy Watch 6', 'Advanced health tracking with sleep coaching', 899000, 15, 'Smart Watches'),
('Anker PowerCore 26800', 'Ultra-high capacity portable charger with fast charging', 129000, 25, 'Power Banks'),
('JBL Charge 5', 'Waterproof Bluetooth speaker with 20 hours playtime', 179000, 20, 'Bluetooth Speakers'),
('Sony WF-1000XM5', 'Industry-leading noise cancelling earbuds', 649000, 12, 'Wireless Earphones'),
('Anker 100W GaN Charger', 'Multi-port fast charging for laptops and phones', 119000, 30, 'Fast Chargers'),
('USB-C to Lightning Cable', 'Apple MFi certified 2m charging cable', 39000, 50, 'USB Cables');
```

