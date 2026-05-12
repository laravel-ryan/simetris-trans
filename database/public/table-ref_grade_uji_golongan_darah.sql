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

-- Dumping structure for table public.ref_grade_uji_golongan_darah
CREATE TABLE IF NOT EXISTS "ref_grade_uji_golongan_darah" (
	"rgugd_kode" VARCHAR(2) NOT NULL,
	"rgugd_nama" VARCHAR(100) NOT NULL,
	"rgugd_urutan" BIGINT NOT NULL,
	"rgugd_isaktif" CHAR(1) NOT NULL,
	"rgugd_lastupdate" TIMESTAMP NOT NULL,
	"rgugd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rgugd_kode")
);

-- Dumping data for table public.ref_grade_uji_golongan_darah: -1 rows
INSERT INTO "ref_grade_uji_golongan_darah" ("rgugd_kode", "rgugd_nama", "rgugd_urutan", "rgugd_isaktif", "rgugd_lastupdate", "rgugd_userupdate") VALUES
	('01', '1+', 1, '1', '2016-12-29 14:34:36', 42),
	('02', '2+', 2, '1', '2016-12-29 14:34:51', 42),
	('03', '3+', 3, '1', '2016-12-29 14:35:20', 42),
	('04', '4+', 4, '1', '2016-12-29 14:35:20', 42),
	('05', 'Negatif', 5, '1', '2016-12-29 14:35:20', 42);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
