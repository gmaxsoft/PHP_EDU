-- Tylko struktura tabel: composer_mvc
-- Wygenerowano: 2026-12-06 01:25:59
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `krs` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `street` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_krs_unique` (`krs`)
) ENGINE=InnoDB AUTO_INCREMENT=203 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `customers_regon`;
CREATE TABLE `customers_regon` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `regon` varchar(14) COLLATE utf8mb4_unicode_ci NOT NULL,
  `legal_form` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pkd_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pkd_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `voivodeship` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `county` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commune` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_count` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_regon_regon_unique` (`regon`),
  KEY `customers_regon_customer_id_foreign` (`customer_id`),
  CONSTRAINT `customers_regon_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=201 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `customers_pomoc`;
CREATE TABLE `customers_pomoc` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `beneficiary_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `krs` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PLN',
  `granted_at` date NOT NULL,
  `program_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `decision_number` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `granting_authority` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;