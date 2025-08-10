-- it_asset_init.sql
CREATE DATABASE IF NOT EXISTS it_asset_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE it_asset_db;

-- users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  display_name VARCHAR(150) DEFAULT NULL,
  password_hash CHAR(64) NOT NULL, -- SHA-256 hex
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- assets table
CREATE TABLE IF NOT EXISTS assets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  serial_number VARCHAR(150) NOT NULL UNIQUE,
  model_name VARCHAR(255) NOT NULL,
  purchased_date DATE,
  assigned_user_id INT NULL,
  previous_user VARCHAR(255) DEFAULT NULL,
  site VARCHAR(255) DEFAULT NULL,
  location VARCHAR(255) DEFAULT NULL,
  purchased_for VARCHAR(255) DEFAULT NULL,
  ram VARCHAR(255) DEFAULT NULL,
  license_info VARCHAR(255) DEFAULT NULL,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (assigned_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin (username: admin, password: admin123)
-- Stored as SHA-256 hex: 240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9
INSERT INTO users (username, display_name, password_hash, role)
VALUES ('admin', 'Administrator', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'admin')
ON DUPLICATE KEY UPDATE username = username;