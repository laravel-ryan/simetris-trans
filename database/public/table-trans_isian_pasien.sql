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

-- Dumping structure for table public.trans_isian_pasien
CREATE TABLE IF NOT EXISTS "trans_isian_pasien" (
	"tip_id" BIGINT NOT NULL,
	"trans_kunj_pas_tkpas_id" BIGINT NULL DEFAULT NULL,
	"tip_noreg" VARCHAR(21) NULL DEFAULT NULL::character varying,
	"tip_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tip_tgl" TIMESTAMP NULL DEFAULT NULL,
	"mst_tab_utm_mtu_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_kat_emr_mkemr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_isian_mis_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tip_value" VARCHAR(1500) NULL DEFAULT NULL::character varying,
	"tip_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tip_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_wkt_priksa_rwk_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tip_tgl_waktu_priksa" TIMESTAMP NULL DEFAULT NULL,
	"tip_urutan_isian" BIGINT NULL DEFAULT NULL,
	"tip_no_group_gabung" BIGINT NULL DEFAULT NULL,
	"tip_seq_kategori" BIGINT NULL DEFAULT NULL,
	"tip_text" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"trans_emr_pas_tepas_id" BIGINT NULL DEFAULT NULL,
	"tip_nama_tabel" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tip_id_tabel" BIGINT NULL DEFAULT NULL,
	"trans_req_donor_darah_trdd_id" CHAR(32) NULL DEFAULT NULL::bpchar
);

-- Dumping data for table public.trans_isian_pasien: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
