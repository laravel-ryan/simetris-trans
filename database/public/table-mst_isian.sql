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

-- Dumping structure for table public.mst_isian
CREATE TABLE IF NOT EXISTS "mst_isian" (
	"mis_kode" VARCHAR(5) NOT NULL,
	"mis_label" VARCHAR(500) NULL DEFAULT NULL::character varying,
	"mis_tipe_isian" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"mis_allow_null" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mis_is_ref" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mis_tabel_ref" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mis_parent" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mis_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mis_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mis_userupdate" BIGINT NULL DEFAULT NULL,
	"mis_prefix_ref" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mis_is_per_waktu_pmrks" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mis_bentuk_isian" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mis_jenis_isian" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mis_jns_input" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mis_formula" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mis_tabel_ref_parent" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mis_field_parent" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mis_parent_link" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mis_status_link_cari" CHAR(1) NOT NULL,
	"mis_formula_link_cari" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mis_width_level" BIGINT NOT NULL
);

-- Dumping data for table public.mst_isian: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
