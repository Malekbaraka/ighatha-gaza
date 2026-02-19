
-- Schema for ighatha_gaza (MySQL / MariaDB)
-- Engine: InnoDB, Charset: utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

-- USERS
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- CONSENTS
CREATE TABLE IF NOT EXISTS `consents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_key` VARCHAR(191) NOT NULL,
  `accepted` TINYINT(1) NOT NULL DEFAULT 0,
  `accepted_at` TIMESTAMP NULL DEFAULT NULL,
  `ip` VARCHAR(64) NULL,
  `meta` JSON NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `consents_session_key_idx` (`session_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- BENEFICIARIES
CREATE TABLE IF NOT EXISTS `beneficiaries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(255) NOT NULL,
  `national_id` VARCHAR(64) NULL,
  `phone` VARCHAR(64) NULL,
  `governorate` VARCHAR(120) NULL,
  `area` VARCHAR(120) NULL,
  `household_size` INT NOT NULL DEFAULT 1,
  `female_headed` TINYINT(1) NOT NULL DEFAULT 0,
  `elderly` TINYINT(1) NOT NULL DEFAULT 0,
  `disability` TINYINT(1) NOT NULL DEFAULT 0,
  `meta` JSON NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- REGISTRATIONS
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_key` VARCHAR(191) NOT NULL,
  `status` ENUM('submitted','approved','rejected') NOT NULL DEFAULT 'submitted',
  `submitted_at` TIMESTAMP NULL DEFAULT NULL,
  `full_name` VARCHAR(255) NOT NULL,
  `national_id` VARCHAR(64) NULL,
  `phone` VARCHAR(64) NULL,
  `governorate` VARCHAR(120) NULL,
  `area` VARCHAR(120) NULL,
  `household_size` INT NOT NULL DEFAULT 1,
  `female_headed` TINYINT(1) NOT NULL DEFAULT 0,
  `elderly` TINYINT(1) NOT NULL DEFAULT 0,
  `disability` TINYINT(1) NOT NULL DEFAULT 0,
  `beneficiary_id` BIGINT UNSIGNED NULL,
  `payload` JSON NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `registrations_session_key_idx` (`session_key`),
  KEY `registrations_status_idx` (`status`),
  CONSTRAINT `fk_reg_beneficiary` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- AUDIT LOGS
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_type` VARCHAR(32) NOT NULL,
  `actor_id` VARCHAR(64) NULL,
  `action` VARCHAR(120) NOT NULL,
  `ip` VARCHAR(64) NULL,
  `meta` JSON NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS=1;

-- Optional: create sessions/cache tables if you plan to use database drivers
-- CREATE TABLE `sessions` (...);
-- CREATE TABLE `cache` (...);

-- After import:
-- 1) In the website, visit /admin/setup_admin to create the first admin.
-- 2) Or insert an admin manually into `users` with a bcrypt password_hash.
