-- ============================================================================
-- Arogya World Organization (AWO) - Official MySQL Database Schema
-- Import this file in phpMyAdmin (http://localhost/phpmyadmin)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `arogya_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `arogya_db`;

-- 1. Organization Settings & CMS Content Store
CREATE TABLE IF NOT EXISTS `site_settings` (
    `setting_key` VARCHAR(100) NOT NULL PRIMARY KEY,
    `setting_value` LONGTEXT NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Core Initiatives (01. Prana through 07. Ran Dahadiya)
CREATE TABLE IF NOT EXISTS `initiatives` (
    `id` VARCHAR(50) NOT NULL PRIMARY KEY,
    `unit_number` VARCHAR(10) NOT NULL,
    `name_en` VARCHAR(150) NOT NULL,
    `subtitle_en` VARCHAR(255) NOT NULL,
    `category` VARCHAR(150) NOT NULL,
    `summary` TEXT NOT NULL,
    `objectives_json` LONGTEXT NOT NULL,
    `images_json` LONGTEXT NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Registered Volunteers & Community Members
CREATE TABLE IF NOT EXISTS `volunteers` (
    `id` VARCHAR(64) NOT NULL PRIMARY KEY,
    `full_name` VARCHAR(180) NOT NULL,
    `phone` VARCHAR(60) NOT NULL,
    `whatsapp` VARCHAR(60) DEFAULT NULL,
    `email` VARCHAR(180) DEFAULT NULL,
    `age_group` VARCHAR(80) DEFAULT NULL,
    `district` VARCHAR(120) NOT NULL,
    `address` TEXT DEFAULT NULL,
    `occupation` VARCHAR(180) DEFAULT NULL,
    `membership_type` VARCHAR(120) DEFAULT 'Active Field Volunteer',
    `availability` VARCHAR(120) DEFAULT 'Weekends',
    `units_json` TEXT NOT NULL,
    `motivation` TEXT DEFAULT NULL,
    `status` VARCHAR(40) NOT NULL DEFAULT 'Pending',
    `created_at` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Contact & Sponsorship Inquiries
CREATE TABLE IF NOT EXISTS `inquiries` (
    `id` VARCHAR(64) NOT NULL PRIMARY KEY,
    `name` VARCHAR(180) NOT NULL,
    `phone` VARCHAR(60) NOT NULL,
    `email` VARCHAR(180) DEFAULT NULL,
    `interest` VARCHAR(180) DEFAULT 'General Inquiry',
    `message` TEXT DEFAULT NULL,
    `status` VARCHAR(40) NOT NULL DEFAULT 'New',
    `created_at` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
