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

-- Dumping structure for table public.mst_kategori_emr
CREATE TABLE IF NOT EXISTS "mst_kategori_emr" (
	"mkemr_kode" VARCHAR(5) NOT NULL,
	"mst_tab_utm_mtu_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mkemr_label" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mkemr_parent" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mkemr_tingkat" BIGINT NULL DEFAULT NULL,
	"mkemr_nourut" BIGINT NULL DEFAULT NULL,
	"mkemr_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkemr_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mkemr_userupdate" BIGINT NULL DEFAULT NULL,
	"mkemr_gender" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkemr_jns_usia" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"mkemr_catatan" VARCHAR(256) NULL DEFAULT NULL::character varying,
	"mkemr_form_template" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkemr_nama_file" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mkemr_is_input_berulang" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_smf_msmf_kode" VARCHAR(100) NULL DEFAULT NULL::character varying
);

-- Dumping data for table public.mst_kategori_emr: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
