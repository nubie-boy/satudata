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

 Date: 06/08/2025 17:15:51
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for skpd
-- ----------------------------
DROP TABLE IF EXISTS `skpd`;
CREATE TABLE `skpd` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_skpd` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of skpd
-- ----------------------------
BEGIN;
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (1, '3ffc8114-92c2-46ae-830a-bcce9c7462c4', 'Sekretariat DPRD', 'dprd@email.com', 2, '2022-07-14 01:28:22', '2023-10-05 10:52:14');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (2, 'b109a923-7164-4091-815b-556211c6c82e', 'Dinas Pendidikan', NULL, 3, '2022-07-26 18:00:18', '2022-07-26 18:00:41');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (3, 'ab2b126e-e643-4ef8-ab38-56444563c2e6', 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kota Banjarmasin', NULL, 4, '2022-07-26 18:12:01', '2022-07-26 18:12:23');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (4, '896d16a7-49f0-4b3b-bb2f-fd6ae8537a62', 'Kecamatan Banjarmasin Selatan', NULL, 5, '2022-07-26 20:49:37', '2022-07-26 20:50:18');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (5, 'edac3bd5-c5cf-4c9b-8251-8a551a037858', 'Dinas Sosial', NULL, 6, '2022-07-26 21:28:30', '2022-07-26 21:29:14');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (6, '45de0614-9401-4330-9d88-4bdc668e6bae', 'Kecamatan Banjarmasin Utara', NULL, 7, '2022-07-26 23:31:08', '2022-07-26 23:31:27');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (7, 'a0d75bcb-286d-4bc8-ab98-db99aa8103c1', 'Badan Kepegawaian Daerah', NULL, 8, '2022-07-29 18:37:19', '2023-10-05 10:51:31');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (8, '52bca9d9-977a-48a8-bae8-78a146b3feb4', 'Kecamatan Banjarmasin Tengah', NULL, 9, '2022-07-29 18:42:19', '2022-07-29 18:42:41');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (9, '4174ff32-c223-4b80-9062-04d2f54208e7', 'Badan Penanggulangan Bencana Daerah', NULL, 10, '2022-08-01 17:15:19', '2022-08-01 17:15:43');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (10, '60a87dc5-37fa-49da-87a6-b74658a168b7', 'Dinas Pemberdayaan Perempuan dan Perlindungan Anak', NULL, 11, '2022-08-01 17:52:40', '2022-08-01 17:53:26');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (13, '0712c686-784c-4009-a383-1e7b91e3b391', 'Badan Kesatuan Bangsa dan Politik', NULL, 14, '2022-08-01 18:24:47', '2022-08-01 18:24:56');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (14, '81b941db-215b-42fe-8a3f-d59d1c6bcb39', 'Kecamatan Banjarmasin Barat', NULL, 15, '2022-08-01 18:39:12', '2022-08-01 18:39:32');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (16, '273184bf-b892-4d27-a46e-567ef1430125', 'Dinas Pekerjaan Umum dan Penataan Ruang', NULL, 17, '2022-08-01 19:22:26', '2022-08-01 19:22:34');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (17, 'fc52de3a-ec5a-48de-a4f8-7499b358c5df', 'Dinas Perdagangan dan Perindustrian', NULL, 18, '2022-08-01 19:36:34', '2022-08-01 19:36:49');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (18, 'd03de735-95b2-4307-8a59-8cc04e5eb098', 'Kecamatan Banjarmasin Timur', NULL, 19, '2022-08-01 20:14:57', '2022-08-01 20:15:21');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (19, 'e58e2e8e-85c8-41ee-ab90-5ad01b2fcb1a', 'Dinas Perumahan Rakyat dan Kawasan Permukiman', NULL, 20, '2022-08-01 21:05:09', '2022-12-06 04:33:56');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (20, '952de597-27cb-491b-aebd-7e47893cac28', 'Badan Pengelolaan Keuangan, Pendapatan dan Aset Daerah', NULL, 21, '2022-08-01 21:16:04', '2023-10-05 10:51:23');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (21, '8fd6fb91-3c44-4233-b7eb-efd93081b2a9', 'Dinas Komunikasi, Informatika dan Statistik', NULL, 22, '2022-08-01 21:22:45', '2023-10-05 10:51:41');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (22, '864ed9ec-941b-48f9-87fe-69cc58f53555', 'Dinas Koperasi Usaha Mikro dan Tenaga Kerja', NULL, 23, '2022-08-01 21:32:35', '2022-08-01 21:34:19');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (23, 'a25c07da-d45a-4116-bac3-23c8b619a8a4', 'Dinas Kependudukan dan Pencatatan Sipil', NULL, 24, '2022-08-01 21:40:10', '2022-08-01 21:40:24');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (24, '7977e0f7-974d-4db8-9044-1253c5e3a117', 'Dinas Ketahanan Pangan, Pertanian dan Perikanan', NULL, 25, '2022-08-01 22:52:12', '2022-08-01 22:52:39');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (25, 'ac0aceee-0e0e-4b49-9403-472ccf83b623', 'Dinas Pengendalian Penduduk, Keluarga Berencana dan Pemberdayaan Masyarakat', NULL, 26, '2022-08-01 23:19:27', '2022-08-01 23:19:48');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (26, 'e5f784d6-39d3-491e-8663-14263cbd7412', 'Dinas Perhubungan', NULL, 27, '2022-08-01 23:42:10', '2023-10-05 10:51:57');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (28, 'ed8993ad-1296-4a49-ba63-3e1a7c964c89', 'Dinas Kesehatan', NULL, 29, '2022-08-02 17:53:55', '2022-08-02 17:54:04');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (29, '01d00bb6-0900-4338-89e5-f8eb02d10669', 'Dinas Lingkungan Hidup', NULL, 30, '2022-08-02 19:28:41', '2022-08-02 19:28:53');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (32, 'a8bc2fb4-ff2c-4f65-b8d1-5d7613fdb41a', 'Badan Perencanaan Pembangunan Daerah, Penelitian dan Pengembangan', NULL, 33, '2022-10-04 19:03:42', '2022-11-02 16:37:34');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (34, '614c7882-fd49-4600-9885-d27ce151ebf6', 'Dinas Perpustakaan dan Kearsipan', NULL, 35, '2022-10-04 23:29:11', '2022-12-06 04:37:40');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (35, 'a2976901-3c68-4660-a2de-7da0ea66cee2', 'Dinas Kebudayaan, Kepemudaan, Olahraga dan Pariwisata', NULL, 36, '2022-10-05 16:44:09', '2022-12-06 04:46:13');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (36, '825a987a-f377-4ea3-8585-05f402629a29', 'Dinas Pemadam Kebakaran dan Penyelamatan', NULL, 46, '2022-10-05 16:52:18', '2023-10-03 08:57:26');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (37, '45dbf463-f535-42d3-bb88-55eba4e340d3', 'Satuan Polisi Pamong Praja', NULL, 34, '2022-10-05 16:55:17', '2022-12-06 04:35:49');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (38, 'f69fe288-e809-4c1b-a1d2-0cb44c1814b6', 'Sekretariat Daerah - Bagian Organisasi', NULL, 37, '2023-10-03 08:51:49', '2023-10-03 09:01:34');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (39, '20f6fc48-bb75-4118-a533-8d46c8d221f1', 'Sekretariat Daerah - Bagian Pemerintahan', NULL, 41, '2023-10-03 08:55:01', '2023-10-03 09:01:41');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (40, 'b8105b7d-5e1b-4d65-bf0d-3cf891830c7c', 'Sekretariat Daerah - Bagian Protokol dan Komunikasi Pimpinan', NULL, 44, '2023-10-03 08:55:10', '2023-10-03 09:02:16');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (41, '7cf0304f-4996-4b40-97d6-90532cfade37', 'Sekretariat Daerah - Bagian Kesejahteraan Rakyat', NULL, 40, '2023-10-03 08:55:17', '2023-10-03 09:01:26');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (42, '5e735cca-5a04-4aab-9e94-455e9a7be6f6', 'Sekretariat Daerah - Bagian Umum', NULL, 45, '2023-10-03 08:55:25', '2023-10-03 09:01:48');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (43, 'bfb2e4ac-2f27-42bb-b1c3-1e5062d2b257', 'Sekretariat Daerah - Bagian Pengadaan Barang dan Jasa', NULL, 42, '2023-10-03 08:55:32', '2023-10-03 09:02:02');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (44, 'eb7185f0-a3ff-4904-9957-41d3b86a31bb', 'Sekretariat Daerah Bagian - Administrasi Pembangunan', NULL, 38, '2023-10-03 08:55:38', '2023-10-03 09:02:46');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (45, '264fc575-8cca-4b23-9229-8d1b06c83183', 'Sekretariat Daerah - Bagian Perekonomian dan Sumber Daya Alam', NULL, 43, '2023-10-03 08:55:46', '2023-10-03 09:02:10');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (46, '14a67e45-d93d-4491-af01-061d4156241b', 'Sekretariat Daerah - Bagian Hukum', NULL, 39, '2023-10-03 08:55:54', '2023-10-03 09:02:35');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (48, 'd76babad-69fd-4b08-b67f-cb13cdda988d', 'Inspektorat', NULL, 73, '2024-07-10 15:00:14', '2024-10-21 12:10:19');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (49, '9e35fbd5-36f1-4754-bcf2-4cbc67fcf75d', 'Kelurahan Kertak Baru Ulu', NULL, 124, '2025-01-15 11:10:30', '2025-01-15 15:23:06');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (50, 'c1df3d13-0782-4251-b7d7-9ffec1232583', 'Kelurahan Belitung Utara', 'belitungutara@gmail.com', 107, '2025-01-15 11:12:14', '2025-07-09 10:14:12');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (51, '61bc32ad-0d09-4d26-bce0-23e3b45dcbd6', 'Kelurahan Belitung Selatan', NULL, 105, '2025-01-15 11:12:26', '2025-01-15 15:19:57');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (52, '765ff009-b937-4985-b6ed-92d64d17f7c3', 'Kelurahan Pelambuan', NULL, 148, '2025-01-15 11:12:37', '2025-01-15 15:26:57');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (53, 'a6efe8d5-7cb1-4597-8fe2-f752cf7a3190', 'Kelurahan Telaga Biru', NULL, 167, '2025-01-15 11:12:50', '2025-01-15 15:30:13');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (54, 'f4133280-ed90-4772-bba4-4751493306b8', 'Kelurahan Telawang', NULL, 168, '2025-01-15 11:12:59', '2025-01-15 15:30:20');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (55, 'e67569da-3c61-48d4-9ccc-11c1592ae488', 'Kelurahan Teluk Tiram', NULL, 170, '2025-01-15 11:13:10', '2025-01-15 15:30:50');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (56, '14ca5d14-7a7f-4d03-b17a-2453c4cc1605', 'Kelurahan Kuin Selatan', NULL, 130, '2025-01-15 11:13:22', '2025-01-15 15:24:11');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (57, 'd5e6bf7d-b826-468b-8ffe-b2b2159b6fee', 'Kelurahan Kuin Cerucuk', NULL, 128, '2025-01-15 11:13:33', '2025-01-15 15:24:05');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (58, '6db86ef4-eb27-4eb1-a19f-a353108ec619', 'Kelurahan Basirih', NULL, 102, '2025-01-15 11:13:42', '2025-01-15 15:19:30');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (59, '12f70e61-1b5b-4679-8011-2024ab6f1da8', 'Kelurahan Mantuil', NULL, 134, '2025-01-15 11:14:54', '2025-01-15 15:24:31');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (60, '8e4d65bf-644d-47cb-accd-bdf1b436c3f5', 'Kelurahan Kelayan Selatan', NULL, 118, '2025-01-15 11:15:04', '2025-01-15 15:22:40');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (61, 'f9ee214e-8dc8-4dfd-9f3e-800696da4758', 'Kelurahan Pekauman', NULL, 146, '2025-01-15 11:15:12', '2025-01-15 15:26:49');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (62, '41190617-a02c-4088-bce0-1d1f27a2ef71', 'Kelurahan Kelayan Barat', NULL, 113, '2025-01-15 11:15:26', '2025-01-15 15:22:13');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (63, '1b61349f-2fce-4944-9a7a-386598731efd', 'Kelurahan Kelayan Tengah', NULL, 120, '2025-01-15 11:15:38', '2025-01-15 15:22:46');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (64, 'bbd473a4-069e-417e-9e08-94b380b02b38', 'Kelurahan Kelayan Dalam', NULL, 115, '2025-01-15 11:15:50', '2025-01-15 15:22:25');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (65, 'b785aaff-4e4f-4311-bd84-fe39b20a9cc4', 'Kelurahan Murung Raya', NULL, 138, '2025-01-15 11:15:59', '2025-01-15 15:24:46');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (66, '295eac21-6144-4688-8e24-bae658530fe3', 'Kelurahan Kelayan Timur', NULL, 121, '2025-01-15 11:16:10', '2025-01-15 15:22:52');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (67, '09e4f86a-51a7-445c-a57c-e73305b8f7e9', 'Kelurahan Tanjung Pagar', NULL, 166, '2025-01-15 11:16:20', '2025-01-15 15:30:07');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (68, 'f60f35d5-1ea2-4f51-b572-42a956e8c0bf', 'Kelurahan Pemurus Dalam', NULL, 150, '2025-01-15 11:16:30', '2025-01-15 15:27:12');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (69, 'a64d31a6-8242-4a2b-bf31-c8f7c2ea4726', 'Kelurahan Pemurus Baru', NULL, 149, '2025-01-15 11:16:44', '2025-01-15 15:27:04');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (70, '3a34795c-9918-4886-90b1-95d9a4025996', 'Kelurahan Basirih Selatan', NULL, 104, '2025-01-15 11:16:53', '2025-01-15 15:19:43');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (71, 'b24c214a-f7ba-4ad9-9ad8-cbbcf8bc42ea', 'Kelurahan Kertak Baru Ilir', NULL, 122, '2025-01-15 11:17:06', '2025-01-15 15:22:58');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (72, '9bd79444-db6a-4a54-96f9-5be7c2626a53', 'Kelurahan Mawar', NULL, 135, '2025-01-15 11:17:14', '2025-01-15 15:24:36');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (73, 'df29ab07-8a76-48b6-81c5-08cd3d149649', 'Kelurahan Teluk Dalam', NULL, 169, '2025-01-15 11:17:23', '2025-01-15 15:30:26');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (74, '2ccffcc1-132c-4a04-aeec-0b23a8a32714', 'Kelurahan Antasan Besar', NULL, 98, '2025-01-15 11:17:31', '2025-01-15 15:18:35');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (75, 'ceee9673-e5e1-4dcf-9711-5c0d19dc8bb0', 'Kelurahan Pasar Lama', NULL, 140, '2025-01-15 11:22:00', '2025-01-15 15:24:59');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (76, '4f83bb4a-c0b1-4259-826d-89a76e0ddfea', 'Kelurahan Seberang Mesjid', NULL, 155, '2025-01-15 11:22:12', '2025-01-15 15:27:36');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (77, '957ac219-72d0-4c46-9b87-e7c1e5921376', 'Kelurahan Gadang', NULL, 108, '2025-01-15 11:22:21', '2025-01-15 15:20:16');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (78, '1577f602-cd20-45ca-9728-728b312e2862', 'Kelurahan Melayu', NULL, 136, '2025-01-15 11:22:29', '2025-01-15 15:24:41');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (79, '6a553862-a6b2-49ee-9c21-d810f6097e35', 'Kelurahan Sungai Baru', NULL, 160, '2025-01-15 11:22:36', '2025-01-15 15:29:20');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (80, 'e328598e-3e26-42fe-8e62-d46057fbd644', 'Kelurahan Pekapuran Laut', NULL, 143, '2025-01-15 11:22:46', '2025-01-15 15:26:29');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (81, 'f15e0534-545e-457f-b656-b702dcd05e34', 'Kelurahan Kelayan Luar', NULL, 117, '2025-01-15 11:22:57', '2025-01-15 15:22:33');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (82, '58cfe39f-d2e3-4feb-b0bf-8553d1701f29', 'Kelurahan Kuripan', NULL, 133, '2025-01-15 11:23:07', '2025-01-15 15:24:26');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (83, '35827835-9fef-4ea1-8976-c938aa763470', 'Kelurahan Kebun Bunga', 'kelurahankebunbunga@gmail.com', 110, '2025-01-15 11:23:16', '2025-07-14 15:25:16');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (84, '95e8879f-d0cf-4068-92a6-f1ff7d1ca4b7', 'Kelurahan Karang Mekar', 'Karangmekar84@gmail.com', 109, '2025-01-15 11:23:25', '2025-07-09 10:06:24');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (85, '2826d3d7-4080-4bff-8b57-b0b9e968237b', 'Kelurahan Sungai Bilu', NULL, 161, '2025-01-15 11:24:30', '2025-01-15 15:29:26');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (86, '5a108c79-38e1-4cd6-9f14-74da88b05c72', 'Kelurahan Sungai Lulut', NULL, 163, '2025-01-15 11:24:38', '2025-01-15 15:29:43');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (87, 'a727d6af-933c-4e75-ab1a-f0ab316b1a12', 'Kelurahan Banua Anyar', NULL, 101, '2025-01-15 11:24:47', '2025-01-15 15:19:19');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (88, '4fe23a4c-4a4f-44a9-bd0c-c1d0c1b48dfe', 'Kelurahan Pengambangan', NULL, 153, '2025-01-15 11:27:13', '2025-01-15 15:27:26');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (89, '07043b16-e402-4ae8-ae07-ea2233977856', 'Kelurahan Pekapuran Raya', 'kel.pek.raya@gmail.com', 145, '2025-01-15 11:27:22', '2025-07-15 14:19:56');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (90, '15f219b6-4713-4e60-90cf-8d90656fef73', 'Kelurahan Pemurus Luar', NULL, 152, '2025-01-15 11:27:31', '2025-01-15 15:27:20');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (91, '2755ef64-b551-4510-be30-d04528fd2cf4', 'Kelurahan Alalak Tengah', NULL, 96, '2025-01-15 11:27:40', '2025-01-15 15:17:57');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (92, '3b1afa31-9643-4172-ab71-576b22bc5727', 'Kelurahan Alalak Utara', NULL, 97, '2025-01-15 11:27:51', '2025-01-15 15:18:20');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (93, '1baad91f-4c53-4233-bb84-80a955d13452', 'Kelurahan Alalak Selatan', NULL, 93, '2025-01-15 11:28:02', '2025-01-15 15:12:56');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (94, 'b7ce42a7-6aad-40c6-8bf7-0c6b38e8f061', 'Kelurahan Sungai Jingah', NULL, 162, '2025-01-15 11:28:12', '2025-01-15 15:29:32');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (95, '50f3180b-225a-4b34-88a7-ddaa91b18391', 'Kelurahan Sungai Miai', 'Smi.cendana01@gmail.com', 164, '2025-01-15 11:28:21', '2025-07-09 16:01:24');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (96, '12a4f31e-2c72-4bcd-bcef-59fd7207be71', 'Kelurahan Surgi Mufti', NULL, 165, '2025-01-15 11:28:31', '2025-01-15 15:30:01');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (97, 'b6fa05cc-fd60-4d05-9484-55c2c9833f0a', 'Kelurahan Pangeran', 'Kel.Pangeran22@gmail.com', 139, '2025-01-15 11:28:40', '2025-07-10 11:46:52');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (98, 'b947e0c8-f579-4453-a4de-1709eefcced1', 'Kelurahan Antasan Kecil Timur', NULL, 99, '2025-01-15 11:28:50', '2025-01-15 15:19:07');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (99, '4fa74498-3742-447d-b48d-8fe116002411', 'Kelurahan Kuin Utara', NULL, 131, '2025-01-15 11:29:00', '2025-01-15 15:24:20');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (100, '17b24acf-8f0b-4b66-925b-979ab2b52bf2', 'Kelurahan Sungai Andai', NULL, 158, '2025-01-15 11:29:09', '2025-01-15 15:28:17');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (101, '44a614a5-81d9-4d4e-8255-42d325097c4e', 'PT Air Minum Bandarmasih', NULL, 197, '2025-04-14 16:04:01', '2025-04-14 16:04:39');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (102, '7cd704d3-65f9-4945-8f9d-eb39f8188a7f', 'RSUD Sultan Suriansyah', NULL, 199, '2025-04-14 16:05:32', '2025-04-14 16:05:48');
INSERT INTO `skpd` (`id`, `uuid`, `nama_skpd`, `email`, `user_id`, `created_at`, `updated_at`) VALUES (103, '56efed02-a3c8-47b3-8fe1-d39fd56a8abf', 'PERUMDA PALD', NULL, 201, '2025-05-28 10:45:53', '2025-05-28 10:46:25');
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
