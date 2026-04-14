CREATE DATABASE IF NOT EXISTS bloom_bake;
USE bloom_bake;

-- =========================
-- Table: admin
-- =========================
CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- =========================
-- Table: customers
-- =========================
CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_email VARCHAR(100),
    customer_address VARCHAR(255) NOT NULL
);

-- =========================
-- Table: products
-- image stores file name only
-- =========================
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    admin_id INT,
    FOREIGN KEY (admin_id) REFERENCES admin(admin_id)
);

-- =========================
-- Table: orders
-- =========================
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    admin_id INT,  
    total_price DECIMAL(10,2) NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    order_status VARCHAR(50) DEFAULT 'Pending',
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    FOREIGN KEY (admin_id) REFERENCES admin(admin_id)  
);

-- =========================
-- Table: order_items
-- =========================
CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    item_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

-- =========================
-- Table: payments
-- =========================
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL UNIQUE,
    payment_method VARCHAR(50) NOT NULL,
    payment_status VARCHAR(50) NOT NULL,
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
);
-- =========================
-- Table: cart 
-- =========================
CREATE TABLE cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);
-- =========================
-- Table: cart_items 
-- =========================
CREATE TABLE cart_items (
    cart_item_id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (cart_id) REFERENCES cart(cart_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);
-- =========================
-- Initial Data: admin
-- =========================
INSERT INTO admin (username, password) VALUES
('admin1', '12345');

-- =========================
-- Initial Data: products
-- =========================
INSERT INTO products (product_name, category, description, price, stock, image) VALUES
('Red Rose Bouquet', 'Flowers', 'Fresh bouquet of red roses', 120.00, 10, 'rose_bouquet.jpg'),
('Tulip Basket', 'Flowers', 'Mixed tulip basket', 150.00, 8, 'tulip_basket.jpg'),
('Sunflower Box', 'Flowers', 'Bright sunflower arrangement', 110.00, 7, 'sunflower_box.jpg'),
('Chocolate Cake', 'Cakes', 'Chocolate cream cake', 95.00, 6, 'chocolate_cake.jpg'),
('Vanilla Cake', 'Cakes', 'Vanilla birthday cake', 85.00, 5, 'vanilla_cake.jpg'),
('Strawberry Cake', 'Cakes', 'Fresh strawberry cake', 105.00, 4, 'strawberry_cake.jpg');