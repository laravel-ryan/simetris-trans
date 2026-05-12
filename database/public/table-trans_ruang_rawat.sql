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

-- Dumping structure for table public.trans_ruang_rawat
CREATE TABLE IF NOT EXISTS "trans_ruang_rawat" (
	"trrwt_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"trrwt_noreg" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"trrwt_nomr" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"trrwt_tgl_masuk" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_tgl_keluar" TIMESTAMP NULL DEFAULT NULL,
	"mst_ruang_msr_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_kmr_rwt_mkrwt_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_bed_rwt_mbrwt_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"trrwt_istitip" CHAR(1) NULL DEFAULT NULL::bpchar,
	"trrwt_nomr_gabung" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"ref_kls_rlks_kode_titip" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kelas_rkls_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trrwt_ket_batal" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"trrwt_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_userupdate" BIGINT NULL DEFAULT NULL,
	"trrwt_isbatal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"trrwt_dateinsert" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_userinsert" BIGINT NULL DEFAULT NULL,
	"trrwt_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_userbatal" BIGINT NULL DEFAULT NULL,
	"trrwt_nourut" BIGINT NULL DEFAULT NULL,
	"ref_alasan_rals_kode_mut" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trrwt_tgl_hitung" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_ket_mutasi" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"trans_rrwt_asal" BIGINT NULL DEFAULT NULL,
	"trrwt_isfinal_titip" CHAR(1) NOT NULL,
	"trrwt_ket_final_titip" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_prwt" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_plks" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trrwt_is_terima" CHAR(1) NOT NULL,
	"ref_jns_kmr_kemk_rjkk_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"trrwt_is_buka_billing" CHAR(1) NOT NULL,
	"trrwt_ket_buka_billing" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("trrwt_id"),
	CONSTRAINT "TRANS_RUANG_RAWAT_R01" FOREIGN KEY ("trans_rrwt_asal") REFERENCES "trans_ruang_rawat" ("trrwt_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_RUANG_RAWAT_REF_KELAS_FK" FOREIGN KEY ("ref_kelas_rkls_kode") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_RUANG_RWT_MST_KMR_RWT_FK" FOREIGN KEY ("mst_kmr_rwt_mkrwt_kode") REFERENCES "mst_kamar_rawat" ("mkrwt_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_RUANG_RWT_MST_RUANG_FK" FOREIGN KEY ("mst_ruang_msr_kode") REFERENCES "mst_ruang" ("msr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_RUANG_RWT_MST_SMF_FK" FOREIGN KEY ("mst_smf_msmf_kode") REFERENCES "mst_smf" ("msmf_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_RUANG_RWT_REF_ALASAN_FK" FOREIGN KEY ("ref_alasan_rals_kode_mut") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_RUANG_RWT_REF_KELAS_FK" FOREIGN KEY ("ref_kls_rlks_kode_titip") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TRRWT_TKPAS_ID" ON "trans_ruang_rawat" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX "TRRWT_TRRWT_ID" ON "trans_ruang_rawat" ("trans_rrwt_asal");
CREATE INDEX "MKRWT_IDX" ON "trans_ruang_rawat" ("mst_kmr_rwt_mkrwt_kode");
CREATE INDEX "TRRWT_MBRWT_KODE" ON "trans_ruang_rawat" ("mst_bed_rwt_mbrwt_kode");
CREATE INDEX "TRRWT_MPG_KODE" ON "trans_ruang_rawat" ("mst_pegawai_mpg_kode");
CREATE INDEX "TRRWT_MPG_KODE_PLKS" ON "trans_ruang_rawat" ("mst_pegawai_mpg_kode_plks");
CREATE INDEX "TRRWT_MPG_KODE_PRWT" ON "trans_ruang_rawat" ("mst_pegawai_mpg_kode_prwt");
CREATE INDEX "TRRWT_MSMF_KODE" ON "trans_ruang_rawat" ("mst_smf_msmf_kode");
CREATE INDEX "TRRWT_MSR_KODE" ON "trans_ruang_rawat" ("mst_ruang_msr_kode");
CREATE INDEX "TRRWT_NOMR" ON "trans_ruang_rawat" ("trrwt_nomr");
CREATE INDEX "TRRWT_NOREG_IDX" ON "trans_ruang_rawat" ("trrwt_noreg");
CREATE INDEX "TRRWT_RALS_KODE" ON "trans_ruang_rawat" ("ref_alasan_rals_kode");
CREATE INDEX "TRRWT_RALS_KODE2" ON "trans_ruang_rawat" ("ref_alasan_rals_kode_mut");
CREATE INDEX "TRRWT_RKLS_KODE1" ON "trans_ruang_rawat" ("ref_kls_rlks_kode_titip");
CREATE INDEX "TRRWT_RKLS_KODE2" ON "trans_ruang_rawat" ("ref_kelas_rkls_kode");
CREATE INDEX "TRRWT_TGL_KELUAR" ON "trans_ruang_rawat" ("trrwt_tgl_keluar");
CREATE INDEX "TRRWT_TGL_MASUK" ON "trans_ruang_rawat" ("trrwt_tgl_masuk");

-- Dumping data for table public.trans_ruang_rawat: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
