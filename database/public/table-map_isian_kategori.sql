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

-- Dumping structure for table public.map_isian_kategori
CREATE TABLE IF NOT EXISTS "map_isian_kategori" (
	"mik_id" BIGINT NOT NULL,
	"mst_kat_emr_mkemr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_isian_mis_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mik_nourut" BIGINT NULL DEFAULT NULL,
	"mik_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"mik_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"mik_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mik_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mik_userupdate" BIGINT NULL DEFAULT NULL,
	"mik_is_disabled" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mik_disabled_entri" VARCHAR(256) NULL DEFAULT NULL::character varying,
	"mik_nullified_entri" VARCHAR(256) NULL DEFAULT NULL::character varying,
	"mik_no_group_gabung" BIGINT NULL DEFAULT NULL
);

-- Dumping data for table public.map_isian_kategori: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
