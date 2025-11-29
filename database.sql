-- File: database.sql
-- Database creation and sample data

CREATE DATABASE IF NOT EXISTS grocery_billing_db;
USE grocery_billing_db;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin','cashier') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    product_name VARCHAR(150) NOT NULL,
    barcode VARCHAR(100),
    unit_price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL,
    unit VARCHAR(20) NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

-- Bills table
CREATE TABLE bills (
    bill_id INT PRIMARY KEY AUTO_INCREMENT,
    bill_number VARCHAR(50) UNIQUE NOT NULL,
    cashier_id INT NOT NULL,
    customer_name VARCHAR(100),
    customer_phone VARCHAR(20),
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    grand_total DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash','upi','card') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cashier_id) REFERENCES users(id)
);

-- Bill items table
CREATE TABLE bill_items (
    item_id INT PRIMARY KEY AUTO_INCREMENT,
    bill_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (bill_id) REFERENCES bills(bill_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

-- Insert sample data

-- Insert users (plain text passwords for demo)
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@store.com', 'admin123', 'admin'),
('Cashier One', 'cashier@store.com', 'cashier123', 'cashier'),
('John Doe', 'john@store.com', 'john123', 'cashier');

-- Insert categories
INSERT INTO categories (category_name, description) VALUES
('Fruits & Vegetables', 'Fresh fruits and vegetables'),
('Dairy & Eggs', 'Milk, cheese, eggs and dairy products'),
('Bakery', 'Bread, cakes and bakery items'),
('Beverages', 'Soft drinks, juices and other beverages'),
('Snacks', 'Chips, biscuits and snacks'),
('Household', 'Cleaning and household items');

-- Insert products
INSERT INTO products (category_id, product_name, unit_price, stock_quantity, unit, status) VALUES
(1, 'Apple', 120.00, 50, 'kg', 'active'),
(1, 'Banana', 60.00, 30, 'kg', 'active'),
(1, 'Carrot', 40.00, 25, 'kg', 'active'),
(2, 'Milk', 60.00, 100, 'packet', 'active'),
(2, 'Eggs', 90.00, 50, 'dozen', 'active'),
(2, 'Butter', 55.00, 30, 'packet', 'active'),
(3, 'Bread', 35.00, 40, 'packet', 'active'),
(3, 'Cake', 200.00, 15, 'piece', 'active'),
(4, 'Orange Juice', 90.00, 60, 'bottle', 'active'),
(4, 'Cola', 50.00, 80, 'can', 'active'),
(5, 'Potato Chips', 20.00, 100, 'packet', 'active'),
(5, 'Biscuits', 30.00, 75, 'packet', 'active'),
(6, 'Soap', 25.00, 120, 'piece', 'active'),
(6, 'Detergent', 150.00, 40, 'packet', 'active');