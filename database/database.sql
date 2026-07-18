-- =====================================================
-- StepStyle - Shoes Store Database
-- Import this file in phpMyAdmin or via MySQL CLI
-- =====================================================

CREATE DATABASE IF NOT EXISTS stepstyle_db;
USE stepstyle_db;

-- ---------------- USERS ----------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    status ENUM('active','blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------- ADMINS ----------------
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------- CATEGORIES ----------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------- PRODUCTS ----------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    brand VARCHAR(100),
    sizes VARCHAR(100) DEFAULT '',
    main_image VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    is_new_arrival TINYINT(1) DEFAULT 0,
    is_best_seller TINYINT(1) DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- ---------------- PRODUCT IMAGES (gallery) ----------------
CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ---------------- CART ----------------
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    size VARCHAR(20) DEFAULT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ---------------- ORDERS ----------------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('COD','Stripe','PayPal','JazzCash','Easypaisa') DEFAULT 'COD',
    order_status ENUM('Pending','Confirmed','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------------- ORDER ITEMS ----------------
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    size VARCHAR(20),
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ---------------- PAYMENTS ----------------
-- Structured so online gateways (Stripe/PayPal/JazzCash/Easypaisa) can be plugged in later
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    method ENUM('COD','Stripe','PayPal','JazzCash','Easypaisa') DEFAULT 'COD',
    transaction_id VARCHAR(150) DEFAULT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- ---------------- CONTACT MESSAGES ----------------
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- SAMPLE DATA
-- =====================================================

-- Categories
INSERT INTO categories (name, slug, description) VALUES
('Sneakers', 'sneakers', 'Casual and street style sneakers'),
('Running Shoes', 'running-shoes', 'Lightweight performance running shoes'),
('Formal Shoes', 'formal-shoes', 'Premium leather formal shoes'),
('Boots', 'boots', 'Durable boots for all seasons'),
('Sandals', 'sandals', 'Comfortable everyday sandals');

-- Products
INSERT INTO products (category_id, name, slug, description, price, discount_price, stock, brand, sizes, main_image, is_featured, is_new_arrival, is_best_seller) VALUES
(1, 'Urban Street Sneakers', 'urban-street-sneakers', 'Premium street style sneakers with breathable mesh upper and cushioned sole for all-day comfort.', 8999.00, 6999.00, 25, 'StepStyle', '40,41,42,43,44', 'sneaker1.jpg', 1, 1, 1),
(1, 'Classic White Sneakers', 'classic-white-sneakers', 'Timeless white sneakers that go with everything, crafted from durable synthetic leather.', 7499.00, NULL, 30, 'StepStyle', '39,40,41,42,43', 'sneaker2.jpg', 1, 0, 1),
(2, 'AeroFlex Running Shoes', 'aeroflex-running-shoes', 'Ultra-lightweight running shoes engineered for speed and shock absorption.', 10999.00, 8999.00, 20, 'AeroFlex', '40,41,42,43,44,45', 'running1.jpg', 1, 1, 0),
(2, 'Marathon Pro Runners', 'marathon-pro-runners', 'Built for long distance runners, featuring responsive foam cushioning.', 12499.00, NULL, 15, 'ProRun', '40,41,42,43,44', 'running2.jpg', 0, 1, 1),
(3, 'Oxford Leather Shoes', 'oxford-leather-shoes', 'Handcrafted genuine leather Oxford shoes perfect for office and formal events.', 13999.00, 11999.00, 18, 'Elegante', '40,41,42,43,44', 'formal1.jpg', 1, 0, 1),
(3, 'Derby Classic Formals', 'derby-classic-formals', 'Elegant Derby shoes with a polished finish for the modern gentleman.', 12999.00, NULL, 12, 'Elegante', '39,40,41,42,43', 'formal2.jpg', 0, 1, 0),
(4, 'Trailblazer Leather Boots', 'trailblazer-leather-boots', 'Rugged waterproof boots designed for outdoor adventures and rough terrain.', 15999.00, 13499.00, 14, 'Trailblazer', '40,41,42,43,44,45', 'boot1.jpg', 1, 1, 1),
(4, 'Chelsea Ankle Boots', 'chelsea-ankle-boots', 'Sleek Chelsea boots with elastic side panels for a smart-casual look.', 14499.00, NULL, 10, 'Trailblazer', '40,41,42,43', 'boot2.jpg', 0, 0, 1),
(5, 'Comfort Walk Sandals', 'comfort-walk-sandals', 'Everyday sandals with cushioned footbed and adjustable straps.', 3999.00, 2999.00, 40, 'ComfyStep', '38,39,40,41,42,43', 'sandal1.jpg', 1, 0, 0),
(5, 'Summer Beach Sandals', 'summer-beach-sandals', 'Lightweight water-resistant sandals perfect for summer and beach trips.', 3499.00, NULL, 35, 'ComfyStep', '38,39,40,41,42', 'sandal2.jpg', 0, 1, 0);

-- Product gallery images (each product also has extra angle shots)
INSERT INTO product_images (product_id, image_path) VALUES
(1,'sneaker1.jpg'),(1,'sneaker1b.jpg'),
(2,'sneaker2.jpg'),(2,'sneaker2b.jpg'),
(3,'running1.jpg'),(3,'running1b.jpg'),
(4,'running2.jpg'),(4,'running2b.jpg'),
(5,'formal1.jpg'),(5,'formal1b.jpg'),
(6,'formal2.jpg'),(6,'formal2b.jpg'),
(7,'boot1.jpg'),(7,'boot1b.jpg'),
(8,'boot2.jpg'),(8,'boot2b.jpg'),
(9,'sandal1.jpg'),(9,'sandal1b.jpg'),
(10,'sandal2.jpg'),(10,'sandal2b.jpg');

-- NOTE: Admin account is created via admin/setup.php (run once after import, then delete it)
-- because bcrypt hashes depend on the server's PHP version/salt — this avoids a broken default password.
