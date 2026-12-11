-- Database: irfaninlay
CREATE DATABASE IF NOT EXISTS `irfaninlay` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `irfaninlay`;

SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `username` VARCHAR(80) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'admin',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_email` (`email`),
  UNIQUE KEY `uq_admins_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_name` VARCHAR(120) NOT NULL,
  `brand_name` VARCHAR(150) NOT NULL,
  `logo` VARCHAR(500) NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `site_url` VARCHAR(255) NOT NULL,
  `whatsapp_number` VARCHAR(30) NOT NULL,
  `phone_display` VARCHAR(40) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `address_line1` VARCHAR(255) NOT NULL,
  `address_line2` VARCHAR(255) NULL,
  `city_state_pin` VARCHAR(160) NOT NULL,
  `country` VARCHAR(100) NOT NULL DEFAULT 'India',
  `workshop_hours` VARCHAR(160) NOT NULL,
  `google_maps_embed_url` TEXT NULL,
  `google_maps_link` VARCHAR(500) NULL,
  `instagram_url` VARCHAR(255) NULL,
  `facebook_url` VARCHAR(255) NULL,
  `pinterest_url` VARCHAR(255) NULL,
  `linkedin_url` VARCHAR(255) NULL,
  `footer_about` TEXT NULL,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` TEXT NULL,
  `default_og_image` VARCHAR(500) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `banners` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `eyebrow` VARCHAR(180) NULL,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` TEXT NULL,
  `image` VARCHAR(500) NOT NULL,
  `image_alt` VARCHAR(255) NULL,
  `primary_btn_text` VARCHAR(100) NULL,
  `primary_btn_link` VARCHAR(255) NULL,
  `secondary_btn_text` VARCHAR(100) NULL,
  `secondary_btn_link` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_banners_active_sort` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(150) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `image` VARCHAR(500) NULL,
  `is_spotlight` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(160) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `summary` TEXT NOT NULL,
  `description` TEXT NOT NULL,
  `deliverables` TEXT NULL,
  `turnaround` VARCHAR(80) NOT NULL,
  `icon_name` VARCHAR(50) NOT NULL DEFAULT 'Hammer',
  `sort_order` INT NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_services_slug` (`slug`),
  KEY `idx_services_active_sort` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `slug` VARCHAR(200) NOT NULL,
  `sku` VARCHAR(60) NOT NULL,
  `name` VARCHAR(220) NOT NULL,
  `short_description` TEXT NOT NULL,
  `full_description` TEXT NOT NULL,
  `price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `price_display` VARCHAR(100) NOT NULL,
  `price_note` VARCHAR(255) NULL,
  `material` VARCHAR(180) NOT NULL,
  `finish` VARCHAR(180) NOT NULL,
  `origin` VARCHAR(180) NOT NULL,
  `dimensions` VARCHAR(180) NOT NULL,
  `weight` VARCHAR(100) NOT NULL,
  `lead_time` VARCHAR(100) NOT NULL,
  `is_customizable` TINYINT(1) NOT NULL DEFAULT 1,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `primary_image` VARCHAR(500) NULL,
  `specifications` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`),
  UNIQUE KEY `uq_products_sku` (`sku`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_featured` (`is_featured`, `is_active`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `url` VARCHAR(500) NOT NULL,
  `alt` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(255) NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_product_images_product` (`product_id`),
  CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(220) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `media_type` ENUM('image','video') NOT NULL DEFAULT 'image',
  `image` VARCHAR(500) NOT NULL,
  `video_url` VARCHAR(500) NULL,
  `duration` VARCHAR(30) NULL,
  `aspect_class` VARCHAR(40) NOT NULL DEFAULT 'aspect-[4/3]',
  `description` TEXT NULL,
  `linked_product_slug` VARCHAR(200) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_category_active` (`category`, `is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_code` VARCHAR(30) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `mobile` VARCHAR(40) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `product_slug` VARCHAR(200) NULL,
  `status` ENUM('new','in_progress','resolved','archived') NOT NULL DEFAULT 'new',
  `admin_notes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_enquiries_ref` (`reference_code`),
  KEY `idx_enquiries_status` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
