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

-- Dumping structure for table public.ref_cetak_dok
CREATE TABLE IF NOT EXISTS "ref_cetak_dok" (
	"rcdok_kode" VARCHAR(50) NOT NULL,
	"rcdok_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rcdok_tanda" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rcdok_isaktif" VARCHAR(1) NULL DEFAULT NULL::character varying,
	"rcdok_lastupdate" TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	"rcdok_userupdate" INTEGER NULL DEFAULT NULL,
	"rcdok_jml_cetak" NUMERIC NULL DEFAULT NULL,
	PRIMARY KEY ("rcdok_kode")
);

-- Dumping data for table public.ref_cetak_dok: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
