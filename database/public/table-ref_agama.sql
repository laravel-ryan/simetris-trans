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

-- Dumping structure for table public.ref_agama
CREATE TABLE IF NOT EXISTS "ref_agama" (
	"rag_kode" VARCHAR(5) NOT NULL,
	"rag_nama" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"rag_nourut" BIGINT NULL DEFAULT NULL,
	"rag_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rag_default" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rag_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rag_userupdate" BIGINT NULL DEFAULT NULL,
	"rag_kode_lain" VARCHAR(20) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("rag_kode")
);

-- Dumping data for table public.ref_agama: -1 rows
INSERT INTO "ref_agama" ("rag_kode", "rag_nama", "rag_nourut", "rag_isaktif", "rag_default", "rag_lastupdate", "rag_userupdate", "rag_kode_lain") VALUES
	('1', 'ISLAM', 1, '1', '1', '2013-10-31 09:35:15', 42, NULL),
	('10', 'LAINNYA', 10, '1', NULL, '2023-11-20 08:38:37', 42, NULL),
	('2', 'KRISTEN', 2, '1', '0', '2013-10-31 09:35:15', 42, NULL),
	('3', 'KATHOLIK', 3, '1', NULL, '2013-10-31 09:35:15', 42, NULL),
	('4', 'HINDU', 4, '1', NULL, '2013-10-31 09:35:15', 42, NULL),
	('5', 'BUDHA', 5, '1', NULL, '2013-10-31 09:35:15', 42, NULL),
	('6', 'TIDAK TAHU', 6, '1', NULL, '2013-10-31 09:35:15', 42, NULL),
	('7', 'ATHEIS', 7, '0', NULL, '2013-10-31 09:35:15', 42, NULL),
	('8', 'KONG HU CU', 8, '1', NULL, '2013-10-31 09:35:15', 42, NULL),
	('9', 'KEPERCAYAAN', 9, '1', NULL, '2023-08-02 09:46:08', 42, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
