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

-- Dumping structure for table public.ref_jenis_ketenagakerjaan
CREATE TABLE IF NOT EXISTS "ref_jenis_ketenagakerjaan" (
	"rjktk_kode" VARCHAR(3) NOT NULL,
	"rjktk_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"rjktk_tipe" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rjktk_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rjktk_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rjktk_userupdate" BIGINT NULL DEFAULT NULL,
	"rjktk_parent" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mst_kat_pst_diklat_mkpd_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_kat_ketngkerja_rkatk_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"rjktk_is_profesi" CHAR(1) NOT NULL,
	"ref_kel_ppa_rkppa_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"rjktk_kel_ketenagakerjaan" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"ref_kel_ppa_rkppa_kode_lain" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"rjktk_mdui_jenis" CHAR(1) NULL DEFAULT NULL::bpchar,
	"rjktk_min_tingkat_pendidikan" BIGINT NULL DEFAULT NULL,
	"rjktk_jenis_remun" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("rjktk_kode")
);
CREATE INDEX IF NOT EXISTS "RJKTK_MKPD_KODE" ON "ref_jenis_ketenagakerjaan" ("mst_kat_pst_diklat_mkpd_kode");

-- Dumping data for table public.ref_jenis_ketenagakerjaan: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
