CREATE DATABASE IF NOT EXISTS perfumize;
USE perfumize;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(255) NOT NULL,
    user_password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
    Product_id INT AUTO_INCREMENT PRIMARY KEY,
    Product_name VARCHAR(255),
    Product_image VARCHAR(255),
    Product_price DECIMAL(10,2)
);

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Product_name VARCHAR(255),
    Product_price DECIMAL(10,2),
    Product_quantity INT,
    User_name VARCHAR(255)
);

-- Optional: Insert some dummy products so your products.php page isn't empty!
INSERT INTO products (Product_name, Product_image, Product_price) VALUES 
('Ocean Breeze', '../Photos/perfume1.jpg', 25.50),
('Midnight Rose', '../Photos/perfume2.jpg', 35.00),
('Amber Wood', '../Photos/perfume3.jpg', 40.00);
