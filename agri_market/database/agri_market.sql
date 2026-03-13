-- --------------------------------------
-- Database: agri_market
-- --------------------------------------
CREATE DATABASE IF NOT EXISTS agri_market;
USE agri_market;

-- --------------------------------------
-- Table: users
-- --------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','farmer','buyer') NOT NULL
);

-- Sample Users with real hashed password "password"
INSERT INTO users (name, email, password, role) VALUES
('Admin One', 'admin@example.com', '$2y$10$eP8JqgV6IFHQ5M.BS3WlBe7rAVnZsf6sYl5QwFjI85u/2/RuR5b7K', 'admin'),
('Farmer John', 'farmer@example.com', '$2y$10$eP8JqgV6IFHQ5M.BS3WlBe7rAVnZsf6sYl5QwFjI85u/2/RuR5b7K', 'farmer'),
('Buyer Alice', 'buyer@example.com', '$2y$10$eP8JqgV6IFHQ5M.BS3WlBe7rAVnZsf6sYl5QwFjI85u/2/RuR5b7K', 'buyer');

-- --------------------------------------
-- Table: products
-- --------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    farmer_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample Products
INSERT INTO products (name, price, quantity, farmer_id) VALUES
('Tomatoes', 50.00, 100, 2),
('Potatoes', 30.00, 150, 2),
('Carrots', 40.00, 80, 2);

-- --------------------------------------
-- Table: cart
-- --------------------------------------
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);