-- MySQL Products Table Schema
-- Run this in PHPMyAdmin to create the products table

CREATE DATABASE IF NOT EXISTS product_inventory;
USE product_inventory;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    category VARCHAR(100) NOT NULL,
    sku VARCHAR(100) NOT NULL UNIQUE,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert some sample data (optional)
INSERT INTO products (name, description, price, quantity, category, sku, is_active) VALUES
('Sample Product 1', 'This is a sample product description', 29.99, 50, 'Electronics', 'SKU001', TRUE),
('Sample Product 2', 'Another sample product', 15.50, 25, 'Clothing', 'SKU002', TRUE);
