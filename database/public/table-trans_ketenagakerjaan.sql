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

-- Dumping structure for table public.trans_ketenagakerjaan
CREATE TABLE IF NOT EXISTS "trans_ketenagakerjaan" (
	"tktk_id" BIGINT NOT NULL,
	"mst_peg_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_jns_tngkrj_rjktk_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tktk_no_sk" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tktk_tgl_sk" TIMESTAMP NULL DEFAULT NULL,
	"tktk_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tktk_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tktk_userupdate" BIGINT NULL DEFAULT NULL,
	"tktk_gelar_depan" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tktk_gelar_belakang" VARCHAR(70) NULL DEFAULT NULL::character varying,
	"ref_jns_kons_rjkons_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tktk_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"tktk_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"tktk_file" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tktk_kewenangan_klinis" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"ref_spesialis_rpps_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_sub_smf_mssmf_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tktk_no_surat_verif" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tktk_file_verif" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tktk_isverif_data_sdm" CHAR(1) NOT NULL,
	"tktk_tgl_verif_data" TIMESTAMP NULL DEFAULT NULL,
	"tktk_no_kompetensi" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tktk_file_kewenangan_klinis" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ref_pendidikan_rpe_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tktk_file_kredensial" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tktk_tgl_surat_verif" TIMESTAMP NULL DEFAULT NULL,
	"tktk_maknd_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mst_kfk_mkfk_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_lvl_pk_perawat_rlpkp_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tktk_is_input_sk" CHAR(1) NOT NULL,
	"tktk_is_hitung_remun" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("tktk_id")
);
CREATE INDEX IF NOT EXISTS "TKTK_MPG_KODE" ON "trans_ketenagakerjaan" ("mst_peg_mpg_kode");
CREATE INDEX "TKTK_RJKONS_KODE" ON "trans_ketenagakerjaan" ("ref_jns_kons_rjkons_kode");
CREATE INDEX "TKTK_RJKTK_KODE" ON "trans_ketenagakerjaan" ("ref_jns_tngkrj_rjktk_kode");

-- Dumping data for table public.trans_ketenagakerjaan: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
