-- E-Stamp Online Database Setup Script
-- Run this script to create the database and admin user

-- Create database
CREATE DATABASE IF NOT EXISTS estamp_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE estamp_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    email_verified BOOLEAN DEFAULT FALSE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- E-Stamps table
CREATE TABLE IF NOT EXISTS estamps (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    stamp_number VARCHAR(50) UNIQUE NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'USD',
    status ENUM('pending', 'approved', 'rejected', 'issued') DEFAULT 'pending',
    document_path VARCHAR(500),
    issued_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Transactions table
CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    estamp_id INT NOT NULL,
    transaction_id VARCHAR(100) UNIQUE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'USD',
    payment_method VARCHAR(50),
    status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    payment_gateway_response TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (estamp_id) REFERENCES estamps(id) ON DELETE CASCADE
);

-- Audit logs table
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- System settings table
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert admin user with username: admin, password: Pass123
-- Password hash for 'Pass123' using PHP's password_hash()
INSERT INTO users (username, email, password_hash, fullname, email_verified) 
VALUES ('admin', 'admin@estamp.com', '$2y$10$ZZ38Hm17A6a5HziQxYTtAO6/G/ng7zswjuuWID9gE29HDx5lHmNJ6', 'System Administrator', TRUE)
ON DUPLICATE KEY UPDATE 
    password_hash = '$2y$10$ZZ38Hm17A6a5HziQxYTtAO6/G/ng7zswjuuWID9gE29HDx5lHmNJ6',
    fullname = 'System Administrator';

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, description) VALUES
('site_name', 'E-Stamp Online', 'Website name'),
('site_description', 'Digital Stamp Issuing System', 'Website description'),
('stamp_fee', '5.00', 'Default stamp processing fee'),
('max_file_size', '5242880', 'Maximum file upload size in bytes'),
('allowed_file_types', 'jpg,jpeg,png,pdf,doc,docx', 'Allowed file types for upload')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Show success message
SELECT 'Database setup completed successfully!' as message;
SELECT 'Admin user created:' as info;                                                                                                    
SELECT username, email, fullname, status FROM users WHERE username = 'admin';
