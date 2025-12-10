-- My Budget Tracker Database Schema for AWS Lightsail Deployment
-- This script creates the complete database structure for the budget tracker application

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS budget_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE budget_tracker;

-- Drop existing tables if they exist (for clean deployment)
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    user_id INT DEFAULT NULL,
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create transactions table
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    category VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description TEXT,
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_type (type),
    INDEX idx_category (category),
    INDEX idx_transaction_date (transaction_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default categories (available to all users)
INSERT INTO categories (name, type, is_default) VALUES
('Salary', 'income', TRUE),
('Freelance', 'income', TRUE),
('Investment', 'income', TRUE),
('Business Income', 'income', TRUE),
('Other Income', 'income', TRUE),
('Food & Dining', 'expense', TRUE),
('Transportation', 'expense', TRUE),
('Utilities', 'expense', TRUE),
('Entertainment', 'expense', TRUE),
('Healthcare', 'expense', TRUE),
('Shopping', 'expense', TRUE),
('Education', 'expense', TRUE),
('Housing', 'expense', TRUE),
('Insurance', 'expense', TRUE),
('Personal Care', 'expense', TRUE),
('Travel', 'expense', TRUE),
('Gifts & Donations', 'expense', TRUE),
('Other Expense', 'expense', TRUE);

-- Create a sample user for testing (password: 'demo123')
INSERT INTO users (username, email, password, first_name, last_name) VALUES
('demo_user', 'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Demo', 'User');

-- Insert sample transactions for demo user
INSERT INTO transactions (user_id, type, category, amount, description, transaction_date) VALUES
(1, 'income', 'Salary', 3500.00, 'Monthly salary', '2024-12-01'),
(1, 'expense', 'Food & Dining', 450.00, 'Groceries and dining out', '2024-12-02'),
(1, 'expense', 'Transportation', 200.00, 'Gas and public transport', '2024-12-03'),
(1, 'expense', 'Utilities', 150.00, 'Electricity and internet', '2024-12-04'),
(1, 'expense', 'Entertainment', 80.00, 'Movie tickets and streaming', '2024-12-05'),
(1, 'income', 'Freelance', 500.00, 'Web development project', '2024-12-06'),
(1, 'expense', 'Healthcare', 120.00, 'Doctor appointment', '2024-12-07'),
(1, 'expense', 'Shopping', 250.00, 'Clothing and household items', '2024-12-08');

-- Create database user with limited privileges (recommended for production)
-- Uncomment and modify the following lines with your actual database username and password
-- CREATE USER 'budget_user'@'localhost' IDENTIFIED BY 'your_secure_password_here';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON budget_tracker.* TO 'budget_user'@'localhost';
-- FLUSH PRIVILEGES;

-- Display table structure for verification
SHOW TABLES;
DESCRIBE users;
DESCRIBE categories;
DESCRIBE transactions;

-- Display sample data
SELECT * FROM users LIMIT 1;
SELECT * FROM categories WHERE is_default = TRUE LIMIT 5;
SELECT * FROM transactions LIMIT 5;

-- Database optimization and maintenance commands
-- These can be run periodically for maintenance

-- Optimize tables
OPTIMIZE TABLE users, categories, transactions;

-- Analyze table statistics
ANALYZE TABLE users, categories, transactions;

-- Show table sizes
SELECT 
    table_name AS 'Table',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.TABLES 
WHERE table_schema = 'budget_tracker'
ORDER BY (data_length + index_length) DESC;

-- Deployment Notes:
-- 1. Update config.php with your actual database credentials
-- 2. Ensure proper file permissions are set on the web server
-- 3. Configure your web server to point to the project directory
-- 4. Test all functionality after deployment
-- 5. Monitor error logs for any issues

-- Security Recommendations:
-- 1. Use strong database passwords
-- 2. Limit database user privileges to only necessary operations
-- 3. Enable SSL/TLS for database connections if available
-- 4. Regular security updates and backups
-- 5. Monitor for SQL injection attempts in application logs