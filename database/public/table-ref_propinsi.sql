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

-- Dumping structure for table public.ref_propinsi
CREATE TABLE IF NOT EXISTS "ref_propinsi" (
	"rpr_kode" VARCHAR(5) NOT NULL,
	"rpr_nama" VARCHAR(60) NOT NULL,
	"ref_negara_rne_kode" VARCHAR(3) NOT NULL,
	"rpr_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rpr_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rpr_userupdate" BIGINT NULL DEFAULT NULL,
	"rpr_kode_lain" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rpr_kode_bps" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rpr_kode_kemendagri" VARCHAR(30) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("rpr_kode")
);
CREATE INDEX IF NOT EXISTS "REF_NEGARA_RNE_KODE" ON "ref_propinsi" ("ref_negara_rne_kode");

-- Dumping data for table public.ref_propinsi: -1 rows
INSERT INTO "ref_propinsi" ("rpr_kode", "rpr_nama", "ref_negara_rne_kode", "rpr_isaktif", "rpr_lastupdate", "rpr_userupdate", "rpr_kode_lain", "rpr_kode_bps", "rpr_kode_kemendagri") VALUES
	('11', 'Aceh', '62', '1', '2013-09-19 13:39:58', 42, '11', '11', '11'),
	('12', 'Sumatera Utara', '62', '1', '2013-09-19 13:39:58', 42, '12', '12', '12'),
	('13', 'Sumatera Barat', '62', '1', '2013-09-19 13:39:58', 42, '13', '13', '13'),
	('14', 'Riau', '62', '1', '2013-09-19 13:39:58', 42, '14', '14', '14'),
	('15', 'Jambi', '62', '1', '2013-09-19 13:39:58', 42, '15', '15', '15'),
	('16', 'Sumatera Selatan', '62', '1', '2013-09-19 13:39:58', 42, '16', '16', '16'),
	('17', 'Bengkulu', '62', '1', '2013-09-19 13:39:58', 42, '17', '17', '17'),
	('18', 'Lampung', '62', '1', '2013-09-19 13:39:58', 42, '18', '18', '18'),
	('19', 'Kepulauan Bangka Belitung', '62', '1', '2013-09-19 13:39:58', 42, '19', '19', '19'),
	('21', 'Kepulauan Riau', '62', '1', '2013-09-19 13:39:58', 42, '21', '21', '21'),
	('31', 'DKI Jakarta', '62', '1', '2013-09-19 13:39:58', 6528, '31', '31', '31'),
	('32', 'Jawa Barat', '62', '1', '2013-09-19 13:39:58', 42, '32', '32', '32'),
	('33', 'Jawa Tengah', '62', '1', '2013-09-19 13:39:58', 42, '33', '33', '33'),
	('34', 'Daerah Istimewa Yogyakarta', '62', '1', '2013-09-19 13:39:58', 42, '34', '34', '34'),
	('35', 'Jawa Timur', '62', '1', '2013-09-19 13:39:58', 42, '35', '35', '35'),
	('36', 'Banten', '62', '1', '2013-09-19 13:39:58', 42, '36', '36', '36'),
	('51', 'Bali', '62', '1', '2013-09-19 13:39:58', 42, '51', '51', '51'),
	('52', 'Nusa Tenggara Barat', '62', '1', '2013-09-19 13:39:58', 42, '52', '52', '52'),
	('53', 'Nusa Tenggara Timur', '62', '1', '2013-09-19 13:39:58', 42, '53', '53', '53'),
	('61', 'Kalimantan Barat', '62', '1', '2013-09-19 13:39:58', 42, '61', '61', '61'),
	('62', 'Kalimantan Tengah', '62', '1', '2013-09-19 13:39:58', 42, '62', '62', '62'),
	('63', 'Kalimantan Selatan', '62', '1', '2013-09-19 13:39:58', 42, '63', '63', '63'),
	('64', 'Kalimantan Timur', '62', '1', '2013-09-19 13:39:58', 42, '64', '64', '64'),
	('65', 'Kalimantan Utara', '62', '1', '2013-09-19 13:39:58', 42, '65', '65', '65'),
	('71', 'Sulawesi Utara', '62', '1', '2013-09-19 13:39:58', 42, '71', '71', '71'),
	('72', 'Sulawesi Tengah', '62', '1', '2013-09-19 13:39:58', 42, '72', '72', '72'),
	('73', 'Sulawesi Selatan', '62', '1', '2013-09-19 13:39:58', 42, '73', '73', '73'),
	('74', 'Sulawesi Tenggara', '62', '1', '2013-09-19 13:39:58', 42, '74', '74', '74'),
	('75', 'Gorontalo', '62', '1', '2013-09-19 13:39:58', 42, '75', '75', '75'),
	('76', 'Sulawesi Barat', '62', '1', '2013-09-19 13:39:58', 42, '76', '76', '76'),
	('81', 'Maluku', '62', '1', '2013-09-19 13:39:58', 42, '81', '81', '81'),
	('82', 'Maluku Utara', '62', '1', '2013-09-19 13:39:58', 42, '82', '82', '82'),
	('91', 'Papua Barat', '62', '1', '2013-09-19 13:39:58', 42, '91', '91', '92'),
	('92', 'Papua Barat Daya', '62', '1', '2013-09-19 13:39:58', 42, NULL, NULL, NULL),
	('93', 'Papua Selatan', '62', '1', '2023-09-22 10:30:41', 1324, NULL, '93', '-'),
	('94', 'Papua', '62', '1', '2013-09-19 13:39:58', 42, '94', '94', '91'),
	('95', 'Papua Pegunungan', '62', '1', '2023-12-16 08:35:10', 6528, NULL, NULL, NULL),
	('96', 'Papua Tengah', '62', '1', '2024-01-11 08:18:30', 1324, '96', '96', '91'),
	('99', 'Tidak Tahu', '62', '1', '2013-09-19 16:37:15', 42, NULL, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
