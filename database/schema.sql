-- ksk.loc initial schema
-- Phase 1.1: normalized database with foreign keys

CREATE DATABASE IF NOT EXISTS ksk_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ksk_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  phone VARCHAR(15) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  role ENUM('admin', 'resident', 'master') NOT NULL DEFAULT 'resident',
  lang ENUM('ru', 'kz', 'en') NOT NULL DEFAULT 'ru',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS apartments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  block VARCHAR(10) NOT NULL,
  floor INT NOT NULL,
  apartment_number VARCHAR(10) NOT NULL,
  CONSTRAINT fk_apartments_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  UNIQUE KEY uq_apartment (block, floor, apartment_number)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title_ru VARCHAR(100) NOT NULL,
  title_kz VARCHAR(100) NOT NULL,
  title_en VARCHAR(100) NOT NULL,
  description_ru TEXT NULL,
  description_kz TEXT NULL,
  description_en TEXT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  icon_emoji VARCHAR(10) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  service_id INT NOT NULL,
  status ENUM('new', 'assigned', 'in_progress', 'completed') NOT NULL DEFAULT 'new',
  comment TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_requests_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_requests_service
    FOREIGN KEY (service_id) REFERENCES services(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  author_id INT NOT NULL,
  type ENUM('news', 'marketplace', 'alert') NOT NULL DEFAULT 'news',
  title TEXT NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_announcements_author
    FOREIGN KEY (author_id) REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;
