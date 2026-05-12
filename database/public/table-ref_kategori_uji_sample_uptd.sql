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

-- Dumping structure for table public.ref_kategori_uji_sample_uptd
CREATE TABLE IF NOT EXISTS "ref_kategori_uji_sample_uptd" (
	"rkusu_kode" VARCHAR(2) NOT NULL,
	"rkusu_nama" VARCHAR(100) NOT NULL,
	"rkusu_jenis" CHAR(1) NOT NULL,
	"rkusu_urutan" BIGINT NOT NULL,
	"rkusu_isaktif" CHAR(1) NOT NULL,
	"rkusu_lastupdate" TIMESTAMP NOT NULL,
	"rkusu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rkusu_kode")
);

-- Dumping data for table public.ref_kategori_uji_sample_uptd: -1 rows
INSERT INTO "ref_kategori_uji_sample_uptd" ("rkusu_kode", "rkusu_nama", "rkusu_jenis", "rkusu_urutan", "rkusu_isaktif", "rkusu_lastupdate", "rkusu_userupdate") VALUES
	('01', 'Sel Grouping', '1', 1, '1', '2016-12-19 00:00:00', 42),
	('02', 'Serum Grouping', '1', 2, '1', '2016-12-19 00:00:00', 42),
	('03', 'Auto Control', '1', 3, '1', '2016-12-19 00:00:00', 42),
	('04', 'Rhesus Factor', '1', 4, '1', '2016-12-19 00:00:00', 42),
	('05', 'Mayor', '2', 1, '1', '2016-12-19 00:00:00', 42),
	('06', 'Minor', '2', 2, '1', '2016-12-19 00:00:00', 42),
	('07', 'Auto Control', '2', 3, '1', '2016-12-19 00:00:00', 42);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
