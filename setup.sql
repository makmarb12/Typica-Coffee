CREATE DATABASE IF NOT EXISTS typica_coffee_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE typica_coffee_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20) UNIQUE,
    email VARCHAR(100) UNIQUE,
    referral_code VARCHAR(20) UNIQUE,
    referred_by VARCHAR(20),
    balance DECIMAL(10,2) DEFAULT 0.00,
    vip_no VARCHAR(50) UNIQUE,
    role ENUM('user','admin') DEFAULT 'user',
    status ENUM('active','suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    estimated_yield DECIMAL(10,2) NOT NULL COMMENT 'ግምታዊ ምርት ዋጋ - ዋስትና የለውም',
    image_url VARCHAR(255),
    harvest_season VARCHAR(50),
    risk_disclaimer TEXT,
    status ENUM('active','inactive') DEFAULT 'active'
);

INSERT INTO products (name, price, estimated_yield, image_url, harvest_season, risk_disclaimer) VALUES
('Guji', 500.00, 680.00, 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=400', 'Oct-Dec 2026', 'Coffee production may vary due to weather conditions and market prices. This is an estimate only.'),
('Yirgacheffe', 1500.00, 1950.00, 'https://images.unsplash.com/photo-1512568400610-62da28bc8a13?w=400', 'Nov-Jan 2026', 'ምርቱ በተፈጥሮ ምክንያቶች ሊዘገይ ወይም ሊቀንስ ይችላል።');

CREATE TABLE preorders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    amount_reserved DECIMAL(10,2) NOT NULL,
    status ENUM('active','completed','cancelled') DEFAULT 'active',
    reserved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('deposit','withdrawal','preorder','refund','income') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','completed','failed') DEFAULT 'pending',
    reference VARCHAR(100) UNIQUE,
    description TEXT,
    receipt_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);