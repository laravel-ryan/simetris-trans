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

-- Dumping structure for table public.trans_labu_darah
CREATE TABLE IF NOT EXISTS "trans_labu_darah" (
	"tlabudrh_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tlabudrh_noreg" VARCHAR(21) NULL DEFAULT NULL::character varying,
	"tlabudrh_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mst_unit_instalasi_mins_kode" VARCHAR(6) NULL DEFAULT NULL::character varying,
	"trans_ruang_rawat_trrwt_id" BIGINT NULL DEFAULT NULL,
	"tlabudrh_tgl_req" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_no" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"ref_goldar_rgd_kode" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tlabudrh_rhesus" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tlabudrh_pengambil" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"tlabudrh_isbatal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tlabudrh_ket_batal" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"tlabudrh_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_produk_mpro_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tlabudrh_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_userinsert" BIGINT NULL DEFAULT NULL,
	"tlabudrh_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_userbatal" BIGINT NULL DEFAULT NULL,
	"tlabudrh_tppas_id" BIGINT NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tlabudrh_tgl_pakai" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_is_pasien_rs" CHAR(1) NOT NULL,
	"mst_penrm_donor_mpdu_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tlabudrh_jumlah_permintaan" BIGINT NULL DEFAULT NULL,
	"tlabudrh_status_verif" CHAR(1) NOT NULL,
	"tlabudrh_no_lot" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tlabudrh_keterangan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tlabudrh_is_komponen" CHAR(1) NOT NULL,
	"mst_icd10cd_micd10_kd" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tlabudrh_ket_diag" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tlabudrh_no_wo" BIGINT NULL DEFAULT NULL,
	"tlabudrh_is_wash" CHAR(1) NOT NULL,
	"mst_peg_res_mpres_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tlabudrh_nama_peminta" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"trans_kunj_pas_tkpas_id_pakai" BIGINT NULL DEFAULT NULL,
	"tlabudrh_noreg_pakai" VARCHAR(21) NULL DEFAULT NULL::character varying,
	"tlabudrh_tppas_id_pakai" BIGINT NULL DEFAULT NULL,
	"tlabudrh_keterangan_uptd" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ref_jns_indik_transf_rjit_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tlabudrh_jns_satuan_kantong" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tlabudrh_volume_kantong" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"ref_goldar_rgd_kode_konf" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tlabudrh_rhesus_konf" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tlabudrh_is_cito" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tlabudrh_jenis_pemeriksaan_drh" CHAR(1) NULL DEFAULT NULL::bpchar,
	"trans_emr_rencana_tind_tert_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tlabudrh_id"),
	CONSTRAINT "TLABUDRH_MST_PRODUK_FK" FOREIGN KEY ("mst_produk_mpro_kode") REFERENCES "mst_produk" ("mpro_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_LABU_DARAH_R01" FOREIGN KEY ("mst_penrm_donor_mpdu_kode") REFERENCES "mst_penerima_donor_uptd" ("mpdu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_LABU_DARAH_R13" FOREIGN KEY ("trans_kunj_pas_tkpas_id_pakai") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_LABU_DARAH_R14" FOREIGN KEY ("tlabudrh_tppas_id_pakai") REFERENCES "trans_pelayanan_pasien" ("tppas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_LABU_DARAH_R15" FOREIGN KEY ("ref_jns_indik_transf_rjit_kode") REFERENCES "ref_jenis_indikasi_transfusi" ("rjit_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_LABU_DARAH_R16" FOREIGN KEY ("ref_goldar_rgd_kode_konf") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRN_LB_DRH_MST_UNT_INST_FK" FOREIGN KEY ("mst_unit_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRN_LB_DRH_RF_ALSN_FK" FOREIGN KEY ("ref_alasan_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRN_LB_DRH_RF_GLDR_FK" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRN_LB_DRH_TRN_RNG_RWT_FK" FOREIGN KEY ("trans_ruang_rawat_trrwt_id") REFERENCES "trans_ruang_rawat" ("trrwt_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TR_LB_DR_TPPAS_ID_FK" FOREIGN KEY ("tlabudrh_tppas_id") REFERENCES "trans_pelayanan_pasien" ("tppas_id") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "TLABUDRH_MINS_KODE" ON "trans_labu_darah" ("mst_unit_instalasi_mins_kode");
CREATE INDEX "TLABUDRH_MPDU_KODE" ON "trans_labu_darah" ("mst_penrm_donor_mpdu_kode");
CREATE INDEX "TLABUDRH_MPG_KODE" ON "trans_labu_darah" ("mst_pegawai_mpg_kode");
CREATE INDEX "TLABUDRH_MPRES_KODE" ON "trans_labu_darah" ("mst_peg_res_mpres_kode");
CREATE INDEX "TLABUDRH_MPRO_KODE" ON "trans_labu_darah" ("mst_produk_mpro_kode");
CREATE INDEX "TLABUDRH_NOMR" ON "trans_labu_darah" ("tlabudrh_nomr");
CREATE INDEX "TLABUDRH_NOREG" ON "trans_labu_darah" ("tlabudrh_noreg");
CREATE INDEX "TLABUDRH_RALS_KODE" ON "trans_labu_darah" ("ref_alasan_rals_kode");
CREATE INDEX "TLABUDRH_RGD_KODE" ON "trans_labu_darah" ("ref_goldar_rgd_kode");
CREATE INDEX "TLABUDRH_TKPAS_ID" ON "trans_labu_darah" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX "TPPASID_LABUDRH_IDX" ON "trans_labu_darah" ("tlabudrh_tppas_id");
CREATE INDEX "TLABUDRH_TKPAS_ID_PAKAI" ON "trans_labu_darah" ("trans_kunj_pas_tkpas_id_pakai");
CREATE INDEX "TLABUDRH_TPPAS_ID_PAKAI" ON "trans_labu_darah" ("tlabudrh_tppas_id_pakai");
CREATE INDEX "TLABUDRH_TRRWT_ID" ON "trans_labu_darah" ("trans_ruang_rawat_trrwt_id");

-- Dumping data for table public.trans_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
