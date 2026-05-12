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

-- Dumping structure for table public.det_trans_transfusi_uptd
CREATE TABLE IF NOT EXISTS "det_trans_transfusi_uptd" (
	"dttu_id" BIGINT NOT NULL,
	"trans_transfusi_uptd_ttu_id" BIGINT NOT NULL,
	"dttu_tgl_jam_diterima" TIMESTAMP NOT NULL,
	"dttu_pre_transfusi_ke" BIGINT NOT NULL,
	"det_tr_labu_drh_dtlabudrh_id" BIGINT NOT NULL,
	"dttu_pasca_transfusi_ke" BIGINT NULL DEFAULT NULL,
	"dttu_is_alergi_sebelumnya" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dttu_is_sesuai_instruksi_dr" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dttu_is_label_sesuai" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dttu_is_golongan_darah_sesuai" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dttu_is_volume_darah_sesuai" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dttu_is_kantong_utuh" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dttu_is_darah_tidak_expired" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dttu_status_kantong" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dttu_ket_status" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_1" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_2" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"dttu_insertdate" TIMESTAMP NOT NULL,
	"dttu_userinsert" BIGINT NOT NULL,
	"dttu_lastupdate" TIMESTAMP NOT NULL,
	"dttu_userupdate" BIGINT NOT NULL,
	"mst_peg_resident_mpres_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"dttu_is_batal" CHAR(1) NOT NULL,
	"dttu_tgl_batal" TIMESTAMP NULL DEFAULT NULL,
	"dttu_userbatal" BIGINT NULL DEFAULT NULL,
	"dttu_alasan_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("dttu_id"),
	CONSTRAINT "DET_TRANS_TRANSFUSI_UPTD_R01" FOREIGN KEY ("trans_transfusi_uptd_ttu_id") REFERENCES "trans_transfusi_uptd" ("ttu_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "DTTU_TTU_ID" ON "det_trans_transfusi_uptd" ("trans_transfusi_uptd_ttu_id");
CREATE INDEX "DTTU_DTLABUDRH_ID" ON "det_trans_transfusi_uptd" ("det_tr_labu_drh_dtlabudrh_id");
CREATE INDEX "DTTU_MPG_KODE_1" ON "det_trans_transfusi_uptd" ("mst_pegawai_mpg_kode_1");
CREATE INDEX "DTTU_MPG_KODE_2" ON "det_trans_transfusi_uptd" ("mst_pegawai_mpg_kode_2");

-- Dumping data for table public.det_trans_transfusi_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
