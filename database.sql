-- Medicine Donation System Database Schema
-- This file extends the existing medshare_db database
-- Run this after the main database_schema.sql

USE medshare_db;

-- Add full_name column to existing users table (ignore error if column exists)
-- Note: If column already exists, you'll get an error which can be safely ignored
ALTER TABLE users 
ADD COLUMN full_name VARCHAR(255) DEFAULT NULL AFTER username;

-- Add phone column to existing users table (ignore error if column exists)
ALTER TABLE users 
ADD COLUMN phone VARCHAR(20) DEFAULT NULL AFTER email;

-- Update full_name from username if full_name is NULL
UPDATE users SET full_name = username WHERE (full_name IS NULL OR full_name = '') AND username IS NOT NULL;

-- Create medicine_donations table (separate from medicines table for donation management)
CREATE TABLE IF NOT EXISTS medicine_donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    medicine_name VARCHAR(255) NOT NULL,
    type ENUM('Pills', 'Syrup', 'Injection', 'Drops', 'Ointment') NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    expiry_date DATE NOT NULL,
    `condition` ENUM('New Sealed', 'Opened but good', 'Near Expiry') NOT NULL,
    image_path VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_expiry_date (expiry_date),
    INDEX idx_condition (`condition`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

