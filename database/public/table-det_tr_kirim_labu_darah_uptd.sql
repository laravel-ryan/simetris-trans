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

-- Dumping structure for table public.det_tr_kirim_labu_darah_uptd
CREATE TABLE IF NOT EXISTS "det_tr_kirim_labu_darah_uptd" (
	"dtkldu_id" BIGINT NOT NULL,
	"tr_krm_labu_drh_uptd_tkldu_id" BIGINT NOT NULL,
	"mst_barang_mb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"dtkldu_kode_labu" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"dtkldu_kode_fisik" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"dtkldu_rhesus" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"ref_volume_labu_drh_rvlb_kd" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"ref_jns_kant_uptd_rjku_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"dtkldu_kondisi_kemasan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkldu_suhu_kemasan" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"dtkldu_lokasi_kirim" VARCHAR(1) NULL DEFAULT NULL::character varying,
	"dtkldu_status_penerimaan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_pegawai_mpg_kode_terima" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"dtkldu_tgl_terima" TIMESTAMP NULL DEFAULT NULL,
	"dtkldu_isbatal" CHAR(1) NOT NULL,
	"dtkldu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"dtkldu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtkldu_userbatal" BIGINT NULL DEFAULT NULL,
	"dtkldu_insertdate" TIMESTAMP NOT NULL,
	"dtkldu_userinsert" BIGINT NOT NULL,
	"dtkldu_lastupdate" TIMESTAMP NOT NULL,
	"dtkldu_userupdate" BIGINT NOT NULL,
	"tr_trm_labu_drh_uptd_ttldu_id" BIGINT NULL DEFAULT NULL,
	"ref_lok_proses_uptd_rlpu_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtkldu_kondisi_kemasan_terima" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkldu_suhu_kemasan_terima" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"dtkldu_isperiksa" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkldu_isreject" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkldu_ket_reject" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"dtkldu_volume_verif" BIGINT NULL DEFAULT NULL,
	"dtkldu_is_periksa_fisik" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkldu_jenis_release" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtkldu_ket_release" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"dtkldu_user_release" BIGINT NULL DEFAULT NULL,
	"dtkldu_user_cek" BIGINT NULL DEFAULT NULL,
	"dtkldu_user_mutu" BIGINT NULL DEFAULT NULL,
	"dtkldu_isverif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_alasan_rals_kode_release" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"dtkldu_user_dokter" BIGINT NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_dkt" VARCHAR(5) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("dtkldu_id"),
	CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R01" FOREIGN KEY ("tr_krm_labu_drh_uptd_tkldu_id") REFERENCES "trans_kirim_labu_darah_uptd" ("tkldu_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R02" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R04" FOREIGN KEY ("ref_volume_labu_drh_rvlb_kd") REFERENCES "ref_volume_labu_darah" ("rvlb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R05" FOREIGN KEY ("ref_jns_kant_uptd_rjku_kode") REFERENCES "ref_jenis_kantong_uptd" ("rjku_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R07" FOREIGN KEY ("tr_trm_labu_drh_uptd_ttldu_id") REFERENCES "trans_terima_labu_darah_uptd" ("ttldu_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R08" FOREIGN KEY ("ref_lok_proses_uptd_rlpu_kode") REFERENCES "ref_lokasi_proses_uptd" ("rlpu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "DTKLDU_TKLDU_ID" ON "det_tr_kirim_labu_darah_uptd" ("tr_krm_labu_drh_uptd_tkldu_id");

-- Dumping data for table public.det_tr_kirim_labu_darah_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
