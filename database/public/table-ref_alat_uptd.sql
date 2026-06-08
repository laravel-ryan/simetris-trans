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

-- Dumping structure for table public.ref_alat_uptd
CREATE TABLE IF NOT EXISTS "ref_alat_uptd" (
	"rau_kode" VARCHAR(2) NOT NULL,
	"rau_nama" VARCHAR(100) NOT NULL,
	"rau_isaktif" CHAR(1) NOT NULL,
	"rau_lastupdate" TIMESTAMP NOT NULL,
	"rau_userupdate" BIGINT NOT NULL,
	"rau_tipe" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("rau_kode")
);

INSERT INTO ref_alat_uptd (rau_kode, rau_nama, rau_isaktif, rau_lastupdate, rau_userupdate, rau_tipe) 
VALUES (
	'01', 'Architect i2000SR', '0', now(), 1, '1'), 
	('03', 'QWALYS 3', '1', now(), 1, '3'), 
	('02', 'Procleix Panther System', '1', now(), 1, '2'), 
	('04', 'Alinity i', '1', now(), 1, '1');



-- Dumping data for table public.ref_alat_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
