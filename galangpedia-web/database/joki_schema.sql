-- Skema fitur Jasa Joki untuk impor lewat phpMyAdmin (setara dengan migrasi
-- database/migrations/2026_12_01_000000_create_joki_tables.php).
-- Pilih database yang dipakai Laravel dulu (DB_DATABASE), lalu Import.
-- Catatan: bila joki_orders versi LAMA (punya kolom contact_email) masih ada dan kosong,
-- jalankan dulu:  DROP TABLE IF EXISTS joki_order_logs, joki_orders;

CREATE TABLE IF NOT EXISTS `joki_packages` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `rank_group` varchar(30) NOT NULL,
  `stars` smallint(5) UNSIGNED NOT NULL,
  `bonus_stars` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `price` int(10) UNSIGNED NOT NULL,
  `original_price` int(10) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `joki_packages_rank_group_index` (`rank_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `joki_orders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` varchar(24) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `joki_package_id` bigint(20) UNSIGNED NOT NULL,
  `package_name` varchar(120) NOT NULL,
  `amount` int(10) UNSIGNED NOT NULL,
  `login_via` varchar(20) NOT NULL,
  `game_identity` varchar(60) NOT NULL,
  `hero_requests` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`hero_requests`)),
  `note` text DEFAULT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `progress` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `joki_orders_order_code_unique` (`order_code`),
  KEY `joki_orders_status_index` (`status`),
  KEY `joki_orders_user_id_foreign` (`user_id`),
  KEY `joki_orders_joki_package_id_foreign` (`joki_package_id`),
  CONSTRAINT `joki_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `joki_orders_joki_package_id_foreign` FOREIGN KEY (`joki_package_id`) REFERENCES `joki_packages` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `joki_order_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `joki_order_id` bigint(20) UNSIGNED NOT NULL,
  `account_login` text NOT NULL,
  `account_password` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `joki_order_accounts_joki_order_id_unique` (`joki_order_id`),
  CONSTRAINT `joki_order_accounts_joki_order_id_foreign` FOREIGN KEY (`joki_order_id`) REFERENCES `joki_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `joki_payments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `joki_order_id` bigint(20) UNSIGNED NOT NULL,
  `midtrans_order_id` varchar(60) NOT NULL,
  `snap_token` varchar(100) DEFAULT NULL,
  `gross_amount` int(10) UNSIGNED NOT NULL,
  `payment_type` varchar(40) DEFAULT NULL,
  `transaction_id` varchar(80) DEFAULT NULL,
  `transaction_status` varchar(20) NOT NULL DEFAULT 'pending',
  `fraud_status` varchar(20) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `joki_payments_midtrans_order_id_unique` (`midtrans_order_id`),
  KEY `joki_payments_transaction_status_index` (`transaction_status`),
  KEY `joki_payments_joki_order_id_foreign` (`joki_order_id`),
  CONSTRAINT `joki_payments_joki_order_id_foreign` FOREIGN KEY (`joki_order_id`) REFERENCES `joki_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `joki_order_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `joki_order_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `joki_order_logs_joki_order_id_foreign` (`joki_order_id`),
  CONSTRAINT `joki_order_logs_joki_order_id_foreign` FOREIGN KEY (`joki_order_id`) REFERENCES `joki_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Paket awal (dilewati bila nama paket sudah ada)
INSERT INTO `joki_packages` (`name`,`rank_group`,`stars`,`bonus_stars`,`price`,`original_price`,`is_active`,`sort_order`,`created_at`,`updated_at`)
SELECT v.* FROM (
  SELECT 'Paket 10 Star Epic + Bonus 2 Star Epic' n,'Epic' r,10 s,2 b,50000 p,72000 o,1 a,1 so,NOW() c,NOW() u UNION ALL
  SELECT 'Paket 10 Star Legend + Bonus 2 Star Legend','Legend',10,2,60000,84000,1,2,NOW(),NOW() UNION ALL
  SELECT 'Paket 10 Star Mythic + Bonus 2 Star Mythic','Mythic',10,2,100000,132000,1,3,NOW(),NOW() UNION ALL
  SELECT 'Paket 20 Star Epic + Bonus 5 Star Epic','Epic',20,5,103000,150000,1,4,NOW(),NOW() UNION ALL
  SELECT 'Paket 10 Star Honor + Bonus 2 Star Honor','Honor',10,2,120000,156000,1,5,NOW(),NOW() UNION ALL
  SELECT 'Paket 20 Star Legend + Bonus 5 Star Legend','Legend',20,5,123000,175000,1,6,NOW(),NOW() UNION ALL
  SELECT 'Paket 10 Star Glory + Bonus 2 Star Glory','Glory',10,2,170000,216000,1,7,NOW(),NOW() UNION ALL
  SELECT 'Paket 20 Star Mythic + Bonus 5 Star Mythic','Mythic',20,5,205000,275000,1,8,NOW(),NOW() UNION ALL
  SELECT 'Paket 10 Star Immortal + Bonus 2 Star Immortal','Immortal',10,2,220000,276000,1,9,NOW(),NOW()
) v
WHERE NOT EXISTS (SELECT 1 FROM `joki_packages` p WHERE p.`name` = v.n);
