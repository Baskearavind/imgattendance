-- Create database and tables
CREATE DATABASE IF NOT EXISTS attendance_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance_db;


-- Users table
CREATE TABLE IF NOT EXISTS users (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
roll VARCHAR(50) NOT NULL UNIQUE,
img_path VARCHAR(255) NOT NULL,
img_hash CHAR(64) NOT NULL, -- 64-bit aHash stored as 64 chars of 0/1
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- Attendance table
CREATE TABLE IF NOT EXISTS attendance (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
marked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
attn_date DATE AS (DATE(marked_at)) STORED,
UNIQUE KEY uniq_user_date (user_id, attn_date),
CONSTRAINT fk_attn_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;