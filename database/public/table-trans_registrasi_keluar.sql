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

-- Dumping structure for table public.trans_registrasi_keluar
CREATE TABLE IF NOT EXISTS "trans_registrasi_keluar" (
	"tregkel_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tregkel_noreg" VARCHAR(21) NOT NULL,
	"tregkel_nomr" VARCHAR(15) NOT NULL,
	"tregkel_tgljam_keluar" TIMESTAMP NULL DEFAULT NULL,
	"ref_cara_keluar_rck_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_keadaan_keluar_rkk_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tregkel_is_meninggal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tregkel_tgljam_meninggal" TIMESTAMP NULL DEFAULT NULL,
	"ref_sebab_meninggal_rsm_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_jenis_diagnosa_rjdiag_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tregkel_diagnosa" VARCHAR(1024) NULL DEFAULT NULL::character varying,
	"mst_icd10code_micd10_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tregkel_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tregkel_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_ppkrs_mppkrs_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tregkel_ket_diag" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tregkel_nama_ppk" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_unit_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tregkel_ket_keluar" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tregkel_is_batch" CHAR(1) NOT NULL,
	"tregkel_alasan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tregkel_is_jadwal_penunjang" CHAR(1) NOT NULL,
	"tregkel_status_kunj_berikutnya" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tregkel_no_surat_kematian" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tregkel_ket_pulang" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ref_alasan_rals_kode_pulang" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tregkel_poli_tujuan" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tregkel_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tregkel_userinsert" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tregkel_id"),
	UNIQUE ("tregkel_noreg"),
	UNIQUE ("trans_kunj_pasien_tkpas_id"),
	CONSTRAINT "TRANS_REGISTRASI_KELUAR_R10" FOREIGN KEY ("ref_alasan_rals_kode_pulang") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "REGKEL_NOMR_IDX" ON "trans_registrasi_keluar" ("tregkel_nomr");
CREATE INDEX "TREGKEL_MICD10_KODE" ON "trans_registrasi_keluar" ("mst_icd10code_micd10_kode");
CREATE INDEX "TREGKEL_MINS_KODE" ON "trans_registrasi_keluar" ("mst_unit_instalasi_mins_kode");
CREATE INDEX "TREGKEL_MPG_KODE" ON "trans_registrasi_keluar" ("mst_pegawai_mpg_kode");
CREATE INDEX "TREGKEL_MPPKRS_KODE" ON "trans_registrasi_keluar" ("mst_ppkrs_mppkrs_kode");
CREATE INDEX "TREGKEL_RCK_KODE" ON "trans_registrasi_keluar" ("ref_cara_keluar_rck_kode");
CREATE INDEX "TREGKEL_RJDIAG_KODE" ON "trans_registrasi_keluar" ("ref_jenis_diagnosa_rjdiag_kode");
CREATE INDEX "TREGKEL_RKK_KODE" ON "trans_registrasi_keluar" ("ref_keadaan_keluar_rkk_kode");
CREATE INDEX "TREGKEL_RSM_KODE" ON "trans_registrasi_keluar" ("ref_sebab_meninggal_rsm_kode");
CREATE INDEX "TREGKEL_TGLJAM_KELUAR" ON "trans_registrasi_keluar" ("tregkel_tgljam_keluar");

-- Dumping data for table public.trans_registrasi_keluar: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
