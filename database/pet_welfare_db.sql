-- ============================================================================
-- PetWelfare - Community Pet Care & Welfare Platform (MySQL Dump)
-- Student: Md Mehedi Hasan (ID: 0932310005101001)
-- Compatible with MySQL 5.7+ / 8.0+ and MariaDB 10.2+ / phpMyAdmin
-- ============================================================================
-- Usage:
--   1. In phpMyAdmin (or MySQL CLI), create/select your target database
--      (e.g., `pet_welfare_db` locally, or your hosting DB name on live servers).
--   2. Import this file directly.
--
-- Optional commands for local MySQL / XAMPP / MAMP / Laragon:
-- CREATE DATABASE IF NOT EXISTS `pet_welfare_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `pet_welfare_db`;
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Disable foreign key checks temporarily while dropping/recreating tables
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `forum_posts`;
DROP TABLE IF EXISTS `found_pets`;
DROP TABLE IF EXISTS `lost_pets`;
DROP TABLE IF EXISTS `adoptions`;
DROP TABLE IF EXISTS `vets`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `migrations`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- Table structure for `migrations`
-- ----------------------------------------------------------------------------
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_30_000001_create_lost_pets_table', 1),
(5, '2026_09_30_000002_create_found_pets_table', 1),
(6, '2026_09_30_000003_create_adoptions_table', 1),
(7, '2026_09_30_000004_create_forum_posts_table', 1),
(8, '2026_09_30_000005_create_vets_table', 1);

-- ----------------------------------------------------------------------------
-- Table structure for `users`
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','volunteer','vet','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seeded demo accounts (passwords: admin123, vet1234, jane123, mike123)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Administrator', 'admin@petwelfare.org', NULL, '$2y$12$sbXQhpfgiCrnX0fklmKBlOjdBw5Csfl68.5EdGIkydMUK0lxJ6y1W', 'admin', NULL, '2026-09-30 08:00:00', '2026-09-30 08:00:00'),
(2, 'Dr. Robert Vet', 'robert@petcare.com', NULL, '$2y$12$5zfhv6oDs4lwCQAAEfiLVOUcUg9AhZ2mcXTU8ExAvYPGfu3gOaW9e', 'vet', NULL, '2026-09-30 08:05:00', '2026-09-30 08:05:00'),
(3, 'Jane Doe', 'jane@example.com', NULL, '$2y$12$baTyoAerpXUjYPF52gDB1uM/GNdSDLJj4Z33ZvXUcbkY391cYQPsW', 'user', NULL, '2026-09-30 08:10:00', '2026-09-30 08:10:00'),
(4, 'Mike Volunteer', 'mike@helper.org', NULL, '$2y$12$uQ/bezTitS./2nEmmQPLNe/D47X6HHr1yVE8ZfoH71PxTck87Xxc2', 'volunteer', NULL, '2026-09-30 08:15:00', '2026-09-30 08:15:00');

-- ----------------------------------------------------------------------------
-- Table structure for `password_reset_tokens`
-- ----------------------------------------------------------------------------
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for `sessions`
-- ----------------------------------------------------------------------------
CREATE TABLE `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for `cache` & `cache_locks`
-- ----------------------------------------------------------------------------
CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for `jobs`, `job_batches`, & `failed_jobs`
-- ----------------------------------------------------------------------------
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for `lost_pets`
-- ----------------------------------------------------------------------------
CREATE TABLE `lost_pets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `pet_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `species` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `breed` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `age` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('lost','found') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lost',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lost_pets_user_id_foreign` (`user_id`),
  CONSTRAINT `lost_pets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lost_pets` (`id`, `user_id`, `pet_name`, `species`, `breed`, `color`, `age`, `location`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'Max', 'Dog', 'Golden Retriever', 'Golden', '2 years', 'Central Park near the fountain', 'Wearing a red collar, very friendly but might bark if scared.', '', 'lost', '2026-09-30 09:00:00', '2026-09-30 09:00:00'),
(2, 3, 'Bella', 'Cat', 'Siamese', 'Cream & Brown', '1 year', 'Oak Street Sector 5', 'Blue eyes, vocal, has a small nick on her left ear.', '', 'lost', '2026-09-30 09:15:00', '2026-09-30 09:15:00');

-- ----------------------------------------------------------------------------
-- Table structure for `found_pets`
-- ----------------------------------------------------------------------------
CREATE TABLE `found_pets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `species` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `breed` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `found_pets_user_id_foreign` (`user_id`),
  CONSTRAINT `found_pets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `found_pets` (`id`, `user_id`, `species`, `breed`, `color`, `location`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 4, 'Dog', 'German Shepherd mix', 'Black & Tan', 'Spotted near the subway entrance on 5th Avenue', 'Very energetic, didn\'t have a collar. Seemed to be chasing squirrels.', '', '2026-09-30 09:30:00', '2026-09-30 09:30:00'),
(2, 4, 'Cat', 'Calico cat', 'Orange, Black & White', 'Spotted near the public library dumpster', 'Timid cat, wouldn\'t come near. Kept meowing near the bushes.', '', '2026-09-30 09:45:00', '2026-09-30 09:45:00');

-- ----------------------------------------------------------------------------
-- Table structure for `adoptions`
-- ----------------------------------------------------------------------------
CREATE TABLE `adoptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pet_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `breed` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('available','adopted') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `adoptions` (`id`, `pet_name`, `breed`, `age`, `image`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Charlie', 'Beagle Puppy', '8 months', '', 'Charlie is a high-energy pup who loves playing fetch and cuddles. Fully house-trained.', 'available', '2026-09-30 10:00:00', '2026-09-30 10:00:00'),
(2, 'Luna', 'Persian Cat', '2 years', '', 'Luna is a calm, quiet cat who loves sitting on sunny window sills. Fully vaccinated.', 'available', '2026-09-30 10:15:00', '2026-09-30 10:15:00'),
(3, 'Rocky', 'Holland Lop Rabbit', '1 year', '', 'Rocky loves carrots and chewing cardboard boxes. Very quiet and low-maintenance companion.', 'available', '2026-09-30 10:30:00', '2026-09-30 10:30:00');

-- ----------------------------------------------------------------------------
-- Table structure for `forum_posts`
-- ----------------------------------------------------------------------------
CREATE TABLE `forum_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `forum_posts_user_id_foreign` (`user_id`),
  CONSTRAINT `forum_posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `forum_posts` (`id`, `user_id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, 3, 'Tips for a first-time dog owner?', 'Hey guys! I just adopted a 3-month-old Beagle puppy and I am a bit overwhelmed. Any advice on house training and feeding schedules would be highly appreciated!', '2026-09-30 11:00:00', '2026-09-30 11:00:00'),
(2, 2, 'Common signs of dehydration in pets during summer', 'Hello community, as the summer temperatures rise, please keep an eye out for signs of dehydration in your dogs and cats: excessive panting, dry nose/gums, lethargy, and loss of appetite. Ensure they always have access to fresh, cool water!', '2026-09-30 11:15:00', '2026-09-30 11:15:00');

-- ----------------------------------------------------------------------------
-- Table structure for `vets`
-- ----------------------------------------------------------------------------
CREATE TABLE `vets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clinic_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctor_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vets` (`id`, `clinic_name`, `doctor_name`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Pet Care Hospital', 'Robert Vet', '+1 555-0199', '123 Animal Kingdom Way, Metro City', '2026-09-30 08:30:00', '2026-09-30 08:30:00'),
(2, 'Happy Paws Veterinary Clinic', 'Sarah Jenkins', '+1 555-0245', '456 Bark Avenue, Westside District', '2026-09-30 08:45:00', '2026-09-30 08:45:00');

COMMIT;
