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

-- Dumping structure for table public.ref_jenis_indikasi_transfusi
CREATE TABLE IF NOT EXISTS "ref_jenis_indikasi_transfusi" (
	"rjit_kode" VARCHAR(2) NOT NULL,
	"rjit_nama" VARCHAR(100) NOT NULL,
	"rjit_isaktif" CHAR(1) NOT NULL,
	"rjit_lastupdate" TIMESTAMP NOT NULL,
	"rjit_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rjit_kode")
);

-- Dumping data for table public.ref_jenis_indikasi_transfusi: -1 rows
INSERT INTO "ref_jenis_indikasi_transfusi" ("rjit_kode", "rjit_nama", "rjit_isaktif", "rjit_lastupdate", "rjit_userupdate") VALUES
	('1', 'Rencana Operasi', '1', '2021-08-26 11:34:43', 358),
	('2', 'Perbaikan KU', '1', '2021-08-26 11:34:43', 358),
	('3', 'Hemodialisa', '1', '2021-08-26 11:34:43', 358),
	('4', 'Perdarahan', '1', '2021-08-26 11:34:43', 358),
	('5', 'Ponek', '1', '2021-08-26 11:34:43', 358);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
