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

-- Dumping structure for table public.ref_grade_uji_serasi
CREATE TABLE IF NOT EXISTS "ref_grade_uji_serasi" (
	"rgus_kode" VARCHAR(2) NOT NULL,
	"rgus_nama" VARCHAR(100) NOT NULL,
	"rgus_urutan" BIGINT NOT NULL,
	"rgus_isaktif" CHAR(1) NOT NULL,
	"rgus_lastupdate" TIMESTAMP NOT NULL,
	"rgus_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rgus_kode")
);

-- Dumping data for table public.ref_grade_uji_serasi: -1 rows
INSERT INTO "ref_grade_uji_serasi" ("rgus_kode", "rgus_nama", "rgus_urutan", "rgus_isaktif", "rgus_lastupdate", "rgus_userupdate") VALUES
	('01', 'Mixed Field', 1, '1', '2016-12-29 14:34:36', 42),
	('02', 'Negatif', 2, '1', '2016-12-29 14:34:51', 42),
	('03', '1+', 3, '1', '2016-12-29 14:35:20', 42),
	('04', '2+', 4, '1', '2016-12-29 14:35:20', 42),
	('05', '3+', 5, '1', '2016-12-29 14:35:20', 42),
	('06', '4+', 6, '1', '2016-12-29 14:35:20', 42),
	('07', 'Tanpa Crossmatch', 7, '1', '2023-12-19 10:39:35', 823);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
