/*
 Navicat Premium Dump SQL

 Source Server         : CT132_satudata
 Source Server Type    : MySQL
 Source Server Version : 50741 (5.7.41-0ubuntu0.18.04.1)
 Source Host           : 192.168.10.2:3306
 Source Schema         : CT130_satudata

 Target Server Type    : MySQL
 Target Server Version : 50741 (5.7.41-0ubuntu0.18.04.1)
 File Encoding         : 65001

 Date: 06/08/2025 17:11:51
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for bidang_urusan
-- ----------------------------
DROP TABLE IF EXISTS `bidang_urusan`;
CREATE TABLE `bidang_urusan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang_urusan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_urut_tampil` int(11) DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of bidang_urusan
-- ----------------------------
BEGIN;
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (4, '1d1478a0-7495-4ed8-94b2-64a21bc6a8c8', 'Pemerintahan', 10, 'pemerintahan-2025-02-26.png', '2024-10-14 09:42:58', '2025-02-26 15:42:47');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (5, '86f51dbd-2c2e-499b-bf12-c95781b6c97a', 'Perencanaan dan Keuangan', 11, 'perencanaan dan keuangan new-2025-03-26.png', '2024-10-14 09:43:20', '2025-03-26 13:16:39');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (6, 'ed5d9908-796a-48a4-88af-bde83984cdb1', 'Infrastruktur', 1, 'infrastruktur-2025-02-26.png', '2024-10-14 09:43:28', '2025-02-26 15:42:23');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (7, '7c4c95ad-37f6-4657-b136-e67e393e97a8', 'Pendidikan', 4, 'pendidikan-2025-02-26.png', '2024-10-14 09:43:35', '2025-02-26 15:42:15');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (8, 'f7965bb3-8e96-40fb-ab0b-676b7fab50ee', 'Kesehatan dan Lingkungan', 5, 'kesehatan dan lingkungan hidup-2025-02-26.png', '2024-10-14 09:43:46', '2025-02-26 15:42:07');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (9, '0f3cfce5-75bb-4afd-8f94-1bf06fb6ddd3', 'Sosial', 3, 'sosial-2025-02-26.png', '2024-10-14 09:43:52', '2025-02-26 15:41:57');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (10, 'b172fcee-61e9-49ea-b682-1adc260ccff7', 'Kependudukan', 6, 'kependudukan-2025-02-26.png', '2024-10-14 09:43:59', '2025-02-26 15:41:46');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (11, 'd66c34e4-5486-4f7f-a1f6-65a29bc94b9f', 'Perizinan dan Investasi', 7, 'perizinan dan investasi-2025-02-26.png', '2024-10-14 09:44:08', '2025-02-26 15:41:35');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (12, 'cc86934f-4bd8-47b3-b29a-298a2fa05d73', 'Ekonomi', 2, 'ekonomi-2025-02-26.png', '2024-10-14 09:44:23', '2025-02-26 15:41:27');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (13, 'd69b8183-7911-4de9-bf6b-f30371983d57', 'Kebudayaan, Pariwisata dan Olahraga', 8, 'kebudayaan pariwisata dan olahraga-2025-02-26.png', '2024-10-14 09:44:48', '2025-02-26 15:41:19');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (14, 'edd7074e-790e-40c0-813e-a5e1498d06d0', 'Komunikasi dan Informatika', 9, 'komunikasi dan informatika-2025-02-26.png', '2024-10-14 09:45:01', '2025-02-26 15:41:11');
INSERT INTO `bidang_urusan` (`id`, `uuid`, `bidang_urusan`, `no_urut_tampil`, `icon`, `created_at`, `updated_at`) VALUES (15, '3f5234a1-561a-41e2-bfa0-23cb7ac4f237', 'Kecamatan', 12, 'kecamatan-2025-02-26.png', '2024-10-14 09:45:08', '2025-02-26 15:40:56');
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
