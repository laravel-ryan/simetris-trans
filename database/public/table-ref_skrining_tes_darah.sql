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

-- Dumping structure for table public.ref_skrining_tes_darah
CREATE TABLE IF NOT EXISTS "ref_skrining_tes_darah" (
	"rstd_kode" VARCHAR(2) NOT NULL,
	"rstd_nama" VARCHAR(100) NOT NULL,
	"rstd_isaktif" CHAR(1) NOT NULL,
	"rstd_lastupdate" TIMESTAMP NOT NULL,
	"rstd_userupdate" BIGINT NOT NULL,
	"rstd_tipe" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rstd_urut" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rstd_kode")
);

-- Dumping data for table public.ref_skrining_tes_darah: -1 rows
INSERT INTO "ref_skrining_tes_darah" ("rstd_kode", "rstd_nama", "rstd_isaktif", "rstd_lastupdate", "rstd_userupdate", "rstd_tipe", "rstd_urut") VALUES
	('01', 'HCV', '1', '2016-10-14 00:00:00', 42, '1', 3),
	('02', 'HBsAg', '1', '2016-10-14 00:00:00', 42, '1', 2),
	('03', 'HIV', '1', '2016-10-14 00:00:00', 42, '1', 4),
	('04', 'SIFILIS', '1', '2016-10-14 00:00:00', 42, '1', 1),
	('05', 'Ultrio Elite', '1', '2021-03-15 10:22:54', 42, '2', 5),
	('06', 'dHIV', '1', '2021-03-15 10:23:20', 42, '2', 8),
	('07', 'dHBV', '1', '2021-03-15 10:23:45', 42, '2', 6),
	('08', 'dHCV', '1', '2021-03-15 10:24:10', 42, '2', 7);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
