-- ERP System Database Backup
-- Generated on: 2026-02-23 18:01:25
-- Database: erpchichi

SET FOREIGN_KEY_CHECKS=0;

-- Table structure for `accounts`
DROP TABLE IF EXISTS `accounts`;
CREATE TABLE `accounts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `account_name` varchar(255) NOT NULL,
  `account_number` varchar(50) NOT NULL,
  `account_type` enum('bank','cash','digital','credit') NOT NULL DEFAULT 'bank',
  `bank_name` varchar(255) DEFAULT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(3) NOT NULL DEFAULT 'IDR',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `account_number` (`account_number`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `accounts`
INSERT INTO `accounts` VALUES (''2'', ''Chichi'', ''12121212'', ''digital'', ''Mandiri'', ''12000.00'', ''IDR'', ''1'', ''2026-02-18 14:13:01'', ''2026-02-18 14:17:40'');
INSERT INTO `accounts` VALUES (''3'', ''test'', ''test'', ''digital'', ''test'', ''100000.00'', ''IDR'', ''1'', ''2026-02-20 17:27:47'', ''2026-02-20 17:28:06'');
INSERT INTO `accounts` VALUES (''4'', ''Superbank K17'', ''123456789'', ''digital'', ''Superbank'', ''1300000.00'', ''IDR'', ''1'', ''2026-02-23 17:50:05'', ''2026-02-23 17:51:24'');

-- Table structure for `activity_logs`
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=118 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `activity_logs`
INSERT INTO `activity_logs` VALUES (''1'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0'', ''2026-02-18 13:18:18'');
INSERT INTO `activity_logs` VALUES (''2'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:26:24'');
INSERT INTO `activity_logs` VALUES (''3'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0'', ''2026-02-18 13:30:45'');
INSERT INTO `activity_logs` VALUES (''4'', ''1'', ''create'', ''hr'', ''Created employee: Engeline Chairine'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:44:20'');
INSERT INTO `activity_logs` VALUES (''5'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602180001'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:44:42'');
INSERT INTO `activity_logs` VALUES (''6'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602180002'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:44:50'');
INSERT INTO `activity_logs` VALUES (''7'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602180003'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:44:56'');
INSERT INTO `activity_logs` VALUES (''8'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602180004'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:45:05'');
INSERT INTO `activity_logs` VALUES (''9'', ''1'', ''create'', ''hr'', ''Created employee: erm egrs'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:47:26'');
INSERT INTO `activity_logs` VALUES (''10'', ''1'', ''delete'', ''transaction'', ''Deleted transaction: TRX202602180004'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:59:24'');
INSERT INTO `activity_logs` VALUES (''11'', ''1'', ''delete'', ''transaction'', ''Deleted transaction: TRX202602180003'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:59:27'');
INSERT INTO `activity_logs` VALUES (''12'', ''1'', ''delete'', ''transaction'', ''Deleted transaction: TRX202602180002'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:59:30'');
INSERT INTO `activity_logs` VALUES (''13'', ''1'', ''delete'', ''transaction'', ''Deleted transaction: TRX202602180001'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:59:32'');
INSERT INTO `activity_logs` VALUES (''14'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602180001'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 13:59:51'');
INSERT INTO `activity_logs` VALUES (''15'', ''1'', ''delete'', ''transaction'', ''Deleted transaction: TRX202602180001'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:00:00'');
INSERT INTO `activity_logs` VALUES (''16'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602180001'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:00:14'');
INSERT INTO `activity_logs` VALUES (''17'', ''1'', ''create'', ''storage'', ''Created product: Pancake'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:01:51'');
INSERT INTO `activity_logs` VALUES (''18'', ''1'', ''create'', ''storage'', ''Created product: Pudding'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:03:02'');
INSERT INTO `activity_logs` VALUES (''19'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602180002'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:11:27'');
INSERT INTO `activity_logs` VALUES (''20'', ''1'', ''delete'', ''money'', ''Deleted account: Main Bank Account'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:12:20'');
INSERT INTO `activity_logs` VALUES (''21'', ''1'', ''create'', ''money'', ''Created account: Chichi'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:13:01'');
INSERT INTO `activity_logs` VALUES (''22'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602180001'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:17:40'');
INSERT INTO `activity_logs` VALUES (''23'', ''1'', ''create'', ''storage'', ''Created product: Friedrich with 5 units in stock'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:30:38'');
INSERT INTO `activity_logs` VALUES (''24'', ''1'', ''adjust_stock'', ''storage'', ''Stock add: Product ID 3, Warehouse ID 1, Quantity: 5. Reason: more ingredients'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36'', ''2026-02-18 14:31:05'');
INSERT INTO `activity_logs` VALUES (''25'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:27:04'');
INSERT INTO `activity_logs` VALUES (''26'', ''1'', ''create'', ''money'', ''Created account: test'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:27:47'');
INSERT INTO `activity_logs` VALUES (''27'', ''1'', ''update'', ''money'', ''Updated account: test'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:28:06'');
INSERT INTO `activity_logs` VALUES (''28'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602200001'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:28:29'');
INSERT INTO `activity_logs` VALUES (''29'', ''1'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:33:43'');
INSERT INTO `activity_logs` VALUES (''30'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:33:58'');
INSERT INTO `activity_logs` VALUES (''31'', ''1'', ''update'', ''hr'', ''Updated employee: Engeline Chairine'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:36:58'');
INSERT INTO `activity_logs` VALUES (''32'', ''1'', ''create'', ''promotion'', ''Created promotion: 67'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:43:16'');
INSERT INTO `activity_logs` VALUES (''33'', ''1'', ''update'', ''promotion'', ''Updated promotion: 67'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:47:52'');
INSERT INTO `activity_logs` VALUES (''34'', ''1'', ''create'', ''promotion'', ''Created promotion: Calm your craving down'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:49:13'');
INSERT INTO `activity_logs` VALUES (''35'', ''1'', ''update'', ''promotion'', ''Updated promotion: Calm your craving down'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:49:58'');
INSERT INTO `activity_logs` VALUES (''36'', ''1'', ''delete'', ''storage'', ''Deleted product: Pancake'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:59:32'');
INSERT INTO `activity_logs` VALUES (''37'', ''1'', ''delete'', ''storage'', ''Deleted product: Pudding'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:59:37'');
INSERT INTO `activity_logs` VALUES (''38'', ''1'', ''update'', ''storage'', ''Updated product: Friedrich'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 17:59:48'');
INSERT INTO `activity_logs` VALUES (''39'', ''1'', ''update'', ''storage'', ''Updated product: Friedrich'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 18:03:14'');
INSERT INTO `activity_logs` VALUES (''40'', ''1'', ''update'', ''hr'', ''Updated employee: Engeline Chairine'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 18:04:57'');
INSERT INTO `activity_logs` VALUES (''41'', ''1'', ''adjust_stock'', ''storage'', ''Stock add: Product ID 3, Warehouse ID 1, Quantity: 3. Reason: bought'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 18:08:42'');
INSERT INTO `activity_logs` VALUES (''42'', ''1'', ''create'', ''storage'', ''Created warehouse: test'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 18:14:06'');
INSERT INTO `activity_logs` VALUES (''43'', ''1'', ''update'', ''storage'', ''Updated warehouse: test'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 18:14:19'');
INSERT INTO `activity_logs` VALUES (''44'', ''1'', ''delete'', ''storage'', ''Deleted warehouse: test'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 18:14:29'');
INSERT INTO `activity_logs` VALUES (''45'', ''1'', ''create'', ''user'', ''Created user: Kurumi'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 19:04:03'');
INSERT INTO `activity_logs` VALUES (''46'', ''1'', ''create'', ''user'', ''Created user: Accountant'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 19:05:18'');
INSERT INTO `activity_logs` VALUES (''47'', ''1'', ''create'', ''user'', ''Created user: Manager'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 19:05:57'');
INSERT INTO `activity_logs` VALUES (''48'', ''1'', ''create'', ''user'', ''Created user: Warehouse'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 19:06:34'');
INSERT INTO `activity_logs` VALUES (''49'', ''1'', ''update'', ''user'', ''Updated user: Kurumi'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 19:13:29'');
INSERT INTO `activity_logs` VALUES (''50'', ''1'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 19:14:22'');
INSERT INTO `activity_logs` VALUES (''51'', ''2'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-20 19:14:29'');
INSERT INTO `activity_logs` VALUES (''52'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-21 07:48:50'');
INSERT INTO `activity_logs` VALUES (''53'', ''1'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-21 08:21:52'');
INSERT INTO `activity_logs` VALUES (''54'', ''2'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-21 08:21:59'');
INSERT INTO `activity_logs` VALUES (''55'', ''2'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-21 10:42:07'');
INSERT INTO `activity_logs` VALUES (''56'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-21 10:42:12'');
INSERT INTO `activity_logs` VALUES (''57'', ''1'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-21 11:09:49'');
INSERT INTO `activity_logs` VALUES (''58'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-21 11:12:35'');
INSERT INTO `activity_logs` VALUES (''59'', ''1'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-21 11:12:50'');
INSERT INTO `activity_logs` VALUES (''60'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:15:02'');
INSERT INTO `activity_logs` VALUES (''61'', ''1'', ''adjust_stock'', ''storage'', ''Stock subtract: Product ID 3, Warehouse ID 1, Quantity: 10. Reason: done'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:22:19'');
INSERT INTO `activity_logs` VALUES (''62'', ''1'', ''create'', ''hr'', ''Created employee: qwertgyhj wertghy'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:25:22'');
INSERT INTO `activity_logs` VALUES (''63'', ''1'', ''toggle_status'', ''promotion'', ''Promotion deactivated: Calm your craving down'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:31:01'');
INSERT INTO `activity_logs` VALUES (''64'', ''1'', ''toggle_status'', ''promotion'', ''Promotion activated: Calm your craving down'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:31:04'');
INSERT INTO `activity_logs` VALUES (''65'', ''1'', ''update'', ''auth'', ''Profile updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:34:32'');
INSERT INTO `activity_logs` VALUES (''66'', ''1'', ''update'', ''auth'', ''Profile updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:34:37'');
INSERT INTO `activity_logs` VALUES (''67'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:37:58'');
INSERT INTO `activity_logs` VALUES (''68'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:38:07'');
INSERT INTO `activity_logs` VALUES (''69'', ''1'', ''backup'', ''settings'', ''System backup created: backup_2026-02-22_11-39-23.sql'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:39:23'');
INSERT INTO `activity_logs` VALUES (''70'', ''1'', ''backup'', ''settings'', ''System backup created: backup_2026-02-22_11-39-32.sql'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:39:32'');
INSERT INTO `activity_logs` VALUES (''71'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 11:40:45'');
INSERT INTO `activity_logs` VALUES (''72'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 13:42:16'');
INSERT INTO `activity_logs` VALUES (''73'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 13:42:47'');
INSERT INTO `activity_logs` VALUES (''74'', ''1'', ''backup'', ''settings'', ''System backup created: C:\\Users\\redmibook\\Videos\\ERP-Chichi\\writable\\backups/backup_2026-02-22_13-42-51.sql'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 13:42:51'');
INSERT INTO `activity_logs` VALUES (''75'', ''1'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 14:01:51'');
INSERT INTO `activity_logs` VALUES (''76'', ''5'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 14:02:01'');
INSERT INTO `activity_logs` VALUES (''77'', ''5'', ''adjust_stock'', ''storage'', ''Stock add: Product ID 3, Warehouse ID 1, Quantity: 5. Reason: yum'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 14:03:57'');
INSERT INTO `activity_logs` VALUES (''78'', ''5'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 14:04:23'');
INSERT INTO `activity_logs` VALUES (''79'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 14:04:31'');
INSERT INTO `activity_logs` VALUES (''80'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 14:16:27'');
INSERT INTO `activity_logs` VALUES (''81'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 06:25:17'');
INSERT INTO `activity_logs` VALUES (''82'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 06:34:44'');
INSERT INTO `activity_logs` VALUES (''83'', ''1'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 06:40:38'');
INSERT INTO `activity_logs` VALUES (''84'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 06:42:23'');
INSERT INTO `activity_logs` VALUES (''85'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 06:42:37'');
INSERT INTO `activity_logs` VALUES (''86'', ''1'', ''update'', ''settings'', ''System settings updated'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-22 06:55:27'');
INSERT INTO `activity_logs` VALUES (''87'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 06:33:12'');
INSERT INTO `activity_logs` VALUES (''88'', ''4'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:44:13'');
INSERT INTO `activity_logs` VALUES (''89'', ''4'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:44:19'');
INSERT INTO `activity_logs` VALUES (''90'', ''5'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:44:29'');
INSERT INTO `activity_logs` VALUES (''91'', ''5'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:44:32'');
INSERT INTO `activity_logs` VALUES (''92'', ''3'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:44:40'');
INSERT INTO `activity_logs` VALUES (''93'', ''3'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:44:43'');
INSERT INTO `activity_logs` VALUES (''94'', ''2'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:45:05'');
INSERT INTO `activity_logs` VALUES (''95'', ''2'', ''logout'', ''auth'', ''User logged out'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:45:13'');
INSERT INTO `activity_logs` VALUES (''96'', ''1'', ''login'', ''auth'', ''User logged in'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:45:36'');
INSERT INTO `activity_logs` VALUES (''97'', ''1'', ''update'', ''user'', ''Updated user: TEST'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:48:36'');
INSERT INTO `activity_logs` VALUES (''98'', ''1'', ''update'', ''user'', ''Deactivated user: TEST'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:49:23'');
INSERT INTO `activity_logs` VALUES (''99'', ''1'', ''delete'', ''user'', ''Deleted user: TEST'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:49:31'');
INSERT INTO `activity_logs` VALUES (''100'', ''1'', ''create'', ''money'', ''Created account: Superbank Ryuku'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:50:05'');
INSERT INTO `activity_logs` VALUES (''101'', ''1'', ''update'', ''money'', ''Updated account: Superbank K17'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:50:34'');
INSERT INTO `activity_logs` VALUES (''102'', ''1'', ''create'', ''transaction'', ''Created transaction: TRX202602230001'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:51:24'');
INSERT INTO `activity_logs` VALUES (''103'', ''1'', ''create'', ''storage'', ''Created product: Pancake with 100 units in stock'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:54:32'');
INSERT INTO `activity_logs` VALUES (''104'', ''1'', ''update'', ''storage'', ''Updated product: Pancake'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:54:48'');
INSERT INTO `activity_logs` VALUES (''105'', ''1'', ''adjust_stock'', ''storage'', ''Stock subtract: Product ID 4, Warehouse ID 1, Quantity: 10. Reason: bought'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:55:16'');
INSERT INTO `activity_logs` VALUES (''106'', ''1'', ''bulk_stock'', ''storage'', ''Bulk stock add: Friedrich, Quantity: 2. Reason: Supplied'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:55:31'');
INSERT INTO `activity_logs` VALUES (''107'', ''1'', ''bulk_stock'', ''storage'', ''Bulk stock add: Pancake, Quantity: 5. Reason: Supplied'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:55:31'');
INSERT INTO `activity_logs` VALUES (''108'', ''1'', ''create'', ''storage'', ''Created warehouse: Test'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:56:09'');
INSERT INTO `activity_logs` VALUES (''109'', ''1'', ''update'', ''storage'', ''Updated warehouse: Test'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:56:19'');
INSERT INTO `activity_logs` VALUES (''110'', ''1'', ''delete'', ''storage'', ''Deleted warehouse: Test'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:56:27'');
INSERT INTO `activity_logs` VALUES (''111'', ''1'', ''create'', ''hr'', ''Created employee: erfghnj edrfgthnjm'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:57:12'');
INSERT INTO `activity_logs` VALUES (''112'', ''1'', ''update'', ''hr'', ''Updated employee: erfghnj edrfgthnjm'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:57:47'');
INSERT INTO `activity_logs` VALUES (''113'', ''1'', ''create'', ''promotion'', ''Created promotion: CNY Discount'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 17:59:43'');
INSERT INTO `activity_logs` VALUES (''114'', ''1'', ''update'', ''promotion'', ''Updated promotion: CNY Cut'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 18:00:03'');
INSERT INTO `activity_logs` VALUES (''115'', ''1'', ''toggle_status'', ''promotion'', ''Promotion deactivated: CNY Cut'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 18:00:11'');
INSERT INTO `activity_logs` VALUES (''116'', ''1'', ''toggle_status'', ''promotion'', ''Promotion activated: CNY Cut'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 18:00:28'');
INSERT INTO `activity_logs` VALUES (''117'', ''1'', ''delete'', ''promotion'', ''Deleted promotion: CNY Cut'', ''::1'', ''Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'', ''2026-02-23 18:00:37'');

-- Table structure for `employees`
DROP TABLE IF EXISTS `employees`;
CREATE TABLE `employees` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` varchar(20) NOT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `salary` decimal(15,2) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `status` enum('active','inactive','terminated') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employee_id` (`employee_id`),
  KEY `employees_user_id_foreign` (`user_id`),
  CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `employees`
INSERT INTO `employees` VALUES (''1'', ''EMP0001'', NULL, ''Engeline'', ''Chairine'', '''', ''085668499103'', ''B 8'', ''test'', ''Manager'', ''100000.00'', ''2026-02-18'', NULL, NULL, ''active'', ''2026-02-18 13:44:20'', ''2026-02-20 18:04:57'');
INSERT INTO `employees` VALUES (''2'', ''EMP0002'', NULL, ''erm'', ''egrs'', ''drfwef@d'', ''123456'', ''edfdgd'', ''fef'', ''fefd'', ''12345.00'', ''2026-02-18'', NULL, NULL, ''active'', ''2026-02-18 13:47:26'', ''2026-02-18 13:47:26'');
INSERT INTO `employees` VALUES (''3'', ''EMP0003'', NULL, ''qwertgyhj'', ''wertghy'', ''warehouse@gmail.com'', ''23456789'', ''sdfghj'', ''fef'', ''Time Manager'', ''10000.00'', ''2026-02-22'', NULL, NULL, ''active'', ''2026-02-22 11:25:22'', ''2026-02-22 11:25:22'');
INSERT INTO `employees` VALUES (''4'', ''EMP0004'', NULL, ''erfghnj'', ''edrfgthnjm'', '''', ''12345632'', ''qwerftggw'', ''Hm'', ''CEO, co-founder'', ''1111111.00'', ''2026-02-24'', ''2026-02-04'', ''female'', ''active'', ''2026-02-23 17:57:12'', ''2026-02-23 17:57:47'');

-- Table structure for `inventory`
DROP TABLE IF EXISTS `inventory`;
CREATE TABLE `inventory` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `warehouse_id` int(11) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `reserved_quantity` int(11) NOT NULL DEFAULT 0,
  `last_updated` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_id_warehouse_id` (`product_id`,`warehouse_id`),
  KEY `inventory_warehouse_id_foreign` (`warehouse_id`),
  CONSTRAINT `inventory_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inventory_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `inventory`
INSERT INTO `inventory` VALUES (''1'', ''3'', ''1'', ''10'', ''0'', ''2026-02-23 17:55:31'', ''2026-02-18 14:30:38'', ''2026-02-23 17:55:31'');
INSERT INTO `inventory` VALUES (''2'', ''4'', ''1'', ''95'', ''0'', ''2026-02-23 17:55:31'', ''2026-02-23 17:54:32'', ''2026-02-23 17:55:31'');

-- Table structure for `migrations`
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `migrations`
INSERT INTO `migrations` VALUES (''1'', ''2024_02_18_000001'', ''App\\Database\\Migrations\\CreateUsersTable'', ''default'', ''App'', ''1771420516'', ''1'');
INSERT INTO `migrations` VALUES (''2'', ''2024_02_18_000002'', ''App\\Database\\Migrations\\CreatePermissionsTable'', ''default'', ''App'', ''1771420516'', ''1'');
INSERT INTO `migrations` VALUES (''3'', ''2024_02_18_000003'', ''App\\Database\\Migrations\\CreateUserPermissionsTable'', ''default'', ''App'', ''1771420516'', ''1'');
INSERT INTO `migrations` VALUES (''4'', ''2024_02_18_000004'', ''App\\Database\\Migrations\\CreateActivityLogsTable'', ''default'', ''App'', ''1771420516'', ''1'');
INSERT INTO `migrations` VALUES (''5'', ''2024_02_18_000005'', ''App\\Database\\Migrations\\CreateAccountsTable'', ''default'', ''App'', ''1771420516'', ''1'');
INSERT INTO `migrations` VALUES (''6'', ''2024_02_18_000006'', ''App\\Database\\Migrations\\CreateTransactionsTable'', ''default'', ''App'', ''1771420516'', ''1'');
INSERT INTO `migrations` VALUES (''7'', ''2024_02_18_000007'', ''App\\Database\\Migrations\\CreateWarehousesTable'', ''default'', ''App'', ''1771420516'', ''1'');
INSERT INTO `migrations` VALUES (''8'', ''2024_02_18_000008'', ''App\\Database\\Migrations\\CreateProductsTable'', ''default'', ''App'', ''1771420516'', ''1'');
INSERT INTO `migrations` VALUES (''9'', ''2024_02_18_000009'', ''App\\Database\\Migrations\\CreateInventoryTable'', ''default'', ''App'', ''1771420517'', ''1'');
INSERT INTO `migrations` VALUES (''10'', ''2024_02_18_000010'', ''App\\Database\\Migrations\\CreateEmployeesTable'', ''default'', ''App'', ''1771420517'', ''1'');
INSERT INTO `migrations` VALUES (''11'', ''2024_02_18_000011'', ''App\\Database\\Migrations\\CreatePromotionsTable'', ''default'', ''App'', ''1771420517'', ''1'');

-- Table structure for `permissions`
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `module` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `permissions`
INSERT INTO `permissions` VALUES (''1'', ''auth_view'', ''View authentication pages'', ''auth'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''2'', ''auth_login'', ''Login to system'', ''auth'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''3'', ''auth_logout'', ''Logout from system'', ''auth'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''4'', ''user_view'', ''View user list and details'', ''user'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''5'', ''user_create'', ''Create new users'', ''user'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''6'', ''user_edit'', ''Edit user information'', ''user'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''7'', ''user_delete'', ''Delete users'', ''user'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''8'', ''user_permissions'', ''Manage user permissions'', ''user'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''9'', ''transaction_view'', ''View transaction list and details'', ''transaction'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''10'', ''transaction_create'', ''Create new transactions'', ''transaction'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''11'', ''transaction_edit'', ''Edit transactions'', ''transaction'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''12'', ''transaction_delete'', ''Delete transactions'', ''transaction'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''13'', ''transaction_report'', ''View transaction reports'', ''transaction'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''14'', ''money_view'', ''View money accounts and balances'', ''money'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''15'', ''money_create'', ''Create money accounts'', ''money'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''16'', ''money_edit'', ''Edit money accounts'', ''money'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''17'', ''money_delete'', ''Delete money accounts'', ''money'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''18'', ''money_transfer'', ''Transfer money between accounts'', ''money'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''19'', ''money_report'', ''View money reports'', ''money'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''20'', ''storage_view'', ''View storage dashboard'', ''storage'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''21'', ''storage_create'', ''Create warehouses and products'', ''storage'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''22'', ''storage_edit'', ''Edit warehouses and products'', ''storage'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''23'', ''storage_delete'', ''Delete warehouses and products'', ''storage'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''24'', ''inventory_view'', ''View inventory levels'', ''storage'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''25'', ''inventory_adjust'', ''Adjust inventory stock levels'', ''storage'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''26'', ''hr_view'', ''View HR dashboard and employee list'', ''hr'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''27'', ''hr_create'', ''Create new employees'', ''hr'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''28'', ''hr_edit'', ''Edit employee information'', ''hr'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''29'', ''hr_delete'', ''Delete employees'', ''hr'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''30'', ''hr_payroll'', ''View and manage payroll'', ''hr'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''31'', ''hr_departments'', ''View department information'', ''hr'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''32'', ''promotion_view'', ''View promotion list and details'', ''promotion'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''33'', ''promotion_create'', ''Create new promotions'', ''promotion'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''34'', ''promotion_edit'', ''Edit promotions'', ''promotion'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''35'', ''promotion_delete'', ''Delete promotions'', ''promotion'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''36'', ''promotion_report'', ''View promotion reports'', ''promotion'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''37'', ''promotion_validate'', ''Validate promotion codes'', ''promotion'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''38'', ''reports_view'', ''View all reports'', ''reports'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''39'', ''reports_export'', ''Export reports to PDF/Excel'', ''reports'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''40'', ''logs_view'', ''View activity logs'', ''reports'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''41'', ''logs_clear'', ''Clear old activity logs'', ''reports'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''42'', ''settings_view'', ''View system settings'', ''settings'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''43'', ''settings_edit'', ''Edit system settings'', ''settings'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');
INSERT INTO `permissions` VALUES (''44'', ''settings_backup'', ''Create system backups'', ''settings'', ''0000-00-00 00:00:00'', ''0000-00-00 00:00:00'');

-- Table structure for `products`
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_code` varchar(50) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `unit` varchar(20) NOT NULL DEFAULT 'pcs',
  `purchase_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `max_stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_code` (`product_code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `products`
INSERT INTO `products` VALUES (''3'', ''PRD202602180003'', ''Friedrich'', ''Food'', ''pcs'', ''10000.00'', ''17000.00'', ''0'', ''10'', ''nom'', ''1771610594_f83462cc1321ccfaab72.jpeg'', ''1'', ''2026-02-18 14:30:38'', ''2026-02-20 18:03:14'');
INSERT INTO `products` VALUES (''4'', ''PRD202602230001'', ''Pancake'', ''Food'', ''pcs'', ''10000.00'', ''25000.00'', ''0'', ''0'', ''Delicious pancake perhaps'', ''1771898072_a3b5f159d83238c4d4e5.png'', ''1'', ''2026-02-23 17:54:32'', ''2026-02-23 17:54:48'');

-- Table structure for `promotions`
DROP TABLE IF EXISTS `promotions`;
CREATE TABLE `promotions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `promotion_code` varchar(50) NOT NULL,
  `promotion_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `promotion_type` enum('discount','buy_one_get_one','bundle','cashback') NOT NULL DEFAULT 'discount',
  `discount_type` enum('percentage','fixed') DEFAULT NULL,
  `discount_value` decimal(15,2) DEFAULT NULL,
  `min_purchase` decimal(15,2) DEFAULT NULL,
  `max_discount` decimal(15,2) DEFAULT NULL,
  `applicable_products` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `usage_count` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promotion_code` (`promotion_code`),
  KEY `promotions_created_by_foreign` (`created_by`),
  CONSTRAINT `promotions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `promotions`
INSERT INTO `promotions` VALUES (''1'', ''PROMO0001'', ''67'', ''just a trick to make you buy 2'', ''buy_one_get_one'', ''fixed'', ''10000.00'', ''50000.00'', NULL, ''PRD202602180001'', ''2026-02-20'', ''2026-02-22'', ''0'', ''0'', ''1'', ''1'', ''2026-02-20 17:43:16'', ''2026-02-20 17:47:52'');
INSERT INTO `promotions` VALUES (''2'', ''PROMO0002'', ''Calm your craving down'', ''Buy all product'', ''bundle'', ''fixed'', ''10000.00'', ''100000.00'', NULL, ''PRD202602180001,PRD202602180002,PRD202602180003'', ''2026-02-23'', ''2026-02-24'', ''0'', ''0'', ''1'', ''1'', ''2026-02-20 17:49:13'', ''2026-02-22 11:31:04'');

-- Table structure for `settings`
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int(5) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(20) DEFAULT 'string' COMMENT 'string, number, boolean, json',
  `description` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT 'general' COMMENT 'general, security, backup, regional',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `settings`
INSERT INTO `settings` VALUES (''1'', ''company_name'', ''Panpan ERP'', ''string'', ''Company name displayed in the system'', ''general'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''2'', ''company_email'', ''admin@erp.com'', ''string'', ''Company contact email'', ''general'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''3'', ''company_phone'', ''+1234567890232414'', ''string'', ''Company contact phone number'', ''general'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''4'', ''company_address'', ''123 Business St, City, Country'', ''string'', ''Company physical address'', ''general'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''5'', ''currency_symbol'', ''$'', ''string'', ''Currency symbol for financial displays'', ''regional'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''6'', ''date_format'', ''d-M-Y'', ''string'', ''Default date format for the system'', ''regional'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''7'', ''timezone'', ''America/Los_Angeles'', ''string'', ''System timezone'', ''regional'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''8'', ''backup_frequency'', ''daily'', ''string'', ''Automatic backup frequency'', ''backup'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''9'', ''last_backup'', ''2026-02-22 13:42:51'', ''datetime'', ''Timestamp of last successful backup'', ''backup'', ''2026-02-22 20:38:50'', ''2026-02-22 13:42:51'');
INSERT INTO `settings` VALUES (''10'', ''max_login_attempts'', ''5'', ''number'', ''Maximum failed login attempts before lockout'', ''security'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''11'', ''session_timeout'', ''5'', ''number'', ''User session timeout in minutes'', ''security'', ''2026-02-22 20:38:50'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''12'', ''company_logo'', ''uploads/logos/1771772127_c68b6dd3e2b3d56602dc.jpg'', ''string'', ''Company logo file path'', ''general'', ''2026-02-22 21:18:55'', ''2026-02-22 06:55:27'');
INSERT INTO `settings` VALUES (''13'', ''favicon'', '''', ''string'', ''Custom favicon file path'', ''general'', ''2026-02-22 21:36:35'', ''2026-02-22 21:36:35'');

-- Table structure for `transactions`
DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `transaction_number` varchar(50) NOT NULL,
  `account_id` int(11) unsigned NOT NULL,
  `transaction_type` enum('income','expense','transfer') NOT NULL,
  `category` varchar(100) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_by` int(11) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_number` (`transaction_number`),
  KEY `transactions_account_id_foreign` (`account_id`),
  KEY `transactions_created_by_foreign` (`created_by`),
  CONSTRAINT `transactions_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `transactions`
INSERT INTO `transactions` VALUES (''8'', ''TRX202602180001'', ''2'', ''income'', ''sales'', ''12000.00'', ''nyam'', ''2026-02-18'', ''12345678'', ''1771424260_2595afaea40573d1c403.jpeg'', ''1'', ''2026-02-18 14:17:40'', ''2026-02-18 14:17:40'');
INSERT INTO `transactions` VALUES (''9'', ''TRX202602200001'', ''3'', ''transfer'', ''sales'', ''20000.00'', ''dfg'', ''2026-02-20'', ''23456789'', NULL, ''1'', ''2026-02-20 17:28:29'', ''2026-02-20 17:28:29'');
INSERT INTO `transactions` VALUES (''10'', ''TRX202602230001'', ''4'', ''income'', ''Payment'', ''100000.00'', ''Bayaran SKripsi'', ''2026-02-23'', ''12345687654321'', ''1771897884_38fac1c88f3a038b2c6d.jpg'', ''1'', ''2026-02-23 17:51:24'', ''2026-02-23 17:51:24'');

-- Table structure for `user_permissions`
DROP TABLE IF EXISTS `user_permissions`;
CREATE TABLE `user_permissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `permission_id` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_permissions_user_id_foreign` (`user_id`),
  KEY `user_permissions_permission_id_foreign` (`permission_id`),
  CONSTRAINT `user_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=124 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `user_permissions`
INSERT INTO `user_permissions` VALUES (''1'', ''1'', ''1'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''2'', ''1'', ''2'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''3'', ''1'', ''3'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''4'', ''1'', ''4'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''5'', ''1'', ''5'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''6'', ''1'', ''6'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''7'', ''1'', ''7'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''8'', ''1'', ''8'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''9'', ''1'', ''9'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''10'', ''1'', ''10'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''11'', ''1'', ''11'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''12'', ''1'', ''12'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''13'', ''1'', ''13'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''14'', ''1'', ''14'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''15'', ''1'', ''15'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''16'', ''1'', ''16'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''17'', ''1'', ''17'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''18'', ''1'', ''18'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''19'', ''1'', ''19'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''20'', ''1'', ''20'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''21'', ''1'', ''21'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''22'', ''1'', ''22'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''23'', ''1'', ''23'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''24'', ''1'', ''24'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''25'', ''1'', ''25'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''26'', ''1'', ''26'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''27'', ''1'', ''27'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''28'', ''1'', ''28'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''29'', ''1'', ''29'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''30'', ''1'', ''30'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''31'', ''1'', ''31'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''32'', ''1'', ''32'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''33'', ''1'', ''33'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''34'', ''1'', ''34'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''35'', ''1'', ''35'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''36'', ''1'', ''36'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''37'', ''1'', ''37'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''38'', ''1'', ''38'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''39'', ''1'', ''39'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''40'', ''1'', ''40'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''41'', ''1'', ''41'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''42'', ''1'', ''42'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''43'', ''1'', ''43'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''44'', ''1'', ''44'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''45'', ''4'', ''1'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''46'', ''4'', ''2'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''47'', ''4'', ''3'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''48'', ''4'', ''4'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''49'', ''4'', ''5'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''50'', ''4'', ''6'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''51'', ''4'', ''8'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''52'', ''4'', ''9'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''53'', ''4'', ''10'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''54'', ''4'', ''11'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''55'', ''4'', ''12'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''56'', ''4'', ''13'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''57'', ''4'', ''14'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''58'', ''4'', ''15'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''59'', ''4'', ''16'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''60'', ''4'', ''17'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''61'', ''4'', ''18'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''62'', ''4'', ''19'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''63'', ''4'', ''20'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''64'', ''4'', ''21'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''65'', ''4'', ''22'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''66'', ''4'', ''23'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''67'', ''4'', ''24'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''68'', ''4'', ''25'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''69'', ''4'', ''26'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''70'', ''4'', ''27'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''71'', ''4'', ''28'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''72'', ''4'', ''29'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''73'', ''4'', ''30'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''74'', ''4'', ''31'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''75'', ''4'', ''32'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''76'', ''4'', ''33'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''77'', ''4'', ''34'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''78'', ''4'', ''35'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''79'', ''4'', ''36'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''80'', ''4'', ''37'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''81'', ''4'', ''38'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''82'', ''4'', ''39'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''83'', ''4'', ''40'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''84'', ''3'', ''1'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''85'', ''3'', ''2'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''86'', ''3'', ''3'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''87'', ''3'', ''9'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''88'', ''3'', ''10'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''89'', ''3'', ''11'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''90'', ''3'', ''13'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''91'', ''3'', ''14'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''92'', ''3'', ''15'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''93'', ''3'', ''16'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''94'', ''3'', ''18'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''95'', ''3'', ''19'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''96'', ''3'', ''38'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''97'', ''3'', ''39'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''98'', ''3'', ''26'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''99'', ''3'', ''30'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''100'', ''5'', ''1'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''101'', ''5'', ''2'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''102'', ''5'', ''3'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''103'', ''5'', ''20'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''104'', ''5'', ''21'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''105'', ''5'', ''22'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''106'', ''5'', ''24'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''107'', ''5'', ''25'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''108'', ''5'', ''9'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''109'', ''5'', ''10'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''110'', ''5'', ''38'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''111'', ''2'', ''1'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''112'', ''2'', ''2'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''113'', ''2'', ''3'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''114'', ''2'', ''9'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''115'', ''2'', ''10'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''116'', ''2'', ''20'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''117'', ''2'', ''24'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''118'', ''2'', ''26'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''119'', ''2'', ''32'', ''2026-02-20 19:13:16'');
INSERT INTO `user_permissions` VALUES (''120'', ''2'', ''38'', ''2026-02-20 19:13:16'');

-- Table structure for `users`
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` enum('admin','manager','employee','accountant','warehouse') NOT NULL DEFAULT 'employee',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `users`
INSERT INTO `users` VALUES (''1'', ''admin'', ''admin@erp.com'', ''$2y$10$HPm0CkrlbsGWb0nQJLolXO2TBxEEQR1T1oR8zu9CXrwdpUdt56Pnu'', ''System Administrator'', ''admin'', ''1'', ''2026-02-23 17:45:36'', ''2026-02-18 13:15:24'', ''2026-02-23 17:45:36'');
INSERT INTO `users` VALUES (''2'', ''Kurumi'', ''Gun@gmail.com'', ''$2y$10$NtQK9Uwh4XfagenvPKJ6G.Ms5rjRAgZO1sZIHILAUejjzekh/ZSb2'', ''Kurumi'', ''employee'', ''1'', ''2026-02-23 17:45:05'', ''2026-02-20 19:04:03'', ''2026-02-23 17:45:05'');
INSERT INTO `users` VALUES (''3'', ''Accountant'', ''accountant@gmail.com'', ''$2y$10$ZduOHzJnjWosw8oBHCZelOouvViMTCPfaUJDsep.rEx1hWQu9ofCa'', ''Nagisa'', ''accountant'', ''1'', ''2026-02-23 17:44:40'', ''2026-02-20 19:05:18'', ''2026-02-23 17:44:40'');
INSERT INTO `users` VALUES (''4'', ''Manager'', ''nagisaryuu404@gmail.com'', ''$2y$10$z7jOTGb//98i9M2IavsAHOTrP6LEb3ao5k2B/UC3inmlFc/9A.EcK'', ''Chelsica'', ''manager'', ''1'', ''2026-02-23 17:44:13'', ''2026-02-20 19:05:57'', ''2026-02-23 17:44:13'');
INSERT INTO `users` VALUES (''5'', ''Warehouse'', ''warehouse@gmail.com'', ''$2y$10$c2me4nryOnFe.5q8rXKoX.2L/qv3q27BQud.Gmhe/reNrdLZ3b/7G'', ''Nikushimi'', ''warehouse'', ''1'', ''2026-02-23 17:44:29'', ''2026-02-20 19:06:34'', ''2026-02-23 17:44:29'');

-- Table structure for `warehouses`
DROP TABLE IF EXISTS `warehouses`;
CREATE TABLE `warehouses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `warehouse_code` varchar(20) NOT NULL,
  `warehouse_name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `manager_id` int(11) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `warehouse_code` (`warehouse_code`),
  KEY `warehouses_manager_id_foreign` (`manager_id`),
  CONSTRAINT `warehouses_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for `warehouses`
INSERT INTO `warehouses` VALUES (''1'', ''WH001'', ''Main Warehouse'', ''Jl. Example No. 123'', ''Jakarta'', ''DKI Jakarta'', ''12345'', ''0211234567'', ''warehouse@erp.com'', NULL, ''1'', ''2026-02-18 13:15:25'', ''2026-02-18 13:15:25'');

SET FOREIGN_KEY_CHECKS=1;
