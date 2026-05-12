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

-- Dumping structure for table public.mst_kamar_rawat
CREATE TABLE IF NOT EXISTS "mst_kamar_rawat" (
	"mkrwt_kode" VARCHAR(10) NOT NULL,
	"mkrwt_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mkrwt_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkrwt_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mkrwt_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_kelas_rlks_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_ruang_msr_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_status_inaktif_rsin_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mkrwt_gender" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkrwt_jml_bed" BIGINT NULL DEFAULT NULL,
	"ref_kelas_rlks_kode_lain" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mkrwt_usia" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"mkrwt_ket_kamar" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_smf_msmf_kode" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ref_cr_byr_rcb_kode_kls_lain" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mkrwt_is_infeksius" CHAR(1) NOT NULL,
	"ref_fungsi_ruang_rfr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mkrwt_is_airbone" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkrwt_is_tekanan_negatif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkrwt_is_ada_ventilator" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkrwt_fasilitas_kamar" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mkrwt_file_photo" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"ref_jns_kmr_kemk_rjkk_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"mkrwt_kelompok_jasa" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mkrwt_id_ihs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mkrwt_is_bedah_jantung" CHAR(1) NOT NULL,
	"mkrwt_is_endoskopi" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("mkrwt_kode"),
	CONSTRAINT "MST_KAMAR_RAWAT_REF_KELAS_FK" FOREIGN KEY ("ref_kelas_rlks_kode") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_RUANG_MRS_KODE_FK" FOREIGN KEY ("mst_ruang_msr_kode") REFERENCES "mst_ruang" ("msr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "MKRWT_MSMF_KODE" ON "mst_kamar_rawat" ("mst_smf_msmf_kode");
CREATE INDEX "MST_KAMAR_RAWAT_IDX1" ON "mst_kamar_rawat" ("ref_kelas_rlks_kode");
CREATE INDEX "MST_KAMAR_RAWAT_IDX2" ON "mst_kamar_rawat" ("ref_status_inaktif_rsin_kode");

-- Dumping data for table public.mst_kamar_rawat: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
