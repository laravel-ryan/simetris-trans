-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               PostgreSQL 18.3 on x86_64-windows, compiled by msvc-19.44.35223, 64-bit
-- Server OS:                    
-- HeidiSQL Version:             12.17.0.7270
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES  */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table public.mst_tempat_cooler_barang_rs
CREATE TABLE IF NOT EXISTS "mst_tempat_cooler_barang_rs" (
	"mtcbrs_kode" VARCHAR(5) NOT NULL,
	"mtcbrs_label" VARCHAR(30) NOT NULL,
	"mtcbrs_nama" VARCHAR(100) NOT NULL,
	"mst_barang_mb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mtcbrs_peruntukan" CHAR(1) NOT NULL,
	"mtcbrs_jml_rak" BIGINT NULL DEFAULT NULL,
	"mtcbrs_isaktif" CHAR(1) NOT NULL,
	"mtcbrs_insertdate" TIMESTAMP NOT NULL,
	"mtcbrs_userinsert" BIGINT NOT NULL,
	"mtcbrs_lastupdate" TIMESTAMP NOT NULL,
	"mtcbrs_userupdate" BIGINT NOT NULL,
	"mtcbrs_nama_ruang" VARCHAR(200) NULL DEFAULT NULL::character varying,
	"mtcbrs_no_inventaris" VARCHAR(60) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("mtcbrs_kode"),
	CONSTRAINT "MST_TEMPAT_COOLER_BARANG_RSR01" FOREIGN KEY ("mst_barang_mb_kode") REFERENCES "mst_barang" ("mb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.mst_tempat_cooler_barang_rs: -1 rows
INSERT INTO "mst_tempat_cooler_barang_rs" ("mtcbrs_kode", "mtcbrs_label", "mtcbrs_nama", "mst_barang_mb_kode", "mtcbrs_peruntukan", "mtcbrs_jml_rak", "mtcbrs_isaktif", "mtcbrs_insertdate", "mtcbrs_userinsert", "mtcbrs_lastupdate", "mtcbrs_userupdate", "mtcbrs_nama_ruang", "mtcbrs_no_inventaris") VALUES
	('1', 'PFF08', 'Ultra Freezer 08', NULL, '2', 4, '1', '2025-01-30 08:35:27', 2510, '2026-01-26 09:08:38.333147', 6742, 'Ruang Freezer', 'UPTD-PF-08'),
	('10', 'PFF05', 'Ultra Freezer 05', NULL, '2', 4, '1', '2025-02-04 16:57:49', 2511, '2025-04-15 08:39:52', 2501, 'Ruang Freezer', 'UPTD-PF-05'),
	('11', 'PFF09', 'Ultra Freezer 09', NULL, '2', 4, '0', '2025-02-04 17:00:00', 2510, '2025-03-27 09:31:12', 2501, 'Ruang Freezer', 'UPTD-PF-09'),
	('12', 'PFF13', 'Ultra Freezer 13', NULL, '2', 4, '1', '2025-02-10 16:30:31', 2510, '2025-05-20 14:02:36', 2510, 'Ruang Freezer', 'UPTD-PF-13'),
	('13', 'PFF10', 'Ultra Freezer 10', NULL, '2', 4, '1', '2025-02-19 09:57:38', 2510, '2025-06-03 08:31:57', 2501, 'Ruang Freezer', 'UPTD-PF-10'),
	('14', 'PFF16', 'Ultra Freezer 16', NULL, '2', 4, '0', '2025-03-04 11:46:51', 2510, '2025-03-27 09:29:21', 2501, 'Ruang Freezer', 'UPTD-PF-16'),
	('15', 'tes insert', 'tes insert', NULL, '2', 11, '0', '2026-01-26 10:38:22.606429', 6742, '2026-01-26 10:38:54.824729', 6742, 'tes insert', 'tes insert'),
	('2', 'PFF11', 'Ultra Freezer 11', NULL, '2', 4, '1', '2025-01-31 11:20:43', 2510, '2025-05-26 12:57:46', 2501, 'Ruang Freezer', 'UPTD-PF-11'),
	('3', 'PFF04', 'Ultra Freezer 04', NULL, '2', 4, '0', '2025-02-01 09:01:21', 2494, '2025-03-27 09:22:06', 2501, 'Ruang Komponen', 'UPTD-PF-04'),
	('4', 'PFF15', 'Ultra Freezer 15', NULL, '2', 4, '0', '2025-02-01 10:41:44', 2513, '2025-03-27 09:21:53', 2501, 'Ruang Freezer', 'UPTD-PF-15'),
	('5', 'PFF12', 'Ultra Freezer 12', NULL, '2', 4, '1', '2025-02-01 14:24:40', 2510, '2025-06-20 15:34:24', 2501, 'Ruang Freezer', 'UPTD-PF-12'),
	('6', 'PFF14', 'Ultra Freezer 14', NULL, '2', 4, '0', '2025-02-02 15:29:04', 9606, '2025-03-27 09:32:56', 2501, 'Ruang Freezer', 'UPTD-PF-14'),
	('7', 'PFF03', 'Ultra Freezer 03', NULL, '2', 4, '0', '2025-02-03 12:38:05', 2511, '2025-03-27 09:30:13', 2501, 'Ruang Serologi', 'UPTD-PF-03'),
	('8', 'PFF07', 'Ultra Freezer 07', NULL, '2', 4, '1', '2025-02-03 17:53:28', 2510, '2025-05-22 11:20:55', 2510, 'Ruang Freezer', 'UPTD-PF-07'),
	('9', 'PFF06', 'Ultra Freezer 06', NULL, '2', 4, '1', '2025-02-04 11:21:28', 2511, '2025-05-15 08:53:18', 2501, 'Ruang Freezer', 'UPTD-PF-06');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
