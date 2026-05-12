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

-- Dumping structure for table public.ref_goldar
CREATE TABLE IF NOT EXISTS "ref_goldar" (
	"rgd_kode" VARCHAR(3) NOT NULL,
	"rgd_nama" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rgd_nourut" BIGINT NULL DEFAULT NULL,
	"rgd_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rgd_default" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rgd_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rgd_userupdate" BIGINT NULL DEFAULT NULL,
	"rgd_kode_warna" VARCHAR(25) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("rgd_kode")
);

-- Dumping data for table public.ref_goldar: -1 rows
INSERT INTO "ref_goldar" ("rgd_kode", "rgd_nama", "rgd_nourut", "rgd_isaktif", "rgd_default", "rgd_lastupdate", "rgd_userupdate", "rgd_kode_warna") VALUES
	('0', 'DISKREPANSI/TIDAK COCOK', 6, '1', NULL, '2021-04-08 11:11:16', 42, NULL),
	('1', 'A', 1, '1', NULL, '2013-08-23 14:44:44', 42, '#efe708'),
	('2', 'B', 2, '1', NULL, '2013-08-23 14:44:44', 42, '#ff62aa'),
	('3', 'AB', 3, '1', NULL, '2013-08-23 14:44:44', 42, '#ffffff'),
	('4', 'O', 4, '1', '1', '2013-08-23 14:44:44', 42, '#2c70ea'),
	('5', 'TIDAK TAHU', 5, '1', NULL, '2013-08-23 14:44:44', 42, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
