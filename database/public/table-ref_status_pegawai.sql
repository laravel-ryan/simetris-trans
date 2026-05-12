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

-- Dumping structure for table public.ref_status_pegawai
CREATE TABLE IF NOT EXISTS "ref_status_pegawai" (
	"rjpg_kode" VARCHAR(5) NOT NULL,
	"rjpg_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rjpg_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rjpg_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rjpg_userupdate" BIGINT NULL DEFAULT NULL,
	"rspg_is_swadana_rs" CHAR(1) NOT NULL,
	"rspg_is_outsourching" CHAR(1) NOT NULL,
	"rspg_status_tunjangan_lp" CHAR(1) NOT NULL,
	"rspg_kode_lain" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"rspg_no_urut_tampil" BIGINT NULL DEFAULT NULL,
	"rspg_level" BIGINT NULL DEFAULT NULL,
	"mst_supplier_msupp_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("rjpg_kode")
);

-- Dumping data for table public.ref_status_pegawai: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
