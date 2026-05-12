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

-- Dumping structure for table public.det_trans_konfirm_darah
CREATE TABLE IF NOT EXISTS "det_trans_konfirm_darah" (
	"dtkd_id" BIGINT NOT NULL,
	"tr_konfirm_darah_tkda_id" BIGINT NOT NULL,
	"dtkd_kode_labu" VARCHAR(30) NOT NULL,
	"dtkd_antia" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_antib" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_antid" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_rhctrl" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_cella1" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_cellb" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_s1" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_s2" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_kesimpulan_ref_goldar" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"dtkd_kesimpulan_rhesus" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkd_kesimpulan_antibodi" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkd_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"dtkd_userinsert" BIGINT NULL DEFAULT NULL,
	"dtkd_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"dtkd_userupdate" BIGINT NULL DEFAULT NULL,
	"dtkd_is_batal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkd_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtkd_userbatal" BIGINT NULL DEFAULT NULL,
	"tr_sampl_pas_labu_drh_tspld_id" BIGINT NULL DEFAULT NULL,
	"dtkd_s3" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_anti_c_kecil" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_anti_c_besar" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_anti_e_kecil" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_anti_e_besar" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkd_anti_k" VARCHAR(2) NULL DEFAULT NULL::character varying
);

-- Dumping data for table public.det_trans_konfirm_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
