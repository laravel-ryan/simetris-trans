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

-- Dumping structure for table public.trans_kunj_pasien
CREATE TABLE IF NOT EXISTS "trans_kunj_pasien" (
	"tkpas_id" BIGINT NOT NULL,
	"tkpas_noreg" VARCHAR(25) NOT NULL,
	"tkpas_nomr" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tkpas_tgl_reg" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_nourut_inst" BIGINT NULL DEFAULT NULL,
	"tkpas_rujuk_status" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_jenis_pelayanan_rjply_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_prosedur_masuk_rpm_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_cara_masuk_rcm_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_ppkrs_mppkrs_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_unit_instalasi_mins_kode" VARCHAR(6) NULL DEFAULT NULL::character varying,
	"tkpas_tgl_rujuk" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_smf_perujuk" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tkpas_noreg_asal" VARCHAR(21) NULL DEFAULT NULL::character varying,
	"tkpas_nosurat" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"tkpas_isdatang" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_isbatal" CHAR(1) NOT NULL,
	"tkpas_ismelahirkan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_unit_ins_mins_kode_perujuk" VARCHAR(6) NULL DEFAULT NULL::character varying,
	"ref_penyebab_sakit_rps_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_icd10code_micd10_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"map_pemeriksaan_produk_mppr_id" BIGINT NULL DEFAULT NULL,
	"ref_kelas_rkls_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trans_pic_irna_tpir_id" BIGINT NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tkpas_nama_dr" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"tkpas_mpg_kode_perujuk" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tkpas_micd10_kode_perujuk" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_alsn_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"rals_desc" VARCHAR(150) NULL DEFAULT NULL::character varying,
	"tkpas_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userinsert" BIGINT NULL DEFAULT NULL,
	"tkpas_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userbatal" BIGINT NULL DEFAULT NULL,
	"tkpas_id_utama" BIGINT NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tkpas_catatan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mst_div_ply_mdply_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tkpas_ppk_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tkpas_nourut_pas" BIGINT NULL DEFAULT NULL,
	"tkpas_is_sistem" CHAR(1) NOT NULL,
	"tkpas_is_privasi" CHAR(1) NOT NULL,
	"tkpas_nokunj_pas" BIGINT NULL DEFAULT NULL,
	"tkpas_tgl_kejadian" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_lokasi_kejadian" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tkpas_no_va" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tkpas_is_kirim_va" CHAR(1) NOT NULL,
	"tkpas_tgl_kirim_va" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_no_antrian" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tkpas_tgl_antrian" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_status_no_urut_inst" CHAR(1) NOT NULL,
	"tkpas_is_pro_opname" CHAR(1) NOT NULL,
	"tkpas_jam_datang" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_urut_sampel" BIGINT NULL DEFAULT NULL,
	"tkpas_no_urut_dokter" BIGINT NULL DEFAULT NULL,
	"tkpas_is_diluar_kuota" CHAR(1) NOT NULL,
	"tkpas_status_general_consent" CHAR(1) NOT NULL,
	"tkpas_isbatal_periksa" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_no_urut_supervisi" BIGINT NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_spv" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tkpas_status_verif_ply" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_tgl_verif_ply" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userverif_ply" BIGINT NULL DEFAULT NULL,
	"mst_peg_mpg_kode_presensi" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tkpas_tgl_presensi" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_is_fast_track" CHAR(1) NOT NULL,
	"tkpas_is_anjungan" CHAR(1) NOT NULL,
	"tkpas_nosurat_internal" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"ref_prog_ungg_rs_rpurs_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tkpas_status_privasi" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tkpas_is_prb" CHAR(1) NOT NULL,
	"tkpas_is_dilayani" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_tgl_dilayani" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_ip_address" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tkpas_is_pasien_privileges" CHAR(1) NOT NULL,
	"tkpas_no_urut_divisi" BIGINT NULL DEFAULT NULL,
	"tkpas_is_final_bisa_pelunasan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_tgl_final_pelunasan" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userverif_final_lunas" BIGINT NULL DEFAULT NULL,
	"tkpas_is_penguncian_pasien" CHAR(1) NOT NULL,
	"tkpas_kode_booking" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"tkpas_is_dokumen_datang" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_jam_dokumen_datang" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_user_dokumen_datang" BIGINT NULL DEFAULT NULL,
	"tkpas_id_ihs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tkpas_is_final_coding" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_tgl_final_coding" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_user_final_coding" BIGINT NULL DEFAULT NULL,
	"tkpas_is_batal_final_coding" CHAR(1) NOT NULL,
	"tkpas_tgl_batal_final_coding" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_user_batal_final_coding" BIGINT NULL DEFAULT NULL,
	"tkpas_is_finger" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_prosedur_stemi_igd" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_prosedur_stemi_igd_mulai" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_prosedur_stemi_igd_stop" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_is_pasien_paket_tind" CHAR(1) NOT NULL,
	"mst_paket_tind_rs_mptrs_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mst_pkt_tind_rs_mptrs_kd_ubah" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tkpas_user_ubah_paket" BIGINT NULL DEFAULT NULL,
	"tkpas_tgl_ubah_paket" TIMESTAMP NULL DEFAULT NULL,
	"map_pkt_tind_rs_mptrcb_id" CHAR(32) NULL DEFAULT NULL::bpchar,
	"map_pkt_tind_rs_mptrcb_id_ubah" CHAR(32) NULL DEFAULT NULL::bpchar,
	"tkpas_nosurat_kontrol" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"tkpas_status_tuj_registrasi" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkpas_shift" BIGINT NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tkpas_id"),
	UNIQUE ("tkpas_noreg"),
	CONSTRAINT "REF_ALASAN_FK" FOREIGN KEY ("ref_alsn_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_KUNJ_PASIEN_MST_SMF_FK" FOREIGN KEY ("mst_smf_msmf_kode") REFERENCES "mst_smf" ("msmf_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_KUNJ_PASIEN_R02" FOREIGN KEY ("tkpas_id_utama") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_KUNJ_PASIEN_R04" FOREIGN KEY ("tkpas_smf_perujuk") REFERENCES "mst_smf" ("msmf_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_KUNJ_PS_MST_UN_INS_FK" FOREIGN KEY ("mst_unit_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_KUNJ_PS_MST_UN_INS_FKV2" FOREIGN KEY ("mst_unit_ins_mins_kode_perujuk") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "TRANS_KUNJ_PS_REF_KELAS_FK" FOREIGN KEY ("ref_kelas_rkls_kode") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "MAP_PEMERIKSAAN_PRODUK_MPPR_ID" ON "trans_kunj_pasien" ("map_pemeriksaan_produk_mppr_id");
CREATE INDEX "TKPAS_TKPAS_ID_UTAMA" ON "trans_kunj_pasien" ("tkpas_id_utama");
CREATE INDEX "MST_SMF_KODE" ON "trans_kunj_pasien" ("mst_smf_msmf_kode");
CREATE INDEX "NOMR_IDX" ON "trans_kunj_pasien" ("tkpas_nomr");
CREATE INDEX "TKPAS_ISBATALIDX" ON "trans_kunj_pasien" ("tkpas_isbatal");
CREATE INDEX "TKPAS_KDBOOK" ON "trans_kunj_pasien" ("tkpas_kode_booking");
CREATE INDEX "TKPAS_MDPLY_KODE" ON "trans_kunj_pasien" ("mst_div_ply_mdply_kode");
CREATE INDEX "TKPAS_MICD10_KODE" ON "trans_kunj_pasien" ("mst_icd10code_micd10_kode");
CREATE INDEX "TKPAS_MICD10_KODE2" ON "trans_kunj_pasien" ("tkpas_micd10_kode_perujuk");
CREATE INDEX "TKPAS_MINS_KODE1" ON "trans_kunj_pasien" ("mst_unit_instalasi_mins_kode");
CREATE INDEX "TKPAS_MINS_KODE2" ON "trans_kunj_pasien" ("mst_unit_ins_mins_kode_perujuk");
CREATE INDEX "TKPAS_MPG_KODE1" ON "trans_kunj_pasien" ("mst_pegawai_mpg_kode");
CREATE INDEX "TKPAS_MPG_KODE2" ON "trans_kunj_pasien" ("tkpas_mpg_kode_perujuk");
CREATE INDEX "TKPAS_MPPKRS_KODE" ON "trans_kunj_pasien" ("mst_ppkrs_mppkrs_kode");
CREATE INDEX "TKPAS_NOREG_ASAL_IDX" ON "trans_kunj_pasien" ("tkpas_noreg_asal");
CREATE INDEX "TKPAS_NOSURAT_IDX" ON "trans_kunj_pasien" ("tkpas_nosurat");
CREATE INDEX "TKPAS_RCM_KODE" ON "trans_kunj_pasien" ("ref_cara_masuk_rcm_kode");
CREATE INDEX "TKPAS_RJPLY_KODE" ON "trans_kunj_pasien" ("ref_jenis_pelayanan_rjply_kode");
CREATE INDEX "TKPAS_RKLS_KODE" ON "trans_kunj_pasien" ("ref_kelas_rkls_kode");
CREATE INDEX "TKPAS_RPM_KODE" ON "trans_kunj_pasien" ("ref_prosedur_masuk_rpm_kode");
CREATE INDEX "TKPAS_SMF_KODE" ON "trans_kunj_pasien" ("tkpas_smf_perujuk");
CREATE INDEX "TKPAS_TGL_REG" ON "trans_kunj_pasien" ("tkpas_tgl_reg");

-- Dumping data for table public.trans_kunj_pasien: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
