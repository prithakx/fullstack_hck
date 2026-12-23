CREATE DATABASE IF NOT EXISTS product_management;
USE product_management;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 0
);

INSERT INTO products (name, description, price, category, quantity) VALUES
('Wireless Mouse', 'Wireless USB mouse', 1500.00, 'Electronics', 20),
('Notebook', 'A5 ruled notebook', 180.00, 'Stationery', 50),
('T-Shirt', 'Cotton casual T-shirt', 900.00, 'Clothing', 15);
