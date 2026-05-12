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

-- Dumping structure for table public.det_tr_kirim_sample_uptd
CREATE TABLE IF NOT EXISTS "det_tr_kirim_sample_uptd" (
	"dtksu_id" BIGINT NOT NULL,
	"tr_krm_labu_drh_uptd_tkldu_id" BIGINT NOT NULL,
	"dtksu_kode_sample" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"dtksu_sample_edta" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtksu_volume_sample" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtksu_jumlah_sample" BIGINT NOT NULL,
	"dtksu_lokasi_kirim" VARCHAR(1) NOT NULL,
	"dtksu_status_penerimaan" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_terima" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"dtksu_tgl_terima" TIMESTAMP NULL DEFAULT NULL,
	"dtksu_isbatal" CHAR(1) NOT NULL,
	"dtksu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"dtksu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtksu_userbatal" BIGINT NULL DEFAULT NULL,
	"dtksu_insertdate" TIMESTAMP NOT NULL,
	"dtksu_userinsert" BIGINT NOT NULL,
	"dtksu_lastupdate" TIMESTAMP NOT NULL,
	"dtksu_userupdate" BIGINT NOT NULL,
	"tr_trm_labu_drh_uptd_ttldu_id" BIGINT NULL DEFAULT NULL,
	"ref_lok_proses_uptd_rlpu_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"dtksu_kondisi_sample_terima" CHAR(1) NULL DEFAULT NULL::bpchar,
	"dtksu_ket_sample_terima" VARCHAR(100) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("dtksu_id"),
	CONSTRAINT "DET_TR_KIRIM_SAMPLE_UPTD_R01" FOREIGN KEY ("tr_krm_labu_drh_uptd_tkldu_id") REFERENCES "trans_kirim_labu_darah_uptd" ("tkldu_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_KIRIM_SAMPLE_UPTD_R03" FOREIGN KEY ("tr_trm_labu_drh_uptd_ttldu_id") REFERENCES "trans_terima_labu_darah_uptd" ("ttldu_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "DET_TR_KIRIM_SAMPLE_UPTD_R04" FOREIGN KEY ("ref_lok_proses_uptd_rlpu_kode") REFERENCES "ref_lokasi_proses_uptd" ("rlpu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "DTKSU_TKLDU_ID" ON "det_tr_kirim_sample_uptd" ("tr_krm_labu_drh_uptd_tkldu_id");

-- Dumping data for table public.det_tr_kirim_sample_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
