-- Database FreshMart (format MySQL / MariaDB, import lewat phpMyAdmin)
-- Import lewat phpMyAdmin (tab Import). Website membaca database ini (config/app.php > db).

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
CREATE DATABASE IF NOT EXISTS `freshmart` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `freshmart`;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'konsumen',
  `active` INT NOT NULL DEFAULT 1,
  `phone` VARCHAR(255) NULL,
  `photo` VARCHAR(255) NULL,
  `vehicle` VARCHAR(255) NULL,
  `plate` VARCHAR(255) NULL,
  `org_name` VARCHAR(255) NULL,
  `org_address` TEXT NULL,
  `org_desc` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `u_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`,`name`,`email`,`password`,`role`,`active`,`phone`,`photo`,`vehicle`,`plate`,`org_name`,`org_address`,`org_desc`,`created_at`,`updated_at`) VALUES
(1,'Admin FreshMart','admin@freshmart.com','$6$huG8GP38g4o5MNJA$hJsDq25MdzmrSYoLIQurLKZSN8x1u9bt1LSf2WS0I0Q6H8OKNw4t9ayKfHySaxCVgQMcwBirlTH6eFil8dbsU.','admin',1,'0812-1111-0000',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(4,'Arief (Driver)','driver@freshmart.com','$6$7wZyVGOeUvfJIssD$QQGCNLTty4yDummBLaU3T1nT4.OlRbiEijSdHsYwLYB0MQqu6Hm40FaLkkZMaVMN3nSFuqbs03UfstU/kNzYi1','driver',1,'0812-1111-0004',NULL,'Motor Box','B 1234 FM',NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(5,'Budi (Driver)','driver2@freshmart.com','$6$j4PTTKtb2TxxDBfz$6pVMxYG6DWDyc7QIM20KoOkWocwhLYkXh/cJpVVvlymRJAE4wAezQMZKZ1g0Sh0PZV0A/soVTAKo2XqzTCNBq0','driver',1,'0812-1111-0005',NULL,'Pickup','B 5678 FM',NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(6,'Mitra Sumber Jaya','mitra.pertanian@freshmart.com','$6$5LJF3hBGZW3M4Fz6$VTVin4wS/9Cgille.KS2LMNqkkJ3GmEGCQUcjZjKHdhf1oO1DxIajISD5CVIupzn2YORuVYy976T68Zh4qL410','mitra_pertanian',1,'0812-2222-0001',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(7,'Budi Santoso','pelanggan1@example.com','$6$Hq2AK7EGHZbKoXi0$AQqqNUHFSly57zIYhZZvcNUrFsAt7AQqY0Lu8MNmddJfqN6ijP.NA1D63wq1/qZrJzqCodrBONqmVWVFtN2xE1','konsumen',1,'08123456000',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(8,'Siti Aminah','pelanggan2@example.com','$6$d9TH4QgTNBEjE4o2$NtROmxKVHYISafiGg2Lg51xYPzTfyakEnara1k5ROLcOs8/.QZt/fliK7xZHjGzE4T6OAGYzWOySCfpZnVYmG.','konsumen',1,'08123456010',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(9,'Andi Wijaya','pelanggan3@example.com','$6$4hOSDRET79IqJzQt$9iBJ6QmP/W5emnePoxnZG1ZMKzTpPHvXWnwPxujn5Ixz4fNzw1TI6/1UWPDZI02vupxrBvVVUr5g9wYEcm5Z8.','konsumen',1,'08123456020',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(10,'Dewi Lestari','pelanggan4@example.com','$6$JZPGSEZ4zBms1rac$0zDCy5FdvJroTrdCZ5fsrVDzNifAUjhm2r8/Bi3e3XILB3XdeXn/gOj8mTTZnRQr2774PCS.OUIsuptx/SzQf1','konsumen',1,'08123456030',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(11,'Rudi Hartono','pelanggan5@example.com','$6$jP4M9DZH7Fx6mqSF$Ee4gZd1hiQDj7dYAVgS3X3citEWcojtstx1TJLpPZFvk2nl3QXRmno5u72B6uyLUJoMH9cVI8ABcZPcfppkfz.','konsumen',1,'08123456040',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(12,'Maya Sari','pelanggan6@example.com','$6$DGX0FZBJQ6c1suD6$QHi.mdn394pkpgI3WH4fxHB7LfHDOn2kEMzeJtDCIysw/TTGL4Eg58gcIHyhyZ4oKJ7yOjHloqPPwxX4L.u6G/','konsumen',1,'08123456050',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(13,'Eko Prasetyo','pelanggan7@example.com','$6$ZgCSTY9GqC79l9B1$8ZRznBeYH6qfr.a6EZu.7o0n5pbSPBSvVrg.vCU6Kb3KyaHkUy3GSPDx.RoxiX1NiRYphb8gahllv/YrUt0hc1','konsumen',1,'08123456060',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(14,'Rina Wulandari','pelanggan8@example.com','$6$UE8ePr5FxgmV2AjC$VHNWebyzN41twtLILT6YWqHkpcBHSZ7WmutU8z/yIuSA/yyJu.SbgivKylLxA37OabwE1y89x.83C.DlY8/Ka/','konsumen',1,'08123456070',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-18 03:25:57','2026-11-18 03:25:57');

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `emoji` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `u_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`,`name`,`slug`,`emoji`,`created_at`,`updated_at`) VALUES
(1,'Sayuran','sayuran','🥬','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(2,'Buah-buahan','buah-buahan','🍎','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(3,'Bahan Pangan (Mentah)','bahan-pangan','🌾','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(4,'Rempah & Bumbu (Segar)','rempah-bumbu','🌿','2026-11-18 03:25:57','2026-11-18 03:25:57');

DROP TABLE IF EXISTS `partners`;
CREATE TABLE `partners` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL,
  `name` VARCHAR(255) NOT NULL,
  `location` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'aktif',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `partners` (`id`,`user_id`,`name`,`location`,`phone`,`description`,`status`,`created_at`,`updated_at`) VALUES
(1,6,'Sumber Jaya','Jl. Sutomo No. 68, Karawang','0812-2222-0001','Mitra tani penyedia sayuran, buah, bahan pangan, dan rempah segar.','aktif','2026-11-18 03:25:57','2026-11-18 03:25:57');

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `price` INT NOT NULL,
  `unit` VARCHAR(255) NOT NULL DEFAULT 'kg',
  `stock` INT NOT NULL DEFAULT 100,
  `section` VARCHAR(255) NULL,
  `emoji` VARCHAR(255) NULL,
  `image` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `is_active` INT NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `u_products_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`,`category_id`,`name`,`slug`,`price`,`unit`,`stock`,`section`,`emoji`,`image`,`description`,`is_active`,`created_at`,`updated_at`) VALUES
(1,1,'Bayam','bayam',5000,'ikat',3,'segar','🥬',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(2,1,'Kangkung','kangkung',5000,'ikat',3,'segar','🥬',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(3,1,'Sawi','sawi',9000,'kg',3,'segar','🥬',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(4,1,'Wortel','wortel',12000,'kg',6,'deals','🥕',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(5,1,'Kentang','kentang',16000,'kg',168,'featured','🥔',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(6,1,'Tomat','tomat',14000,'kg',159,'deals','🍅',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(7,1,'Cabai','cabai',45000,'kg',41,'featured','🌶️',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(8,1,'Terong','terong',10000,'kg',176,NULL,'🍆',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(9,1,'Timun','timun',9000,'kg',70,NULL,'🥒',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(10,1,'Kol','kol',8000,'kg',83,'featured','🥬',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(11,1,'Buncis','buncis',14000,'kg',50,NULL,'🌱',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(12,1,'Labu Siam','labu-siam',7000,'kg',178,NULL,'🥒',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(13,1,'Pare','pare',12000,'kg',31,NULL,'🥒',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(14,1,'Kacang Panjang','kacang-panjang',13000,'kg',159,NULL,'🌱',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(15,1,'Seledri','seledri',4000,'ikat',88,'segar','🌿',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(16,1,'Daun Bawang','daun-bawang',5000,'ikat',191,NULL,'🌿',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(17,1,'Jagung Manis','jagung-manis',8500,'kg',182,NULL,'🌽',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(18,2,'Mangga','mangga',30000,'kg',111,'featured','🥭',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(19,2,'Pisang','pisang',22000,'sisir',59,'deals','🍌',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(20,2,'Pepaya','pepaya',12000,'kg',21,NULL,'🍈',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(21,2,'Jeruk','jeruk',28000,'kg',100,'deals','🍊',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(22,2,'Semangka','semangka',9000,'kg',190,'featured','🍉',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(23,2,'Melon','melon',15000,'kg',169,NULL,'🍈',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(24,2,'Nanas','nanas',10000,'buah',167,NULL,'🍍',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(25,2,'Alpukat','alpukat',35000,'kg',145,'featured','🥑',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(26,2,'Jambu','jambu',18000,'kg',196,NULL,'🍐',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(27,2,'Belimbing','belimbing',20000,'kg',54,NULL,'⭐',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(28,3,'Beras Putih','beras-putih',14000,'kg',159,'limited','🍚',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(29,3,'Beras Merah','beras-merah',18000,'kg',77,'limited','🍚',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(30,3,'Jagung Pipil','jagung-pipil',8000,'kg',141,'monthly','🌽',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(31,3,'Kedelai','kedelai',15000,'kg',170,'limited','🫘',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(32,3,'Kacang Tanah','kacang-tanah',28000,'kg',53,'limited','🥜',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(33,3,'Kacang Hijau','kacang-hijau',24000,'kg',173,'monthly','🫘',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(34,3,'Kacang Merah','kacang-merah',30000,'kg',197,NULL,'🫘',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(35,3,'Singkong','singkong',5000,'kg',149,NULL,'🍠',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(36,3,'Ubi Jalar','ubi-jalar',9000,'kg',94,NULL,'🍠',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(37,3,'Talas','talas',12000,'kg',41,NULL,'🥔',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(38,4,'Jahe','jahe',38000,'kg',126,'featured','🌿',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(39,4,'Kunyit','kunyit',20000,'kg',191,'monthly','🌿',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(40,4,'Lengkuas','lengkuas',22000,'kg',60,NULL,'🌿',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(41,4,'Serai','serai',8000,'ikat',54,NULL,'🌿',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(42,4,'Kencur','kencur',40000,'kg',170,NULL,'🌿',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(43,4,'Bawang Merah','bawang-merah',32000,'kg',98,'featured','🧅',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(44,4,'Bawang Putih','bawang-putih',36000,'kg',149,'monthly','🧄',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(45,4,'Cabai Rawit','cabai-rawit',55000,'kg',125,NULL,'🌶️',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(46,4,'Daun Salam','daun-salam',5000,'ikat',119,NULL,'🍃',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(47,4,'Daun Jeruk','daun-jeruk',6000,'ikat',58,NULL,'🍃',NULL,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57');

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(255) NOT NULL,
  `user_id` INT NULL,
  `name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NOT NULL,
  `address` TEXT NOT NULL,
  `note` TEXT NULL,
  `shipping_method` VARCHAR(255) NOT NULL DEFAULT 'reguler',
  `payment` VARCHAR(255) NOT NULL,
  `payment_status` VARCHAR(255) NOT NULL DEFAULT 'unpaid',
  `subtotal` INT NOT NULL,
  `shipping` INT NOT NULL DEFAULT 0,
  `discount` INT NOT NULL DEFAULT 0,
  `promo_code` VARCHAR(255) NULL,
  `total` INT NOT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'menunggu',
  `courier` VARCHAR(255) NULL,
  `tracking_no` VARCHAR(255) NULL,
  `pickup_driver_id` INT NULL,
  `driver_id` INT NULL,
  `paid_at` DATETIME NULL,
  `processed_at` DATETIME NULL,
  `pickup_at` DATETIME NULL,
  `shipped_at` DATETIME NULL,
  `delivered_at` DATETIME NULL,
  `lat` DECIMAL(10,7) NULL,
  `lng` DECIMAL(10,7) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `u_orders_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `orders` (`id`,`code`,`user_id`,`name`,`phone`,`address`,`note`,`shipping_method`,`payment`,`payment_status`,`subtotal`,`shipping`,`discount`,`promo_code`,`total`,`status`,`courier`,`tracking_no`,`pickup_driver_id`,`driver_id`,`paid_at`,`processed_at`,`pickup_at`,`shipped_at`,`delivered_at`,`created_at`,`updated_at`) VALUES
(1,'FM20260708-D001',8,'Siti Aminah','08123456010','Jl. Cempaka No. 3, Tambun',NULL,'reguler','transfer','paid',84000,8000,0,NULL,92000,'selesai','Kurir FreshMart',NULL,4,4,'2026-07-08 20:12:00','2026-07-08 21:12:00','2026-07-08 23:12:00','2026-07-09 01:12:00','2026-07-09 19:12:00','2026-07-08 19:12:00','2026-07-08 19:12:00'),
(2,'FM20260720-D002',12,'Maya Sari','08123456050','Jl. Cempaka No. 3, Tambun',NULL,'reguler','cod','paid',112000,8000,0,NULL,120000,'selesai','Kurir FreshMart',NULL,4,4,'2026-07-20 13:43:00','2026-07-20 14:43:00','2026-07-20 16:43:00','2026-07-20 18:43:00','2026-07-21 12:43:00','2026-07-20 12:43:00','2026-07-20 12:43:00'),
(3,'FM20260708-D003',14,'Rina Wulandari','08123456070','Jl. Melati No. 12, Bekasi Utara',NULL,'reguler','card','paid',153000,8000,0,NULL,161000,'selesai','Kurir FreshMart',NULL,4,4,'2026-07-08 11:27:00','2026-07-08 12:27:00','2026-07-08 14:27:00','2026-07-08 16:27:00','2026-07-09 10:27:00','2026-07-08 10:27:00','2026-07-08 10:27:00'),
(4,'FM20260606-D004',10,'Dewi Lestari','08123456030','Jl. Kenanga No. 8, Bekasi',NULL,'reguler','cod','paid',77000,8000,0,NULL,85000,'selesai','Kurir FreshMart',NULL,4,4,'2026-06-06 16:59:00','2026-06-06 17:59:00','2026-06-06 19:59:00','2026-06-06 21:59:00','2026-06-07 15:59:00','2026-06-06 15:59:00','2026-06-06 15:59:00'),
(5,'FM20260602-D005',13,'Eko Prasetyo','08123456060','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','card','paid',193000,8000,0,NULL,201000,'selesai','Kurir FreshMart',NULL,5,5,'2026-06-02 21:11:00','2026-06-02 22:11:00','2026-06-03 00:11:00','2026-06-03 02:11:00','2026-06-03 20:11:00','2026-06-02 20:11:00','2026-06-02 20:11:00'),
(6,'FM20260714-D006',14,'Rina Wulandari','08123456070','Jl. Cempaka No. 3, Tambun',NULL,'express','card','paid',112000,15000,0,NULL,127000,'selesai','Kurir FreshMart',NULL,4,4,'2026-07-14 20:52:00','2026-07-14 21:52:00','2026-07-14 23:52:00','2026-07-15 01:52:00','2026-07-15 19:52:00','2026-07-14 19:52:00','2026-07-14 19:52:00'),
(7,'FM20260707-D007',10,'Dewi Lestari','08123456030','Jl. Cempaka No. 3, Tambun',NULL,'express','ewallet','paid',56000,15000,0,NULL,71000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-07 20:17:00','2026-07-07 21:17:00','2026-07-07 23:17:00','2026-07-08 01:17:00','2026-07-08 19:17:00','2026-07-07 19:17:00','2026-07-07 19:17:00'),
(8,'FM20261003-D008',10,'Dewi Lestari','08123456030','Jl. Cempaka No. 3, Tambun',NULL,'reguler','card','paid',66000,8000,0,NULL,74000,'selesai','Kurir FreshMart',NULL,5,5,'2026-10-03 08:22:00','2026-10-03 09:22:00','2026-10-03 11:22:00','2026-10-03 13:22:00','2026-10-04 07:22:00','2026-10-03 07:22:00','2026-10-03 07:22:00'),
(9,'FM20260911-D009',11,'Rudi Hartono','08123456040','Jl. Anggrek No. 5, Bekasi',NULL,'reguler','transfer','paid',28000,8000,0,NULL,36000,'selesai','Kurir FreshMart',NULL,4,4,'2026-09-11 18:35:00','2026-09-11 19:35:00','2026-09-11 21:35:00','2026-09-11 23:35:00','2026-09-12 17:35:00','2026-09-11 17:35:00','2026-09-11 17:35:00'),
(10,'FM20261002-D010',11,'Rudi Hartono','08123456040','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','card','paid',182000,8000,0,NULL,190000,'selesai','Kurir FreshMart',NULL,4,4,'2026-10-02 18:40:00','2026-10-02 19:40:00','2026-10-02 21:40:00','2026-10-02 23:40:00','2026-10-03 17:40:00','2026-10-02 17:40:00','2026-10-02 17:40:00'),
(11,'FM20260914-D011',10,'Dewi Lestari','08123456030','Jl. Anggrek No. 5, Bekasi',NULL,'reguler','transfer','paid',12000,8000,0,NULL,20000,'selesai','Kurir FreshMart',NULL,5,5,'2026-09-14 14:00:00','2026-09-14 15:00:00','2026-09-14 17:00:00','2026-09-14 19:00:00','2026-09-15 13:00:00','2026-09-14 13:00:00','2026-09-14 13:00:00'),
(12,'FM20260725-D012',13,'Eko Prasetyo','08123456060','Jl. Cempaka No. 3, Tambun',NULL,'reguler','transfer','paid',132000,8000,0,NULL,140000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-25 17:40:00','2026-07-25 18:40:00','2026-07-25 20:40:00','2026-07-25 22:40:00','2026-07-26 16:40:00','2026-07-25 16:40:00','2026-07-25 16:40:00'),
(13,'FM20260915-D013',13,'Eko Prasetyo','08123456060','Jl. Anggrek No. 5, Bekasi',NULL,'express','transfer','paid',66000,15000,0,NULL,81000,'selesai','Kurir FreshMart',NULL,4,4,'2026-09-15 14:18:00','2026-09-15 15:18:00','2026-09-15 17:18:00','2026-09-15 19:18:00','2026-09-16 13:18:00','2026-09-15 13:18:00','2026-09-15 13:18:00'),
(14,'FM20260804-D014',10,'Dewi Lestari','08123456030','Jl. Cempaka No. 3, Tambun',NULL,'reguler','card','paid',40000,8000,0,NULL,48000,'selesai','Kurir FreshMart',NULL,4,4,'2026-08-04 13:37:00','2026-08-04 14:37:00','2026-08-04 16:37:00','2026-08-04 18:37:00','2026-08-05 12:37:00','2026-08-04 12:37:00','2026-08-04 12:37:00'),
(15,'FM20260820-D015',7,'Budi Santoso','08123456000','Jl. Kenanga No. 8, Bekasi',NULL,'express','card','paid',150000,15000,0,NULL,165000,'selesai','Kurir FreshMart',NULL,5,5,'2026-08-20 17:41:00','2026-08-20 18:41:00','2026-08-20 20:41:00','2026-08-20 22:41:00','2026-08-21 16:41:00','2026-08-20 16:41:00','2026-08-20 16:41:00'),
(16,'FM20260803-D016',9,'Andi Wijaya','08123456020','Jl. Melati No. 12, Bekasi Utara',NULL,'reguler','ewallet','unpaid',126000,8000,0,NULL,134000,'dibatalkan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-08-03 17:14:00','2026-08-03 17:14:00'),
(17,'FM20260909-D017',12,'Maya Sari','08123456050','Jl. Cempaka No. 3, Tambun',NULL,'reguler','card','paid',8000,8000,0,NULL,16000,'selesai','Kurir FreshMart',NULL,4,4,'2026-09-09 16:30:00','2026-09-09 17:30:00','2026-09-09 19:30:00','2026-09-09 21:30:00','2026-09-10 15:30:00','2026-09-09 15:30:00','2026-09-09 15:30:00'),
(18,'FM20260912-D018',7,'Budi Santoso','08123456000','Jl. Anggrek No. 5, Bekasi',NULL,'reguler','card','paid',38000,8000,0,NULL,46000,'selesai','Kurir FreshMart',NULL,5,5,'2026-09-12 13:40:00','2026-09-12 14:40:00','2026-09-12 16:40:00','2026-09-12 18:40:00','2026-09-13 12:40:00','2026-09-12 12:40:00','2026-09-12 12:40:00'),
(19,'FM20260920-D019',10,'Dewi Lestari','08123456030','Jl. Kenanga No. 8, Bekasi',NULL,'express','card','paid',92000,15000,0,NULL,107000,'selesai','Kurir FreshMart',NULL,4,4,'2026-09-20 16:53:00','2026-09-20 17:53:00','2026-09-20 19:53:00','2026-09-20 21:53:00','2026-09-21 15:53:00','2026-09-20 15:53:00','2026-09-20 15:53:00'),
(20,'FM20260611-D020',12,'Maya Sari','08123456050','Jl. Kenanga No. 8, Bekasi',NULL,'express','transfer','paid',157000,15000,0,NULL,172000,'selesai','Kurir FreshMart',NULL,5,5,'2026-06-11 14:09:00','2026-06-11 15:09:00','2026-06-11 17:09:00','2026-06-11 19:09:00','2026-06-12 13:09:00','2026-06-11 13:09:00','2026-06-11 13:09:00'),
(21,'FM20261024-D021',7,'Budi Santoso','08123456000','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','card','paid',75000,8000,0,NULL,83000,'selesai','Kurir FreshMart',NULL,4,4,'2026-10-24 08:34:00','2026-10-24 09:34:00','2026-10-24 11:34:00','2026-10-24 13:34:00','2026-10-25 07:34:00','2026-10-24 07:34:00','2026-10-24 07:34:00'),
(22,'FM20260825-D022',10,'Dewi Lestari','08123456030','Jl. Kenanga No. 8, Bekasi',NULL,'express','transfer','paid',66000,15000,0,NULL,81000,'selesai','Kurir FreshMart',NULL,5,5,'2026-08-25 16:16:00','2026-08-25 17:16:00','2026-08-25 19:16:00','2026-08-25 21:16:00','2026-08-26 15:16:00','2026-08-25 15:16:00','2026-08-25 15:16:00'),
(23,'FM20260811-D023',14,'Rina Wulandari','08123456070','Jl. Cempaka No. 3, Tambun',NULL,'reguler','transfer','paid',35000,8000,0,NULL,43000,'selesai','Kurir FreshMart',NULL,5,5,'2026-08-11 11:47:00','2026-08-11 12:47:00','2026-08-11 14:47:00','2026-08-11 16:47:00','2026-08-12 10:47:00','2026-08-11 10:47:00','2026-08-11 10:47:00'),
(24,'FM20261012-D024',12,'Maya Sari','08123456050','Jl. Cempaka No. 3, Tambun',NULL,'reguler','transfer','paid',30000,8000,0,NULL,38000,'selesai','Kurir FreshMart',NULL,4,4,'2026-10-12 10:01:00','2026-10-12 11:01:00','2026-10-12 13:01:00','2026-10-12 15:01:00','2026-10-13 09:01:00','2026-10-12 09:01:00','2026-10-12 09:01:00'),
(25,'FM20260615-D025',14,'Rina Wulandari','08123456070','Jl. Cempaka No. 3, Tambun',NULL,'express','card','paid',6000,15000,0,NULL,21000,'selesai','Kurir FreshMart',NULL,5,5,'2026-06-15 11:08:00','2026-06-15 12:08:00','2026-06-15 14:08:00','2026-06-15 16:08:00','2026-06-16 10:08:00','2026-06-15 10:08:00','2026-06-15 10:08:00'),
(26,'FM20260902-D026',14,'Rina Wulandari','08123456070','Jl. Cempaka No. 3, Tambun',NULL,'express','cod','paid',18000,15000,0,NULL,33000,'selesai','Kurir FreshMart',NULL,5,5,'2026-09-02 18:07:00','2026-09-02 19:07:00','2026-09-02 21:07:00','2026-09-02 23:07:00','2026-09-03 17:07:00','2026-09-02 17:07:00','2026-09-02 17:07:00'),
(27,'FM20260822-D027',14,'Rina Wulandari','08123456070','Jl. Cempaka No. 3, Tambun',NULL,'express','transfer','unpaid',81000,15000,0,NULL,96000,'dibatalkan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-08-22 08:04:00','2026-08-22 08:04:00'),
(28,'FM20260628-D028',13,'Eko Prasetyo','08123456060','Jl. Mawar No. 21, Bekasi Barat',NULL,'express','cod','unpaid',52000,15000,0,NULL,67000,'dibatalkan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-06-28 12:20:00','2026-06-28 12:20:00'),
(29,'FM20260620-D029',9,'Andi Wijaya','08123456020','Jl. Anggrek No. 5, Bekasi',NULL,'express','cod','paid',57000,15000,0,NULL,72000,'selesai','Kurir FreshMart',NULL,5,5,'2026-06-20 14:13:00','2026-06-20 15:13:00','2026-06-20 17:13:00','2026-06-20 19:13:00','2026-06-21 13:13:00','2026-06-20 13:13:00','2026-06-20 13:13:00'),
(30,'FM20261012-D030',12,'Maya Sari','08123456050','Jl. Cempaka No. 3, Tambun',NULL,'express','ewallet','paid',9000,15000,0,NULL,24000,'selesai','Kurir FreshMart',NULL,5,5,'2026-10-12 16:40:00','2026-10-12 17:40:00','2026-10-12 19:40:00','2026-10-12 21:40:00','2026-10-13 15:40:00','2026-10-12 15:40:00','2026-10-12 15:40:00'),
(31,'FM20260724-D031',12,'Maya Sari','08123456050','Jl. Melati No. 12, Bekasi Utara',NULL,'express','transfer','paid',278000,15000,0,NULL,293000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-24 18:25:00','2026-07-24 19:25:00','2026-07-24 21:25:00','2026-07-24 23:25:00','2026-07-25 17:25:00','2026-07-24 17:25:00','2026-07-24 17:25:00'),
(32,'FM20260808-D032',11,'Rudi Hartono','08123456040','Jl. Anggrek No. 5, Bekasi',NULL,'express','card','paid',36000,15000,0,NULL,51000,'selesai','Kurir FreshMart',NULL,5,5,'2026-08-08 19:11:00','2026-08-08 20:11:00','2026-08-08 22:11:00','2026-08-09 00:11:00','2026-08-09 18:11:00','2026-08-08 18:11:00','2026-08-08 18:11:00'),
(33,'FM20261115-D033',11,'Rudi Hartono','08123456040','Jl. Kenanga No. 8, Bekasi',NULL,'express','transfer','paid',59000,15000,0,NULL,74000,'diproses',NULL,NULL,NULL,NULL,'2026-11-15 08:48:00','2026-11-15 09:48:00',NULL,NULL,NULL,'2026-11-15 07:48:00','2026-11-15 07:48:00'),
(34,'FM20260704-D034',12,'Maya Sari','08123456050','Jl. Melati No. 12, Bekasi Utara',NULL,'reguler','ewallet','paid',16000,8000,0,NULL,24000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-04 20:00:00','2026-07-04 21:00:00','2026-07-04 23:00:00','2026-07-05 01:00:00','2026-07-05 19:00:00','2026-07-04 19:00:00','2026-07-04 19:00:00'),
(35,'FM20260626-D035',8,'Siti Aminah','08123456010','Jl. Cempaka No. 3, Tambun',NULL,'reguler','ewallet','paid',120000,8000,0,NULL,128000,'selesai','Kurir FreshMart',NULL,4,4,'2026-06-26 14:45:00','2026-06-26 15:45:00','2026-06-26 17:45:00','2026-06-26 19:45:00','2026-06-27 13:45:00','2026-06-26 13:45:00','2026-06-26 13:45:00'),
(36,'FM20260710-D036',12,'Maya Sari','08123456050','Jl. Anggrek No. 5, Bekasi',NULL,'express','card','paid',172000,15000,0,NULL,187000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-10 11:58:00','2026-07-10 12:58:00','2026-07-10 14:58:00','2026-07-10 16:58:00','2026-07-11 10:58:00','2026-07-10 10:58:00','2026-07-10 10:58:00'),
(37,'FM20261109-D037',14,'Rina Wulandari','08123456070','Jl. Cempaka No. 3, Tambun',NULL,'express','transfer','paid',41000,15000,0,NULL,56000,'diproses',NULL,NULL,5,NULL,'2026-11-09 18:31:00','2026-11-09 19:31:00','2026-11-09 21:31:00',NULL,NULL,'2026-11-09 17:31:00','2026-11-09 17:31:00'),
(38,'FM20261105-D038',14,'Rina Wulandari','08123456070','Jl. Kenanga No. 8, Bekasi',NULL,'express','card','paid',228000,15000,0,NULL,243000,'selesai','Kurir FreshMart',NULL,5,5,'2026-11-05 21:26:00','2026-11-05 22:26:00','2026-11-06 00:26:00','2026-11-06 02:26:00','2026-11-06 20:26:00','2026-11-05 20:26:00','2026-11-05 20:26:00'),
(39,'FM20261030-D039',13,'Eko Prasetyo','08123456060','Jl. Cempaka No. 3, Tambun',NULL,'reguler','card','paid',151000,8000,0,NULL,159000,'selesai','Kurir FreshMart',NULL,5,5,'2026-10-30 16:55:00','2026-10-30 17:55:00','2026-10-30 19:55:00','2026-10-30 21:55:00','2026-10-31 15:55:00','2026-10-30 15:55:00','2026-10-30 15:55:00'),
(40,'FM20260707-D040',14,'Rina Wulandari','08123456070','Jl. Cempaka No. 3, Tambun',NULL,'express','card','paid',27000,15000,0,NULL,42000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-07 10:32:00','2026-07-07 11:32:00','2026-07-07 13:32:00','2026-07-07 15:32:00','2026-07-08 09:32:00','2026-07-07 09:32:00','2026-07-07 09:32:00'),
(41,'FM20260614-D041',9,'Andi Wijaya','08123456020','Jl. Kenanga No. 8, Bekasi',NULL,'express','ewallet','paid',113000,15000,0,NULL,128000,'selesai','Kurir FreshMart',NULL,4,4,'2026-06-14 19:34:00','2026-06-14 20:34:00','2026-06-14 22:34:00','2026-06-15 00:34:00','2026-06-15 18:34:00','2026-06-14 18:34:00','2026-06-14 18:34:00'),
(42,'FM20260911-D042',14,'Rina Wulandari','08123456070','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','ewallet','paid',7000,8000,0,NULL,15000,'selesai','Kurir FreshMart',NULL,4,4,'2026-09-11 16:44:00','2026-09-11 17:44:00','2026-09-11 19:44:00','2026-09-11 21:44:00','2026-09-12 15:44:00','2026-09-11 15:44:00','2026-09-11 15:44:00'),
(43,'FM20260607-D043',11,'Rudi Hartono','08123456040','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','transfer','paid',72000,8000,0,NULL,80000,'selesai','Kurir FreshMart',NULL,5,5,'2026-06-07 17:31:00','2026-06-07 18:31:00','2026-06-07 20:31:00','2026-06-07 22:31:00','2026-06-08 16:31:00','2026-06-07 16:31:00','2026-06-07 16:31:00'),
(44,'FM20261010-D044',14,'Rina Wulandari','08123456070','Jl. Anggrek No. 5, Bekasi',NULL,'express','transfer','unpaid',12000,15000,0,NULL,27000,'dibatalkan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-10-10 12:09:00','2026-10-10 12:09:00'),
(45,'FM20261111-D045',13,'Eko Prasetyo','08123456060','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','transfer','paid',108000,8000,0,NULL,116000,'diproses',NULL,NULL,5,NULL,'2026-11-11 10:32:00','2026-11-11 11:32:00','2026-11-11 13:32:00',NULL,NULL,'2026-11-11 09:32:00','2026-11-11 09:32:00'),
(46,'FM20260802-D046',11,'Rudi Hartono','08123456040','Jl. Melati No. 12, Bekasi Utara',NULL,'reguler','ewallet','paid',121000,8000,0,NULL,129000,'selesai','Kurir FreshMart',NULL,4,4,'2026-08-02 15:54:00','2026-08-02 16:54:00','2026-08-02 18:54:00','2026-08-02 20:54:00','2026-08-03 14:54:00','2026-08-02 14:54:00','2026-08-02 14:54:00'),
(47,'FM20260820-D047',8,'Siti Aminah','08123456010','Jl. Melati No. 12, Bekasi Utara',NULL,'reguler','ewallet','paid',52000,8000,0,NULL,60000,'selesai','Kurir FreshMart',NULL,5,5,'2026-08-20 19:43:00','2026-08-20 20:43:00','2026-08-20 22:43:00','2026-08-21 00:43:00','2026-08-21 18:43:00','2026-08-20 18:43:00','2026-08-20 18:43:00'),
(48,'FM20260701-D048',11,'Rudi Hartono','08123456040','Jl. Kenanga No. 8, Bekasi',NULL,'express','card','paid',127000,15000,0,NULL,142000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-01 10:41:00','2026-07-01 11:41:00','2026-07-01 13:41:00','2026-07-01 15:41:00','2026-07-02 09:41:00','2026-07-01 09:41:00','2026-07-01 09:41:00'),
(49,'FM20261022-D049',12,'Maya Sari','08123456050','Jl. Mawar No. 21, Bekasi Barat',NULL,'express','ewallet','paid',95000,15000,0,NULL,110000,'selesai','Kurir FreshMart',NULL,4,4,'2026-10-22 20:09:00','2026-10-22 21:09:00','2026-10-22 23:09:00','2026-10-23 01:09:00','2026-10-23 19:09:00','2026-10-22 19:09:00','2026-10-22 19:09:00'),
(50,'FM20260722-D050',11,'Rudi Hartono','08123456040','Jl. Mawar No. 21, Bekasi Barat',NULL,'express','transfer','paid',23000,15000,0,NULL,38000,'selesai','Kurir FreshMart',NULL,4,4,'2026-07-22 13:34:00','2026-07-22 14:34:00','2026-07-22 16:34:00','2026-07-22 18:34:00','2026-07-23 12:34:00','2026-07-22 12:34:00','2026-07-22 12:34:00');
INSERT INTO `orders` (`id`,`code`,`user_id`,`name`,`phone`,`address`,`note`,`shipping_method`,`payment`,`payment_status`,`subtotal`,`shipping`,`discount`,`promo_code`,`total`,`status`,`courier`,`tracking_no`,`pickup_driver_id`,`driver_id`,`paid_at`,`processed_at`,`pickup_at`,`shipped_at`,`delivered_at`,`created_at`,`updated_at`) VALUES
(51,'FM20260606-D051',7,'Budi Santoso','08123456000','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','cod','paid',56000,8000,0,NULL,64000,'selesai','Kurir FreshMart',NULL,4,4,'2026-06-06 20:36:00','2026-06-06 21:36:00','2026-06-06 23:36:00','2026-06-07 01:36:00','2026-06-07 19:36:00','2026-06-06 19:36:00','2026-06-06 19:36:00'),
(52,'FM20261026-D052',7,'Budi Santoso','08123456000','Jl. Kenanga No. 8, Bekasi',NULL,'express','transfer','paid',136000,15000,0,NULL,151000,'selesai','Kurir FreshMart',NULL,5,5,'2026-10-26 10:34:00','2026-10-26 11:34:00','2026-10-26 13:34:00','2026-10-26 15:34:00','2026-10-27 09:34:00','2026-10-26 09:34:00','2026-10-26 09:34:00'),
(53,'FM20260828-D053',13,'Eko Prasetyo','08123456060','Jl. Mawar No. 21, Bekasi Barat',NULL,'express','ewallet','paid',72000,15000,0,NULL,87000,'selesai','Kurir FreshMart',NULL,4,4,'2026-08-28 19:57:00','2026-08-28 20:57:00','2026-08-28 22:57:00','2026-08-29 00:57:00','2026-08-29 18:57:00','2026-08-28 18:57:00','2026-08-28 18:57:00'),
(54,'FM20260916-D054',8,'Siti Aminah','08123456010','Jl. Melati No. 12, Bekasi Utara',NULL,'reguler','ewallet','paid',238000,8000,0,NULL,246000,'selesai','Kurir FreshMart',NULL,5,5,'2026-09-16 17:11:00','2026-09-16 18:11:00','2026-09-16 20:11:00','2026-09-16 22:11:00','2026-09-17 16:11:00','2026-09-16 16:11:00','2026-09-16 16:11:00'),
(55,'FM20260706-D055',10,'Dewi Lestari','08123456030','Jl. Kenanga No. 8, Bekasi',NULL,'reguler','card','paid',146000,8000,0,NULL,154000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-06 15:50:00','2026-07-06 16:50:00','2026-07-06 18:50:00','2026-07-06 20:50:00','2026-07-07 14:50:00','2026-07-06 14:50:00','2026-07-06 14:50:00'),
(56,'FM20260621-D056',13,'Eko Prasetyo','08123456060','Jl. Kenanga No. 8, Bekasi',NULL,'express','cod','paid',180000,15000,0,NULL,195000,'selesai','Kurir FreshMart',NULL,4,4,'2026-06-21 09:35:00','2026-06-21 10:35:00','2026-06-21 12:35:00','2026-06-21 14:35:00','2026-06-22 08:35:00','2026-06-21 08:35:00','2026-06-21 08:35:00'),
(57,'FM20260929-D057',11,'Rudi Hartono','08123456040','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','ewallet','unpaid',36500,8000,0,NULL,44500,'dibatalkan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-09-29 07:16:00','2026-09-29 07:16:00'),
(58,'FM20260701-D058',7,'Budi Santoso','08123456000','Jl. Melati No. 12, Bekasi Utara',NULL,'reguler','cod','paid',160000,8000,0,NULL,168000,'selesai','Kurir FreshMart',NULL,5,5,'2026-07-01 18:02:00','2026-07-01 19:02:00','2026-07-01 21:02:00','2026-07-01 23:02:00','2026-07-02 17:02:00','2026-07-01 17:02:00','2026-07-01 17:02:00'),
(59,'FM20261006-D059',7,'Budi Santoso','08123456000','Jl. Cempaka No. 3, Tambun',NULL,'express','ewallet','paid',182000,15000,0,NULL,197000,'selesai','Kurir FreshMart',NULL,4,4,'2026-10-06 18:04:00','2026-10-06 19:04:00','2026-10-06 21:04:00','2026-10-06 23:04:00','2026-10-07 17:04:00','2026-10-06 17:04:00','2026-10-06 17:04:00'),
(60,'FM20261007-D060',14,'Rina Wulandari','08123456070','Jl. Mawar No. 21, Bekasi Barat',NULL,'reguler','ewallet','paid',15000,8000,0,NULL,23000,'selesai','Kurir FreshMart',NULL,5,5,'2026-10-07 16:40:00','2026-10-07 17:40:00','2026-10-07 19:40:00','2026-10-07 21:40:00','2026-10-08 15:40:00','2026-10-07 15:40:00','2026-10-07 15:40:00');

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `product_id` INT NULL,
  `name` VARCHAR(255) NOT NULL,
  `price` INT NOT NULL,
  `qty` INT NOT NULL,
  `unit` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `order_items` (`id`,`order_id`,`product_id`,`name`,`price`,`qty`,`unit`,`created_at`,`updated_at`) VALUES
(1,1,5,'Kentang',16000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(2,1,4,'Wortel',12000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(3,2,32,'Kacang Tanah',28000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(4,3,15,'Seledri',4000,1,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(5,3,44,'Bawang Putih',36000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(6,3,46,'Daun Salam',5000,1,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(7,4,46,'Daun Salam',5000,1,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(8,4,44,'Bawang Putih',36000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(9,5,27,'Belimbing',20000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(10,5,6,'Tomat',14000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(11,5,25,'Alpukat',35000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(12,6,21,'Jeruk',28000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(13,7,6,'Tomat',14000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(14,8,40,'Lengkuas',22000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(15,9,28,'Beras Putih',14000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(16,10,5,'Kentang',16000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(17,10,19,'Pisang',22000,3,'sisir','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(18,10,21,'Jeruk',28000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(19,11,20,'Pepaya',12000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(20,12,39,'Kunyit',20000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(21,12,14,'Kacang Panjang',13000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(22,13,19,'Pisang',22000,3,'sisir','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(23,14,4,'Wortel',12000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(24,14,47,'Daun Jeruk',6000,1,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(25,14,8,'Terong',10000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(26,15,38,'Jahe',38000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(27,15,9,'Timun',9000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(28,16,2,'Kangkung',5000,4,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(29,16,43,'Bawang Merah',32000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(30,16,46,'Daun Salam',5000,2,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(31,17,41,'Serai',8000,1,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(32,18,1,'Bayam',5000,4,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(33,18,41,'Serai',8000,1,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(34,18,16,'Daun Bawang',5000,2,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(35,19,23,'Melon',15000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(36,19,30,'Jagung Pipil',8000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(37,20,45,'Cabai Rawit',55000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(38,20,27,'Belimbing',20000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(39,20,3,'Sawi',9000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(40,21,25,'Alpukat',35000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(41,21,35,'Singkong',5000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(42,22,19,'Pisang',22000,3,'sisir','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(43,23,23,'Melon',15000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(44,23,35,'Singkong',5000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(45,24,24,'Nanas',10000,3,'buah','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(46,25,47,'Daun Jeruk',6000,1,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(47,26,36,'Ubi Jalar',9000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(48,27,17,'Jagung Manis',8500,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(49,27,43,'Bawang Merah',32000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(50,28,12,'Labu Siam',7000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57');
INSERT INTO `order_items` (`id`,`order_id`,`product_id`,`name`,`price`,`qty`,`unit`,`created_at`,`updated_at`) VALUES
(51,28,13,'Pare',12000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(52,29,18,'Mangga',30000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(53,29,22,'Semangka',9000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(54,30,36,'Ubi Jalar',9000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(55,31,27,'Belimbing',20000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(56,31,22,'Semangka',9000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(57,31,7,'Cabai',45000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(58,32,22,'Semangka',9000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(59,33,2,'Kangkung',5000,4,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(60,33,14,'Kacang Panjang',13000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(61,34,30,'Jagung Pipil',8000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(62,35,18,'Mangga',30000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(63,36,21,'Jeruk',28000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(64,36,39,'Kunyit',20000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(65,37,17,'Jagung Manis',8500,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(66,37,30,'Jagung Pipil',8000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(67,38,6,'Tomat',14000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(68,38,33,'Kacang Hijau',24000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(69,38,34,'Kacang Merah',30000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(70,39,7,'Cabai',45000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(71,39,39,'Kunyit',20000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(72,39,14,'Kacang Panjang',13000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(73,40,36,'Ubi Jalar',9000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(74,41,10,'Kol',8000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(75,41,9,'Timun',9000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(76,41,43,'Bawang Merah',32000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(77,42,12,'Labu Siam',7000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(78,43,33,'Kacang Hijau',24000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(79,44,4,'Wortel',12000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(80,45,28,'Beras Putih',14000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(81,45,13,'Pare',12000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(82,45,11,'Buncis',14000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(83,46,29,'Beras Merah',18000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(84,46,36,'Ubi Jalar',9000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(85,46,39,'Kunyit',20000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(86,47,14,'Kacang Panjang',13000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(87,48,24,'Nanas',10000,4,'buah','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(88,48,26,'Jambu',18000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(89,48,1,'Bayam',5000,3,'ikat','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(90,49,25,'Alpukat',35000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(91,49,39,'Kunyit',20000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(92,50,3,'Sawi',9000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(93,50,6,'Tomat',14000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(94,51,21,'Jeruk',28000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(95,52,5,'Kentang',16000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(96,52,39,'Kunyit',20000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(97,52,34,'Kacang Merah',30000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(98,53,33,'Kacang Hijau',24000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(99,54,31,'Kedelai',15000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(100,54,38,'Jahe',38000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57');
INSERT INTO `order_items` (`id`,`order_id`,`product_id`,`name`,`price`,`qty`,`unit`,`created_at`,`updated_at`) VALUES
(101,54,25,'Alpukat',35000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(102,55,21,'Jeruk',28000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(103,55,18,'Mangga',30000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(104,55,28,'Beras Putih',14000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(105,56,7,'Cabai',45000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(106,57,6,'Tomat',14000,2,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(107,57,17,'Jagung Manis',8500,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(108,58,42,'Kencur',40000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(109,59,40,'Lengkuas',22000,1,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(110,59,42,'Kencur',40000,4,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(111,60,35,'Singkong',5000,3,'kg','2026-11-18 03:25:57','2026-11-18 03:25:57');

DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE `wishlists` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `u_wishlists_user_id_product_id` (`user_id`,`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `addresses`;
CREATE TABLE `addresses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `label` VARCHAR(255) NULL,
  `recipient` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `promos`;
CREATE TABLE `promos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(255) NOT NULL,
  `type` VARCHAR(255) NOT NULL,
  `value` INT NOT NULL,
  `max_discount` INT NULL,
  `active` INT NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `u_promos_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `promos` (`id`,`code`,`type`,`value`,`max_discount`,`active`,`created_at`,`updated_at`) VALUES
(1,'FRESH5K','flat',5000,NULL,1,'2026-11-18 03:25:57','2026-11-18 03:25:57'),
(2,'HEMAT10','percent',10,20000,1,'2026-11-18 03:25:57','2026-11-18 03:25:57');

DROP TABLE IF EXISTS `finances`;
CREATE TABLE `finances` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` VARCHAR(255) NOT NULL,
  `amount` INT NOT NULL,
  `note` TEXT NULL,
  `partner_id` INT NULL,
  `occurred_on` DATE NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `finances` (`id`,`type`,`amount`,`note`,`partner_id`,`occurred_on`,`created_at`,`updated_at`) VALUES
(1,'masuk',1146000,'Penjualan Juni 2026',NULL,'2026-06-30','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(2,'keluar',34380,'Biaya operasional Juni 2026',NULL,'2026-06-30','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(3,'keluar',742000,'Pembayaran ke Sumber Jaya',1,'2026-06-30','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(4,'masuk',1759000,'Penjualan Juli 2026',NULL,'2026-07-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(5,'keluar',52770,'Biaya operasional Juli 2026',NULL,'2026-07-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(6,'keluar',1151000,'Pembayaran ke Sumber Jaya',1,'2026-07-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(7,'masuk',664000,'Penjualan Agustus 2026',NULL,'2026-08-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(8,'keluar',19920,'Biaya operasional Agustus 2026',NULL,'2026-08-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(9,'keluar',412000,'Pembayaran ke Sumber Jaya',1,'2026-08-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(10,'masuk',600000,'Penjualan September 2026',NULL,'2026-09-30','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(11,'keluar',18000,'Biaya operasional September 2026',NULL,'2026-09-30','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(12,'keluar',365000,'Pembayaran ke Sumber Jaya',1,'2026-09-30','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(13,'masuk',1049000,'Penjualan Oktober 2026',NULL,'2026-10-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(14,'keluar',31470,'Biaya operasional Oktober 2026',NULL,'2026-10-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(15,'keluar',678000,'Pembayaran ke Sumber Jaya',1,'2026-10-31','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(16,'masuk',489000,'Penjualan November 2026',NULL,'2026-11-18','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(17,'keluar',14670,'Biaya operasional November 2026',NULL,'2026-11-18','2026-11-18 03:25:57','2026-11-18 03:25:57');

DROP TABLE IF EXISTS `announcements`;
CREATE TABLE `announcements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `body` TEXT NULL,
  `published_on` DATE NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `announcements` (`id`,`title`,`body`,`published_on`,`created_at`,`updated_at`) VALUES
(1,'Rapat evaluasi FreshMart','Informasi resmi FreshMart.','2026-11-15','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(2,'Promo khusus pengguna','Informasi resmi FreshMart.','2026-11-13','2026-11-18 03:25:57','2026-11-18 03:25:57'),
(3,'Layanan pengiriman','Informasi resmi FreshMart.','2026-11-10','2026-11-18 03:25:57','2026-11-18 03:25:57');

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL,
  `partner_id` INT NULL,
  `text` TEXT NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `activity_logs` (`id`,`user_id`,`partner_id`,`text`,`created_at`,`updated_at`) VALUES
(1,NULL,NULL,'Pesanan baru #FM20261007-D060','2026-11-18 03:23:57','2026-11-18 03:23:57'),
(2,NULL,NULL,'Mitra baru: Sumber Jaya','2026-11-18 03:20:57','2026-11-18 03:20:57'),
(3,NULL,NULL,'Pembayaran diterima #FM20261007-D060','2026-11-18 03:15:57','2026-11-18 03:15:57'),
(4,NULL,NULL,'Barang dijemput dari mitra Sumber Jaya','2026-11-18 02:45:57','2026-11-18 02:45:57'),
(5,NULL,NULL,'Pengiriman ke wilayah Bekasi Utara','2026-11-18 01:55:57','2026-11-18 01:55:57'),
(6,NULL,NULL,'Pesanan dari Mitra Sumber Jaya diambil driver','2026-11-18 00:25:57','2026-11-18 00:25:57'),
(7,NULL,NULL,'Pesanan baru #FM20261007-D060','2026-11-17 22:25:57','2026-11-17 22:25:57');

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `key` VARCHAR(64) NOT NULL,
  `value` TEXT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS = 1;

UPDATE orders SET driver_id = pickup_driver_id WHERE driver_id IS NULL AND pickup_driver_id IS NOT NULL;

-- Alur pesanan: kolom kesiapan barang (mitra) dan batas waktu bayar
ALTER TABLE orders ADD COLUMN ready_at DATETIME NULL;
ALTER TABLE orders ADD COLUMN expires_at DATETIME NULL;
UPDATE orders SET ready_at = COALESCE(pickup_at, shipped_at, delivered_at) WHERE pickup_at IS NOT NULL OR shipped_at IS NOT NULL OR delivered_at IS NOT NULL;
UPDATE orders SET expires_at = DATE_ADD(NOW(), INTERVAL 24 HOUR) WHERE status = 'menunggu' AND payment_status = 'unpaid' AND payment <> 'cod';
