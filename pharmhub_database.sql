-- ============================================================
-- PharmaHub Database Setup
-- Run this in phpMyAdmin or MySQL CLI before launching the app
-- Compatible with MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE DATABASE IF NOT EXISTS `users_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `users_db`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(120)    NOT NULL,
    `email`      VARCHAR(191)    NOT NULL,
    `password`   VARCHAR(255)    NOT NULL,
    `contact`    VARCHAR(30)     NOT NULL DEFAULT '',
    `id_card`    VARCHAR(60)     NOT NULL DEFAULT '',
    `role`       ENUM('user','admin') NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional: seed an admin account
-- Password: admin123  (bcrypt hash – change before production!)
INSERT IGNORE INTO `users` (`name`, `email`, `password`, `contact`, `id_card`, `role`)
VALUES (
    'Admin',
    'admin@pharmahub.com',
    '$2y$10$e0NRbvBaQneBqBbzMf2Q7.GbJRVGNB4WMF7PGWsWGRSJHEBQNqBku',
    '0000000000',
    'ADMIN001',
    'admin'
);
