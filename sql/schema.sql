-- Best Brains Academy — Database Schema & Core Seed (phpMyAdmin / MySQL)
--
-- Safe for both cPanel phpMyAdmin and local XAMPP / MySQL:
-- No CREATE DATABASE or USE statement is included (shared hosting accounts
-- do not allow CREATE DATABASE, and cPanel prefixes database names).
--
-- HOW TO IMPORT IN PHPMYADMIN (cPanel or local):
--   1. Create the database first (in cPanel -> "MySQL Databases", or locally
--      in phpMyAdmin -> "New" as "bba_school").
--   2. Click that database in the left sidebar of phpMyAdmin FIRST.
--   3. Open the "Import" tab and select this file (or sql/cpanel-import.sql
--      if you also want the starter news articles and gallery photos).

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  body TEXT NOT NULL,
  image VARCHAR(255) NOT NULL DEFAULT '',
  published_at DATE NOT NULL,
  is_published TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gallery (
  id INT AUTO_INCREMENT PRIMARY KEY,
  image VARCHAR(255) NOT NULL,
  caption VARCHAR(200) NOT NULL DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200) NOT NULL DEFAULT '',
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  parent_name VARCHAR(100) NOT NULL,
  child_name VARCHAR(100) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  grade VARCHAR(60) NOT NULL,
  message TEXT,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
  name VARCHAR(50) PRIMARY KEY,
  value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO admins (username, password_hash, full_name) VALUES
('admin', '$2y$10$9p21NiTiWMu33GTt7WYXmOquRu5z4LrbMnn82g.INiRCJzHKrXB8C', 'Site Administrator');

INSERT IGNORE INTO settings (name, value) VALUES
('phone1',    '0770199708'),
('phone2',    '0770211673'),
('email',     'info@bestbrainsacademy.org'),
('address',   'Monrovia, Republic of Liberia'),
('hours',     'Mon – Fri: 7:30 AM – 3:30 PM'),
('facebook',  'https://www.facebook.com/share/1CZeX32LFM/'),
('twitter',   '#'),
('instagram', '#'),
('youtube',   '#');
