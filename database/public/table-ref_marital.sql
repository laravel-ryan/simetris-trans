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

-- Dumping structure for table public.ref_marital
CREATE TABLE IF NOT EXISTS "ref_marital" (
	"rma_kode" VARCHAR(5) NOT NULL,
	"rma_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"rma_nourut" BIGINT NULL DEFAULT NULL,
	"rma_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rma_default" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rma_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rma_userupdate" BIGINT NULL DEFAULT NULL,
	"rma_kode_lain" VARCHAR(20) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("rma_kode")
);

-- Dumping data for table public.ref_marital: -1 rows
INSERT INTO "ref_marital" ("rma_kode", "rma_nama", "rma_nourut", "rma_isaktif", "rma_default", "rma_lastupdate", "rma_userupdate", "rma_kode_lain") VALUES
	('1', 'KAWIN', 1, '1', '1', '2026-05-11 11:23:04', 1, NULL),
	('2', 'BELUM KAWIN', 1, '1', '1', '2026-05-11 11:23:05', 1, NULL),
	('3', 'DUDA', 1, '1', NULL, '2026-05-11 11:23:05', 1, NULL),
	('4', 'JANDA', 1, '1', NULL, '2026-05-11 11:23:06', 1, NULL),
	('5', 'TIDAK TAHU', 1, '1', '1', '2026-05-11 11:23:07', 1, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
