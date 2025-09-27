CREATE DATABASE IF NOT EXISTS secureshop;
USE secureshop;

-- Users table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    credit_card_last4 VARCHAR(4),
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    stock_quantity INT DEFAULT 0,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Secret data table (for SQL injection flag)
CREATE TABLE secret_data (
    id INT PRIMARY KEY,
    secret_info VARCHAR(255),
    flag VARCHAR(100),
    admin_notes TEXT
);

-- Orders table
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10,2),
    order_status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Insert sample users
INSERT INTO users (username, password, email, full_name, address, phone, credit_card_last4, is_admin) VALUES
('john_doe', 'password123', 'john@email.com', 'John Doe', '123 Main Street, New York', '555-0101', '1234', FALSE),
('admin', 'admin_secret_pass', 'admin@secureshop.com', 'System Administrator', 'THM{idor_access_control_broken}', '555-0102', '5678', TRUE),
('alice_smith', 'alice123', 'alice@email.com', 'Alice Smith', '789 Oak Street, Boston', '555-0103', '9999', FALSE),
('bob_wilson', 'bob456', 'bob@email.com', 'Bob Wilson', '456 Pine Avenue, Chicago', '555-0104', '7777', FALSE),
('test_user', 'test', 'test@test.com', 'Test User', '999 Test Lane', '555-0199', '0000', FALSE);

-- Insert sample products
INSERT INTO products (name, description, price, category, stock_quantity, image_url) VALUES
('Laptop Pro 15"', 'High-performance laptop with 16GB RAM and 512GB SSD', 1299.99, 'Electronics', 25, '/images/laptop.jpg'),
('Wireless Headphones', 'Premium noise-canceling wireless headphones', 249.99, 'Electronics', 50, '/images/headphones.jpg'),
('Coffee Maker Deluxe', 'Programmable coffee maker with built-in grinder', 89.99, 'Home & Kitchen', 30, '/images/coffee.jpg'),
('Running Shoes', 'Comfortable running shoes for all terrains', 129.99, 'Sports', 40, '/images/shoes.jpg'),
('Smartphone X', 'Latest smartphone with advanced camera system', 899.99, 'Electronics', 20, '/images/phone.jpg'),
('Backpack Travel Pro', 'Durable travel backpack with laptop compartment', 79.99, 'Travel', 35, '/images/backpack.jpg');

-- Insert secret data (for SQL injection)
INSERT INTO secret_data VALUES 
(1, 'Admin database backup location: /var/backups/admin/', 'THM{sql_injection_master_hacker}', 'Database contains sensitive customer information'),
(2, 'Payment gateway API keys stored in config', 'FLAG{database_secrets_exposed}', 'Never store API keys in database!');
