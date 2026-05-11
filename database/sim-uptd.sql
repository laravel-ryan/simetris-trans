-- --------------------------------------------------------
-- Host:                         10.100.254.58
-- Server version:               PostgreSQL 17.4 on x86_64-pc-linux-gnu, compiled by gcc (GCC) 11.5.0 20240719 (Red Hat 11.5.0-5), 64-bit
-- Server OS:                    
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------


-- Dumping structure for table public.cache

CREATE TABLE IF NOT EXISTS "cache" (
	"key" INTEGER NOT NULL,
	"value" TEXT NULL DEFAULT NULL,
	"expiration" INTEGER NULL DEFAULT NULL,
	PRIMARY KEY ("key")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ci_sessions7
CREATE TABLE IF NOT EXISTS "ci_sessions7" (
	"id" VARCHAR(128) NOT NULL,
	"ip_address" VARCHAR(45) NOT NULL,
	"timestamp" INTEGER NOT NULL DEFAULT '0',
	"data" TEXT NOT NULL,
	"uname" VARCHAR(100) NULL DEFAULT NULL,
	"user_agent" VARCHAR(255) NULL DEFAULT NULL,
	PRIMARY KEY ("id")
);
CREATE INDEX IF NOT EXISTS "ci_sessions_timestamp" ON "ci_sessions7" ("timestamp");
CREATE UNIQUE INDEX IF NOT EXISTS "uk_ci_sessions7_id" ON "ci_sessions7" ("id");

-- Data exporting was unselected.

-- Dumping structure for table public.det_mst_kantong_labu_darah
CREATE TABLE IF NOT EXISTS "det_mst_kantong_labu_darah" (
	"dmkld_kode" VARCHAR(5) NOT NULL,
	"mst_kant_labu_darah_mkld_kd" VARCHAR(5) NOT NULL,
	"dmkld_no_lot" VARCHAR(100) NOT NULL,
	"dmkld_tgl_ed" TIMESTAMP NOT NULL,
	"dmkld_is_aktif" CHAR(1) NOT NULL,
	"dmkld_insertdate" TIMESTAMP NOT NULL,
	"dmkld_userinsert" BIGINT NOT NULL,
	"dmkld_lastupdate" TIMESTAMP NOT NULL,
	"dmkld_userupdate" BIGINT NOT NULL,
	"dmkld_is_batal" CHAR(1) NOT NULL,
	"dmkld_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"dmkld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dmkld_userbatal" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("dmkld_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.det_trans_dist_labu_darah_ekst
CREATE TABLE IF NOT EXISTS "det_trans_dist_labu_darah_ekst" (
	"dtdlde_id" CHAR(32) NOT NULL,
	"tr_dist_labu_drh_ekst_tdlde_id" CHAR(32) NOT NULL,
	"tr_pnrm_labu_darah_tpld_id" BIGINT NOT NULL,
	"tr_krm_labu_drh_ekst_tklde_id" CHAR(32) NULL DEFAULT NULL,
	"dtdlde_kode_labu" VARCHAR(30) NOT NULL,
	"dtdlde_kode_fisik" VARCHAR(30) NULL DEFAULT NULL,
	"dtdlde_is_batal" CHAR(1) NOT NULL,
	"dtdlde_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"dtdlde_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtdlde_userbatal" BIGINT NULL DEFAULT NULL,
	"dtdlde_insertdate" TIMESTAMP NOT NULL,
	"dtdlde_userinsert" BIGINT NOT NULL,
	"dtdlde_lastupdate" TIMESTAMP NOT NULL,
	"dtdlde_userupdate" BIGINT NOT NULL,
	"dtdlde_is_verif" CHAR(1) NOT NULL,
	"dtdlde_tgl_verif" TIMESTAMP NULL DEFAULT NULL,
	"dtdlde_user_verif" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("dtdlde_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.det_trans_konfirm_darah
CREATE TABLE IF NOT EXISTS "det_trans_konfirm_darah" (
	"dtkd_id" BIGINT NOT NULL,
	"tr_konfirm_darah_tkda_id" BIGINT NOT NULL,
	"dtkd_kode_labu" VARCHAR(30) NOT NULL,
	"dtkd_antia" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_antib" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_antid" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_rhctrl" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_cella1" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_cellb" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_s1" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_s2" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_kesimpulan_ref_goldar" VARCHAR(3) NULL DEFAULT NULL,
	"dtkd_kesimpulan_rhesus" CHAR(1) NULL DEFAULT NULL,
	"dtkd_kesimpulan_antibodi" CHAR(1) NULL DEFAULT NULL,
	"dtkd_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"dtkd_userinsert" BIGINT NULL DEFAULT NULL,
	"dtkd_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"dtkd_userupdate" BIGINT NULL DEFAULT NULL,
	"dtkd_is_batal" CHAR(1) NULL DEFAULT NULL,
	"dtkd_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtkd_userbatal" BIGINT NULL DEFAULT NULL,
	"tr_sampl_pas_labu_drh_tspld_id" BIGINT NULL DEFAULT NULL,
	"dtkd_s3" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_anti_c_kecil" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_anti_c_besar" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_anti_e_kecil" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_anti_e_besar" VARCHAR(2) NULL DEFAULT NULL,
	"dtkd_anti_k" VARCHAR(2) NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.det_trans_labu_darah
CREATE TABLE IF NOT EXISTS "det_trans_labu_darah" (
	"dtlabudrh_id" BIGINT NOT NULL,
	"dtlabudrh_no_kantong" VARCHAR(25) NULL DEFAULT NULL,
	"dtlabudrh_is_retur" CHAR(1) NULL DEFAULT NULL,
	"dtlabudrh_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"dtlabudrh_userupdate" BIGINT NULL DEFAULT NULL,
	"trans_labu_darah_tlabudrh_id" BIGINT NULL DEFAULT NULL,
	"tr_dist_labu_drh_tdld_id" BIGINT NULL DEFAULT NULL,
	"dtlabudrh_tgl_retur" TIMESTAMP NULL DEFAULT NULL,
	"dtlabudrh_kode_labu" VARCHAR(30) NULL DEFAULT NULL,
	"trans_ply_pasien_tppas_id" BIGINT NULL DEFAULT NULL,
	"dtlabudrh_is_batal" CHAR(1) NOT NULL,
	"dtlabudrh_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtlabudrh_userbatal" BIGINT NULL DEFAULT NULL,
	"dtlabudrh_tgl_pakai" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("dtlabudrh_id")
);
CREATE INDEX IF NOT EXISTS "DTLABDRH_TLABUDRH_ID" ON "det_trans_labu_darah" ("trans_labu_darah_tlabudrh_id");
CREATE INDEX IF NOT EXISTS "DTLABUDRH_TDLD_ID" ON "det_trans_labu_darah" ("tr_dist_labu_drh_tdld_id");
CREATE INDEX IF NOT EXISTS "DTLABUDRH_TPPAS_ID" ON "det_trans_labu_darah" ("trans_ply_pasien_tppas_id");

-- Data exporting was unselected.

-- Dumping structure for table public.det_trans_transfusi_uptd
CREATE TABLE IF NOT EXISTS "det_trans_transfusi_uptd" (
	"dttu_id" BIGINT NOT NULL,
	"trans_transfusi_uptd_ttu_id" BIGINT NOT NULL,
	"dttu_tgl_jam_diterima" TIMESTAMP NOT NULL,
	"dttu_pre_transfusi_ke" BIGINT NOT NULL,
	"det_tr_labu_drh_dtlabudrh_id" BIGINT NOT NULL,
	"dttu_pasca_transfusi_ke" BIGINT NULL DEFAULT NULL,
	"dttu_is_alergi_sebelumnya" CHAR(1) NULL DEFAULT NULL,
	"dttu_is_sesuai_instruksi_dr" CHAR(1) NULL DEFAULT NULL,
	"dttu_is_label_sesuai" CHAR(1) NULL DEFAULT NULL,
	"dttu_is_golongan_darah_sesuai" CHAR(1) NULL DEFAULT NULL,
	"dttu_is_volume_darah_sesuai" CHAR(1) NULL DEFAULT NULL,
	"dttu_is_kantong_utuh" CHAR(1) NULL DEFAULT NULL,
	"dttu_is_darah_tidak_expired" CHAR(1) NULL DEFAULT NULL,
	"dttu_status_kantong" CHAR(1) NULL DEFAULT NULL,
	"dttu_ket_status" VARCHAR(1000) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_1" VARCHAR(5) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_2" VARCHAR(5) NULL DEFAULT NULL,
	"dttu_insertdate" TIMESTAMP NOT NULL,
	"dttu_userinsert" BIGINT NOT NULL,
	"dttu_lastupdate" TIMESTAMP NOT NULL,
	"dttu_userupdate" BIGINT NOT NULL,
	"mst_peg_resident_mpres_kode" VARCHAR(5) NULL DEFAULT NULL,
	"dttu_is_batal" CHAR(1) NOT NULL,
	"dttu_tgl_batal" TIMESTAMP NULL DEFAULT NULL,
	"dttu_userbatal" BIGINT NULL DEFAULT NULL,
	"dttu_alasan_batal" VARCHAR(1000) NULL DEFAULT NULL,
	PRIMARY KEY ("dttu_id")
);
CREATE INDEX IF NOT EXISTS "DTTU_TTU_ID" ON "det_trans_transfusi_uptd" ("trans_transfusi_uptd_ttu_id");
CREATE INDEX IF NOT EXISTS "DTTU_DTLABUDRH_ID" ON "det_trans_transfusi_uptd" ("det_tr_labu_drh_dtlabudrh_id");
CREATE INDEX IF NOT EXISTS "DTTU_MPG_KODE_1" ON "det_trans_transfusi_uptd" ("mst_pegawai_mpg_kode_1");
CREATE INDEX IF NOT EXISTS "DTTU_MPG_KODE_2" ON "det_trans_transfusi_uptd" ("mst_pegawai_mpg_kode_2");

-- Data exporting was unselected.

-- Dumping structure for table public.det_trans_uji_gol_darah_uptd
CREATE TABLE IF NOT EXISTS "det_trans_uji_gol_darah_uptd" (
	"dtugdu_id" BIGINT NOT NULL,
	"tr_uji_gol_darah_uptd_tugdu_id" BIGINT NOT NULL,
	"dtugdu_jenis_baca" CHAR(1) NOT NULL,
	"dtugdu_status_baca" CHAR(1) NULL DEFAULT NULL,
	"ref_grade_uji_goldar_rgugd_kd" VARCHAR(2) NULL DEFAULT NULL,
	"dtugdu_insertdate" TIMESTAMP NOT NULL,
	"dtugdu_userinsert" BIGINT NOT NULL,
	"dtugdu_lastupdate" TIMESTAMP NOT NULL,
	"dtugdu_userupdate" BIGINT NOT NULL,
	"ref_uji_gol_dar_rugdu_kode" VARCHAR(2) NULL DEFAULT NULL,
	"dtugdu_kode_labu" VARCHAR(30) NULL DEFAULT NULL,
	"dtugdu_urutan" BIGINT NOT NULL,
	"dtugdu_id_sample" VARCHAR(20) NULL DEFAULT NULL,
	PRIMARY KEY ("dtugdu_id")
);
CREATE INDEX IF NOT EXISTS "DTUGDU_TUGDU_ID" ON "det_trans_uji_gol_darah_uptd" ("tr_uji_gol_darah_uptd_tugdu_id");
CREATE INDEX IF NOT EXISTS "DTUGDU_ID_SAMPLE" ON "det_trans_uji_gol_darah_uptd" ("dtugdu_id_sample");
CREATE INDEX IF NOT EXISTS "DTUGDU_KODE_LABU" ON "det_trans_uji_gol_darah_uptd" ("dtugdu_kode_labu");

-- Data exporting was unselected.

-- Dumping structure for table public.det_tr_kirim_labu_darah_uptd
CREATE TABLE IF NOT EXISTS "det_tr_kirim_labu_darah_uptd" (
	"dtkldu_id" BIGINT NOT NULL,
	"tr_krm_labu_drh_uptd_tkldu_id" BIGINT NOT NULL,
	"mst_barang_mb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"dtkldu_kode_labu" VARCHAR(30) NULL DEFAULT NULL,
	"dtkldu_kode_fisik" VARCHAR(30) NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL,
	"dtkldu_rhesus" CHAR(1) NULL DEFAULT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NULL DEFAULT NULL,
	"ref_volume_labu_drh_rvlb_kd" VARCHAR(2) NULL DEFAULT NULL,
	"ref_jns_kant_uptd_rjku_kode" VARCHAR(3) NULL DEFAULT NULL,
	"dtkldu_kondisi_kemasan" CHAR(1) NULL DEFAULT NULL,
	"dtkldu_suhu_kemasan" NUMERIC(5,2) NULL DEFAULT NULL,
	"dtkldu_lokasi_kirim" VARCHAR(1) NULL DEFAULT NULL,
	"dtkldu_status_penerimaan" CHAR(1) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_terima" VARCHAR(5) NULL DEFAULT NULL,
	"dtkldu_tgl_terima" TIMESTAMP NULL DEFAULT NULL,
	"dtkldu_isbatal" CHAR(1) NOT NULL,
	"dtkldu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"dtkldu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtkldu_userbatal" BIGINT NULL DEFAULT NULL,
	"dtkldu_insertdate" TIMESTAMP NOT NULL,
	"dtkldu_userinsert" BIGINT NOT NULL,
	"dtkldu_lastupdate" TIMESTAMP NOT NULL,
	"dtkldu_userupdate" BIGINT NOT NULL,
	"tr_trm_labu_drh_uptd_ttldu_id" BIGINT NULL DEFAULT NULL,
	"ref_lok_proses_uptd_rlpu_kode" VARCHAR(2) NULL DEFAULT NULL,
	"dtkldu_kondisi_kemasan_terima" CHAR(1) NULL DEFAULT NULL,
	"dtkldu_suhu_kemasan_terima" NUMERIC(5,2) NULL DEFAULT NULL,
	"dtkldu_isperiksa" CHAR(1) NULL DEFAULT NULL,
	"dtkldu_isreject" CHAR(1) NULL DEFAULT NULL,
	"dtkldu_ket_reject" VARCHAR(1000) NULL DEFAULT NULL,
	"dtkldu_volume_verif" BIGINT NULL DEFAULT NULL,
	"dtkldu_is_periksa_fisik" CHAR(1) NULL DEFAULT NULL,
	"dtkldu_jenis_release" CHAR(1) NULL DEFAULT NULL,
	"dtkldu_ket_release" VARCHAR(1000) NULL DEFAULT NULL,
	"dtkldu_user_release" BIGINT NULL DEFAULT NULL,
	"dtkldu_user_cek" BIGINT NULL DEFAULT NULL,
	"dtkldu_user_mutu" BIGINT NULL DEFAULT NULL,
	"dtkldu_isverif" CHAR(1) NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_alasan_rals_kode_release" VARCHAR(5) NULL DEFAULT NULL,
	"dtkldu_user_dokter" BIGINT NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_dkt" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("dtkldu_id")
);
CREATE INDEX IF NOT EXISTS "DTKLDU_TKLDU_ID" ON "det_tr_kirim_labu_darah_uptd" ("tr_krm_labu_drh_uptd_tkldu_id");

-- Data exporting was unselected.

-- Dumping structure for table public.det_tr_kirim_sample_uptd
CREATE TABLE IF NOT EXISTS "det_tr_kirim_sample_uptd" (
	"dtksu_id" BIGINT NOT NULL,
	"tr_krm_labu_drh_uptd_tkldu_id" BIGINT NOT NULL,
	"dtksu_kode_sample" VARCHAR(30) NULL DEFAULT NULL,
	"dtksu_sample_edta" CHAR(1) NULL DEFAULT NULL,
	"dtksu_volume_sample" CHAR(1) NULL DEFAULT NULL,
	"dtksu_jumlah_sample" BIGINT NOT NULL,
	"dtksu_lokasi_kirim" VARCHAR(1) NOT NULL,
	"dtksu_status_penerimaan" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_terima" VARCHAR(5) NULL DEFAULT NULL,
	"dtksu_tgl_terima" TIMESTAMP NULL DEFAULT NULL,
	"dtksu_isbatal" CHAR(1) NOT NULL,
	"dtksu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"dtksu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dtksu_userbatal" BIGINT NULL DEFAULT NULL,
	"dtksu_insertdate" TIMESTAMP NOT NULL,
	"dtksu_userinsert" BIGINT NOT NULL,
	"dtksu_lastupdate" TIMESTAMP NOT NULL,
	"dtksu_userupdate" BIGINT NOT NULL,
	"tr_trm_labu_drh_uptd_ttldu_id" BIGINT NULL DEFAULT NULL,
	"ref_lok_proses_uptd_rlpu_kode" VARCHAR(2) NULL DEFAULT NULL,
	"dtksu_kondisi_sample_terima" CHAR(1) NULL DEFAULT NULL,
	"dtksu_ket_sample_terima" VARCHAR(100) NULL DEFAULT NULL,
	PRIMARY KEY ("dtksu_id")
);
CREATE INDEX IF NOT EXISTS "DTKSU_TKLDU_ID" ON "det_tr_kirim_sample_uptd" ("tr_krm_labu_drh_uptd_tkldu_id");

-- Data exporting was unselected.

-- Dumping structure for table public.det_tr_uji_cocok_serasi_uptd
CREATE TABLE IF NOT EXISTS "det_tr_uji_cocok_serasi_uptd" (
	"dtucru_id" BIGINT NOT NULL,
	"tr_uji_cocok_serasi_tucru_id" BIGINT NOT NULL,
	"dtucru_jenis_baca" CHAR(1) NOT NULL,
	"ref_uji_gol_dar_rugdu_kode" VARCHAR(2) NULL DEFAULT NULL,
	"dtucru_kode_labu" VARCHAR(30) NULL DEFAULT NULL,
	"dtucru_urutan" BIGINT NOT NULL,
	"dtucru_status_baca" CHAR(1) NULL DEFAULT NULL,
	"ref_grade_uji_serasi_rgus_kd" VARCHAR(2) NULL DEFAULT NULL,
	"dtucru_insertdate" TIMESTAMP NOT NULL,
	"dtucru_userinsert" BIGINT NOT NULL,
	"dtucru_lastupdate" TIMESTAMP NOT NULL,
	"dtucru_userupdate" BIGINT NOT NULL,
	"dtucru_id_sample" VARCHAR(20) NULL DEFAULT NULL,
	"dtucru_id_reagen" VARCHAR(20) NULL DEFAULT NULL,
	PRIMARY KEY ("dtucru_id")
);
CREATE INDEX IF NOT EXISTS "DTUCRU_TUCRU_ID" ON "det_tr_uji_cocok_serasi_uptd" ("tr_uji_cocok_serasi_tucru_id");
CREATE INDEX IF NOT EXISTS "DTUCRU_ID_SAMPLE" ON "det_tr_uji_cocok_serasi_uptd" ("dtucru_id_sample");
CREATE INDEX IF NOT EXISTS "DTUCRU_KODE_LABU" ON "det_tr_uji_cocok_serasi_uptd" ("dtucru_kode_labu");

-- Data exporting was unselected.

-- Dumping structure for table public.hist_trans_mutasi_labu_darah
CREATE TABLE IF NOT EXISTS "hist_trans_mutasi_labu_darah" (
	"htmld_id" BIGINT NOT NULL,
	"tr_pen_labu_drh_tpld_id" BIGINT NOT NULL,
	"htmld_kode_labu" VARCHAR(30) NOT NULL,
	"htmld_status_labu" CHAR(1) NOT NULL,
	"htmld_tgl_mutasi" TIMESTAMP NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"htmld_noreg" VARCHAR(21) NULL DEFAULT NULL,
	"htmld_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"mst_ruang_rs_msrrs_kode" VARCHAR(50) NULL DEFAULT NULL,
	"htmld_norak" VARCHAR(20) NULL DEFAULT NULL,
	"htmld_insertdate" TIMESTAMP NOT NULL,
	"htmld_userinsert" BIGINT NOT NULL,
	"htmld_lastupdate" TIMESTAMP NOT NULL,
	"htmld_userupdate" BIGINT NOT NULL,
	"ref_volume_labu_drh_rvlb_kd" VARCHAR(2) NULL DEFAULT NULL,
	"htmld_status_lokasi_labu" VARCHAR(2) NULL DEFAULT NULL,
	"htmld_volume_lain" NUMERIC(17,2) NULL DEFAULT NULL,
	"mst_tmp_cool_brg_rs_mtcbrs_kd" VARCHAR(5) NULL DEFAULT NULL,
	"htmld_no_baris" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("htmld_id")
);
CREATE INDEX IF NOT EXISTS "HTMLD_TPLD_ID" ON "hist_trans_mutasi_labu_darah" ("tr_pen_labu_drh_tpld_id");
CREATE INDEX IF NOT EXISTS "HTMLD_TKPAS_ID" ON "hist_trans_mutasi_labu_darah" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "HTMLD_KODE_LABU" ON "hist_trans_mutasi_labu_darah" ("htmld_kode_labu");
CREATE INDEX IF NOT EXISTS "HTMLD_MSRRS_KODE" ON "hist_trans_mutasi_labu_darah" ("mst_ruang_rs_msrrs_kode");
CREATE INDEX IF NOT EXISTS "HTMLD_NOMR" ON "hist_trans_mutasi_labu_darah" ("htmld_nomr");

-- Data exporting was unselected.

-- Dumping structure for table public.hist_ubah_mst_unit
CREATE TABLE IF NOT EXISTS "hist_ubah_mst_unit" (
	"humu_id" BIGINT NOT NULL,
	"mst_unit_msu_kode_lama" VARCHAR(10) NOT NULL,
	"mst_unit_msu_kode_baru" VARCHAR(10) NOT NULL,
	"humu_tanggal" TIMESTAMP NOT NULL,
	"humu_keterangan" VARCHAR(1000) NOT NULL,
	"humu_lastupdate" TIMESTAMP NOT NULL,
	"humu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("humu_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.hist_ubah_password_user
CREATE TABLE IF NOT EXISTS "hist_ubah_password_user" (
	"hupu_id" BIGINT NOT NULL,
	"mst_user_mu_userid" BIGINT NOT NULL,
	"hupu_tanggal_ubah" TIMESTAMP NOT NULL,
	"hupu_lastupdate" TIMESTAMP NOT NULL,
	"hupu_userupdate" BIGINT NOT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.map_dokter_unit_instalasi
CREATE TABLE IF NOT EXISTS "map_dokter_unit_instalasi" (
	"mdui_id" BIGINT NOT NULL,
	"mst_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mdui_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mdui_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mdui_userupdate" BIGINT NULL DEFAULT NULL,
	"mdui_jenis" CHAR(1) NULL DEFAULT NULL,
	"mdui_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"mdui_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("mdui_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.map_formasi_dkt
CREATE TABLE IF NOT EXISTS "map_formasi_dkt" (
	"mfdr_id" VARCHAR(15) NOT NULL,
	"mfdr_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mfdr_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mfdr_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_formasi_tind_rftind_kode" VARCHAR(15) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("mfdr_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.map_isian_jawaban
CREATE TABLE IF NOT EXISTS "map_isian_jawaban" (
	"mij_id" BIGINT NOT NULL,
	"mst_isian_mis_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_krit_jaw_mkj_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mij_nourut" BIGINT NULL DEFAULT NULL,
	"mij_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"mij_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"mij_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mij_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mij_userupdate" BIGINT NULL DEFAULT NULL,
	"mij_is_disabled" CHAR(1) NULL DEFAULT NULL,
	"mij_disabled_entri" VARCHAR(256) NULL DEFAULT NULL,
	"mij_nullified_entri" VARCHAR(256) NULL DEFAULT NULL,
	"mij_field_formula" VARCHAR(10) NULL DEFAULT NULL,
	"mij_jns_formula" CHAR(1) NULL DEFAULT NULL,
	"mij_formula" VARCHAR(1000) NULL DEFAULT NULL,
	"mis_jns_input" CHAR(1) NULL DEFAULT NULL,
	"mij_field_param" VARCHAR(100) NULL DEFAULT NULL,
	"mij_enabled_entri" VARCHAR(256) NULL DEFAULT NULL,
	"mis_jns_output_formula" CHAR(1) NULL DEFAULT NULL,
	"mij_is_include_nama" CHAR(1) NULL DEFAULT NULL,
	"mst_krit_jaw_mkj_nama" VARCHAR(4000) NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.map_isian_kategori
CREATE TABLE IF NOT EXISTS "map_isian_kategori" (
	"mik_id" BIGINT NOT NULL,
	"mst_kat_emr_mkemr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_isian_mis_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mik_nourut" BIGINT NULL DEFAULT NULL,
	"mik_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"mik_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"mik_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mik_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mik_userupdate" BIGINT NULL DEFAULT NULL,
	"mik_is_disabled" CHAR(1) NULL DEFAULT NULL,
	"mik_disabled_entri" VARCHAR(256) NULL DEFAULT NULL,
	"mik_nullified_entri" VARCHAR(256) NULL DEFAULT NULL,
	"mik_no_group_gabung" BIGINT NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_application
CREATE TABLE IF NOT EXISTS "mst_application" (
	"ma_id" INTEGER NOT NULL,
	"ma_nama" VARCHAR(60) NULL DEFAULT NULL,
	"ma_keterangan" VARCHAR(200) NULL DEFAULT NULL,
	"ma_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"ma_userupdate" INTEGER NULL DEFAULT NULL,
	"ma_kode_warna" VARCHAR(25) NULL DEFAULT NULL,
	"ma_nama_folder" VARCHAR(50) NULL DEFAULT NULL,
	"ma_isaktif" CHAR(1) NOT NULL,
	"ma_urutan" INTEGER NULL DEFAULT NULL,
	"ma_server" VARCHAR(50) NULL DEFAULT NULL,
	"ma_jenis_aplikasi" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("ma_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_barang
CREATE TABLE IF NOT EXISTS "mst_barang" (
	"mb_kode" VARCHAR(60) NOT NULL,
	"mb_kode_simak" VARCHAR(60) NULL DEFAULT NULL,
	"mst_gol_brg_mgb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"mst_bid_brg_mbb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"mst_kel_brg_mkb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"mst_sub_kel_brg_msskb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"mst_sub2_kel_brg_msskb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"ref_klas_brg_rkb_kode" VARCHAR(60) NOT NULL,
	"ref_satuan_brg_rsbrg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mb_nama" VARCHAR(1000) NOT NULL,
	"mb_deskripsi" VARCHAR(4000) NULL DEFAULT NULL,
	"mb_isaktif" CHAR(1) NOT NULL,
	"mb_lastupdate" TIMESTAMP NOT NULL,
	"mb_userupdate" BIGINT NOT NULL,
	"mb_spesifikasi" VARCHAR(4000) NULL DEFAULT NULL,
	"mst_grup_sedia_mgp_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mb_kode_obat" VARCHAR(30) NULL DEFAULT NULL,
	"mb_is_obat" CHAR(1) NULL DEFAULT NULL,
	"mb_kode_rs" VARCHAR(30) NULL DEFAULT NULL,
	"mb_is_final" CHAR(1) NOT NULL,
	"ref_jns_perk_det_smk_rjpds_kod" VARCHAR(10) NULL DEFAULT NULL,
	"mst_grup_aset_mga_kode" VARCHAR(3) NULL DEFAULT NULL,
	"mb_is_pelayanan" CHAR(1) NOT NULL,
	"mb_standar_waktu_maintenance" BIGINT NULL DEFAULT NULL,
	"mb_jenis_standar_waktu" CHAR(1) NULL DEFAULT NULL,
	"mb_kode_simak_gabung" VARCHAR(60) NULL DEFAULT NULL,
	"ref_gnrk_br_medis_rgbrgm_kod" VARCHAR(25) NULL DEFAULT NULL,
	"mst_gdg_brg_persedia_mgbp_kd" VARCHAR(5) NULL DEFAULT NULL,
	"ref_jns_akun_persedia_rjap_kd" VARCHAR(10) NULL DEFAULT NULL,
	"mb_foto_1" VARCHAR(100) NULL DEFAULT NULL,
	"mb_foto_2" VARCHAR(100) NULL DEFAULT NULL,
	"mb_foto_3" VARCHAR(100) NULL DEFAULT NULL,
	"mb_is_barang_range_farmasi" CHAR(1) NOT NULL,
	"mb_kode_sakti" VARCHAR(20) NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("mb_kode")
);
CREATE INDEX IF NOT EXISTS "MB_KODE_OBAT" ON "mst_barang" ("mb_kode_obat");
CREATE UNIQUE INDEX IF NOT EXISTS "MB_KODE_RS" ON "mst_barang" ("mb_kode_rs");
CREATE INDEX IF NOT EXISTS "MB_KODE_SIMAK" ON "mst_barang" ("mb_kode_simak");
CREATE UNIQUE INDEX IF NOT EXISTS "MB_KODE_SIMAK_GABUNG" ON "mst_barang" ("mb_kode_simak_gabung");
CREATE INDEX IF NOT EXISTS "MB_MBB_KODE" ON "mst_barang" ("mst_bid_brg_mbb_kode");
CREATE INDEX IF NOT EXISTS "MB_MGA_KODE" ON "mst_barang" ("mst_grup_aset_mga_kode");
CREATE INDEX IF NOT EXISTS "MB_MGB_KODE" ON "mst_barang" ("mst_gol_brg_mgb_kode");
CREATE INDEX IF NOT EXISTS "MB_MGP_KODE" ON "mst_barang" ("mst_grup_sedia_mgp_kode");
CREATE INDEX IF NOT EXISTS "MB_MKB_KODE" ON "mst_barang" ("mst_kel_brg_mkb_kode");
CREATE INDEX IF NOT EXISTS "MB_MSKB_KODE" ON "mst_barang" ("mst_sub_kel_brg_msskb_kode");
CREATE INDEX IF NOT EXISTS "MB_MSSKB_KODE" ON "mst_barang" ("mst_sub2_kel_brg_msskb_kode");
CREATE INDEX IF NOT EXISTS "MB_RJPDS_KOD" ON "mst_barang" ("ref_jns_perk_det_smk_rjpds_kod");
CREATE INDEX IF NOT EXISTS "MB_RKB_KODE" ON "mst_barang" ("ref_klas_brg_rkb_kode");
CREATE INDEX IF NOT EXISTS "MB_RSBRG_KODE" ON "mst_barang" ("ref_satuan_brg_rsbrg_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_group
CREATE TABLE IF NOT EXISTS "mst_group" (
	"mg_id" BIGINT NOT NULL,
	"mg_namegroup" VARCHAR(60) NULL DEFAULT NULL,
	"mg_ketgroup" VARCHAR(200) NULL DEFAULT NULL,
	"mg_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mg_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_instalasi_mins_kode" VARCHAR(4000) NULL DEFAULT NULL,
	"mg_is_instalasi_ply" CHAR(1) NULL DEFAULT NULL,
	"mst_application_ma_id" BIGINT NULL DEFAULT NULL,
	"mst_unit_msu_kode" VARCHAR(4000) NULL DEFAULT NULL,
	"mst_instalasi_mins_kode_def" VARCHAR(4000) NULL DEFAULT NULL,
	"mst_unit_msu_kode_def" VARCHAR(4000) NULL DEFAULT NULL,
	"mst_modul_mm_id_default" BIGINT NULL DEFAULT NULL,
	"mg_is_allow_register" CHAR(1) NOT NULL,
	PRIMARY KEY ("mg_id")
);
CREATE INDEX IF NOT EXISTS "MG_MM_ID_DEFAULT" ON "mst_group" ("mst_modul_mm_id_default");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_group_user
CREATE TABLE IF NOT EXISTS "mst_group_user" (
	"mst_grup_mg_id" BIGINT NOT NULL,
	"mst_user_mu_id" BIGINT NOT NULL,
	"mgu_isaktif" CHAR(1) NOT NULL,
	"mgu_lastupdate" TIMESTAMP NOT NULL,
	"mgu_userupdate" BIGINT NOT NULL,
	"mgu_is_default" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("mst_grup_mg_id", "mst_user_mu_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_instansi_luar
CREATE TABLE IF NOT EXISTS "mst_instansi_luar" (
	"mil_kode" VARCHAR(5) NOT NULL,
	"mil_nama" VARCHAR(100) NULL DEFAULT NULL,
	"mil_alamat" VARCHAR(255) NULL DEFAULT NULL,
	"mst_application_ma_id" BIGINT NULL DEFAULT NULL,
	"mil_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mil_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mil_userupdate" BIGINT NULL DEFAULT NULL,
	"mil_alamat_surat" VARCHAR(256) NULL DEFAULT NULL,
	"mil_kodepos" VARCHAR(10) NULL DEFAULT NULL,
	"mil_notelp" VARCHAR(50) NULL DEFAULT NULL,
	"mil_fax" VARCHAR(50) NULL DEFAULT NULL,
	"mil_nonpwp" VARCHAR(50) NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"mil_cp" VARCHAR(100) NULL DEFAULT NULL,
	"mil_jenis_instansi" CHAR(1) NULL DEFAULT NULL,
	"mil_kode_intraco" VARCHAR(20) NULL DEFAULT NULL,
	"mil_nama_e1" VARCHAR(100) NULL DEFAULT NULL,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("mil_kode")
);
CREATE INDEX IF NOT EXISTS "MIL_MA_ID" ON "mst_instansi_luar" ("mst_application_ma_id");
CREATE INDEX IF NOT EXISTS "MIL_RKO_KODE" ON "mst_instansi_luar" ("ref_kotakab_rko_kode");
CREATE INDEX IF NOT EXISTS "MIL_RPR_KODE" ON "mst_instansi_luar" ("ref_propinsi_rpr_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_isian
CREATE TABLE IF NOT EXISTS "mst_isian" (
	"mis_kode" VARCHAR(5) NOT NULL,
	"mis_label" VARCHAR(500) NULL DEFAULT NULL,
	"mis_tipe_isian" VARCHAR(2) NULL DEFAULT NULL,
	"mis_allow_null" CHAR(1) NULL DEFAULT NULL,
	"mis_is_ref" CHAR(1) NULL DEFAULT NULL,
	"mis_tabel_ref" VARCHAR(100) NULL DEFAULT NULL,
	"mis_parent" VARCHAR(5) NULL DEFAULT NULL,
	"mis_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mis_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mis_userupdate" BIGINT NULL DEFAULT NULL,
	"mis_prefix_ref" VARCHAR(10) NULL DEFAULT NULL,
	"mis_is_per_waktu_pmrks" CHAR(1) NULL DEFAULT NULL,
	"mis_bentuk_isian" CHAR(1) NULL DEFAULT NULL,
	"mis_jenis_isian" CHAR(1) NULL DEFAULT NULL,
	"mis_jns_input" CHAR(1) NULL DEFAULT NULL,
	"mis_formula" VARCHAR(1000) NULL DEFAULT NULL,
	"mis_tabel_ref_parent" VARCHAR(100) NULL DEFAULT NULL,
	"mis_field_parent" VARCHAR(100) NULL DEFAULT NULL,
	"mis_parent_link" VARCHAR(5) NULL DEFAULT NULL,
	"mis_status_link_cari" CHAR(1) NOT NULL,
	"mis_formula_link_cari" VARCHAR(1000) NULL DEFAULT NULL,
	"mis_width_level" BIGINT NOT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_kamar_rawat
CREATE TABLE IF NOT EXISTS "mst_kamar_rawat" (
	"mkrwt_kode" VARCHAR(10) NOT NULL,
	"mkrwt_nama" VARCHAR(100) NULL DEFAULT NULL,
	"mkrwt_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mkrwt_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mkrwt_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_kelas_rlks_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_ruang_msr_kode" VARCHAR(10) NULL DEFAULT NULL,
	"ref_status_inaktif_rsin_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mkrwt_gender" CHAR(1) NULL DEFAULT NULL,
	"mkrwt_jml_bed" BIGINT NULL DEFAULT NULL,
	"ref_kelas_rlks_kode_lain" VARCHAR(100) NULL DEFAULT NULL,
	"mkrwt_usia" VARCHAR(2) NULL DEFAULT NULL,
	"mkrwt_ket_kamar" VARCHAR(100) NULL DEFAULT NULL,
	"mst_smf_msmf_kode" VARCHAR(1000) NULL DEFAULT NULL,
	"ref_cr_byr_rcb_kode_kls_lain" VARCHAR(1000) NULL DEFAULT NULL,
	"mkrwt_is_infeksius" CHAR(1) NOT NULL,
	"ref_fungsi_ruang_rfr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mkrwt_is_airbone" CHAR(1) NULL DEFAULT NULL,
	"mkrwt_is_tekanan_negatif" CHAR(1) NULL DEFAULT NULL,
	"mkrwt_is_ada_ventilator" CHAR(1) NULL DEFAULT NULL,
	"mkrwt_fasilitas_kamar" VARCHAR(1000) NULL DEFAULT NULL,
	"mkrwt_file_photo" VARCHAR(100) NULL DEFAULT NULL,
	"ref_jns_kmr_kemk_rjkk_kode" VARCHAR(2) NULL DEFAULT NULL,
	"mkrwt_kelompok_jasa" CHAR(1) NULL DEFAULT NULL,
	"mkrwt_id_ihs" VARCHAR(100) NULL DEFAULT NULL,
	"mkrwt_is_bedah_jantung" CHAR(1) NOT NULL,
	"mkrwt_is_endoskopi" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("mkrwt_kode")
);
CREATE INDEX IF NOT EXISTS "MKRWT_MSMF_KODE" ON "mst_kamar_rawat" ("mst_smf_msmf_kode");
CREATE INDEX IF NOT EXISTS "MST_KAMAR_RAWAT_IDX1" ON "mst_kamar_rawat" ("ref_kelas_rlks_kode");
CREATE INDEX IF NOT EXISTS "MST_KAMAR_RAWAT_IDX2" ON "mst_kamar_rawat" ("ref_status_inaktif_rsin_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_kantong_labu_darah
CREATE TABLE IF NOT EXISTS "mst_kantong_labu_darah" (
	"mkld_kode" VARCHAR(5) NOT NULL,
	"mst_barang_mb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"mkld_nama_barang" VARCHAR(100) NOT NULL,
	"mst_pabrik_mpbrk_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_antikog_labu_darah_rald_kd" VARCHAR(2) NOT NULL,
	"mkld_no_ce" VARCHAR(100) NULL DEFAULT NULL,
	"mkld_no_reg_akl" VARCHAR(100) NULL DEFAULT NULL,
	"mkld_volume" NUMERIC(7,2) NULL DEFAULT NULL,
	"ref_jns_kant_uptd_rjku_kode" VARCHAR(3) NULL DEFAULT NULL,
	"mkld_berat_komp_sel_drh_merah" NUMERIC(7,2) NULL DEFAULT NULL,
	"mkld_berat_komp_trombosit" NUMERIC(7,2) NULL DEFAULT NULL,
	"mkld_berat_komp_plasma" NUMERIC(7,2) NULL DEFAULT NULL,
	"mkld_is_aktif" CHAR(1) NOT NULL,
	"mkld_insertdate" TIMESTAMP NOT NULL,
	"mkld_userinsert" BIGINT NOT NULL,
	"mkld_lastupdate" TIMESTAMP NOT NULL,
	"mkld_userupdate" BIGINT NOT NULL,
	"mkld_is_batal" CHAR(1) NOT NULL,
	"mkld_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"mkld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"mkld_userbatal" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("mkld_kode")
);
CREATE INDEX IF NOT EXISTS "MKLD_MB_KODE" ON "mst_kantong_labu_darah" ("mst_barang_mb_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_kategori_emr
CREATE TABLE IF NOT EXISTS "mst_kategori_emr" (
	"mkemr_kode" VARCHAR(5) NOT NULL,
	"mst_tab_utm_mtu_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mkemr_label" VARCHAR(100) NULL DEFAULT NULL,
	"mkemr_parent" VARCHAR(5) NULL DEFAULT NULL,
	"mkemr_tingkat" BIGINT NULL DEFAULT NULL,
	"mkemr_nourut" BIGINT NULL DEFAULT NULL,
	"mkemr_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mkemr_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mkemr_userupdate" BIGINT NULL DEFAULT NULL,
	"mkemr_gender" CHAR(1) NULL DEFAULT NULL,
	"mkemr_jns_usia" VARCHAR(2) NULL DEFAULT NULL,
	"mkemr_catatan" VARCHAR(256) NULL DEFAULT NULL,
	"mkemr_form_template" CHAR(1) NULL DEFAULT NULL,
	"mkemr_nama_file" VARCHAR(100) NULL DEFAULT NULL,
	"mkemr_is_input_berulang" CHAR(1) NULL DEFAULT NULL,
	"mst_smf_msmf_kode" VARCHAR(100) NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_kelompok_donor_darah
CREATE TABLE IF NOT EXISTS "mst_kelompok_donor_darah" (
	"mkdd_kode" VARCHAR(5) NOT NULL,
	"mkdd_jenis_kdd" CHAR(1) NOT NULL,
	"mkdd_nama" VARCHAR(100) NOT NULL,
	"mkdd_alamat" VARCHAR(300) NULL DEFAULT NULL,
	"mkdd_notelp" VARCHAR(30) NULL DEFAULT NULL,
	"mkdd_cp" VARCHAR(100) NOT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"mkdd_isaktif" CHAR(1) NOT NULL,
	"mkdd_lastupdate" TIMESTAMP NOT NULL,
	"mkdd_userupdate" BIGINT NOT NULL,
	"mkdd_is_internal_rs" CHAR(1) NOT NULL,
	PRIMARY KEY ("mkdd_kode")
);
CREATE INDEX IF NOT EXISTS "MKDD_RKO_KODE" ON "mst_kelompok_donor_darah" ("ref_kotakab_rko_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_kriteria_jawaban
CREATE TABLE IF NOT EXISTS "mst_kriteria_jawaban" (
	"mkj_kode" VARCHAR(5) NOT NULL,
	"mkj_nama" VARCHAR(500) NULL DEFAULT NULL,
	"mkj_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mkj_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mkj_userupdate" BIGINT NULL DEFAULT NULL,
	"mkj_skor" BIGINT NULL DEFAULT NULL,
	"mkj_is_image" CHAR(1) NULL DEFAULT NULL,
	"mkj_file_image" VARCHAR(100) NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_kuisioner_uptd
CREATE TABLE IF NOT EXISTS "mst_kuisioner_uptd" (
	"mku_kode" VARCHAR(3) NOT NULL,
	"mku_nama" VARCHAR(1000) NOT NULL,
	"mku_parent" VARCHAR(3) NULL DEFAULT NULL,
	"mku_jenis" CHAR(1) NOT NULL,
	"mku_isaktif" CHAR(1) NOT NULL,
	"mku_urutan_tampil" BIGINT NOT NULL,
	"mku_peruntukan" CHAR(1) NOT NULL,
	"mku_lastupdate" TIMESTAMP NOT NULL,
	"mku_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("mku_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_modul
CREATE TABLE IF NOT EXISTS "mst_modul" (
	"mm_modulid" INTEGER NOT NULL,
	"mm_nama" VARCHAR(60) NULL DEFAULT NULL,
	"mm_label" VARCHAR(100) NULL DEFAULT NULL,
	"mm_keterangan" VARCHAR(200) NULL DEFAULT NULL,
	"mm_parent" INTEGER NULL DEFAULT NULL,
	"mm_ma_id" INTEGER NULL DEFAULT NULL,
	"mm_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mm_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mm_userupdate" INTEGER NULL DEFAULT NULL,
	"mm_action" VARCHAR(200) NULL DEFAULT NULL,
	"mm_jenis_aplikasi" CHAR(1) NOT NULL,
	"mm_urutan" INTEGER NULL DEFAULT NULL,
	"mm_isallow_online" CHAR(1) NOT NULL,
	"mm_file_manual_aplikasi" VARCHAR(100) NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_pabrik
CREATE TABLE IF NOT EXISTS "mst_pabrik" (
	"mpbrk_kode" VARCHAR(5) NOT NULL,
	"mpbrk_nama" VARCHAR(100) NULL DEFAULT NULL,
	"mpbrk_alamat" VARCHAR(200) NULL DEFAULT NULL,
	"mpbrk_alamat_surat" VARCHAR(200) NULL DEFAULT NULL,
	"mpbrk_kodepos" VARCHAR(60) NULL DEFAULT NULL,
	"mpbrk_notelp" VARCHAR(20) NULL DEFAULT NULL,
	"mpbrk_fax" VARCHAR(15) NULL DEFAULT NULL,
	"mpbrk_nonpwp" VARCHAR(30) NULL DEFAULT NULL,
	"mpbrk_cp" VARCHAR(15) NULL DEFAULT NULL,
	"mpbrk_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mpbrk_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mpbrk_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(15) NULL DEFAULT NULL,
	"mpbrk_ma_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("mpbrk_kode")
);
CREATE INDEX IF NOT EXISTS "MST_PABRIK_IDX1" ON "mst_pabrik" ("ref_kotakab_rko_kode");
CREATE INDEX IF NOT EXISTS "MST_PABRIK_IDX2" ON "mst_pabrik" ("ref_propinsi_rpr_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_pasien
CREATE TABLE IF NOT EXISTS "mst_pasien" (
	"mpas_norm" VARCHAR(10) NOT NULL,
	"mpas_tgldaftar" TIMESTAMP NULL DEFAULT NULL,
	"mpas_nama" VARCHAR(100) NULL DEFAULT NULL,
	"mpas_tmp_lhr" VARCHAR(30) NULL DEFAULT NULL,
	"mpas_tgl_lhr" TIMESTAMP NULL DEFAULT NULL,
	"mpas_gender" CHAR(1) NULL DEFAULT NULL,
	"mpas_notelp" VARCHAR(25) NULL DEFAULT NULL,
	"mpas_noident" VARCHAR(30) NULL DEFAULT NULL,
	"mpas_status_wni" CHAR(1) NULL DEFAULT NULL,
	"mpas_alamat" VARCHAR(255) NULL DEFAULT NULL,
	"mpas_rt" VARCHAR(3) NULL DEFAULT NULL,
	"mpas_rw" VARCHAR(3) NULL DEFAULT NULL,
	"mpas_kodepos" VARCHAR(10) NULL DEFAULT NULL,
	"mpas_nama_sutri" VARCHAR(60) NULL DEFAULT NULL,
	"mpas_nama_ayah" VARCHAR(60) NULL DEFAULT NULL,
	"mpas_nama_ibu" VARCHAR(60) NULL DEFAULT NULL,
	"mpas_foto" VARCHAR(255) NULL DEFAULT NULL,
	"mpas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mpas_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_suku_rsuku_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_bahasa_rbhs_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_title_rttl_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_marital_rma_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_pekerjaan_rpk_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_pendidikan_rpe_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_pekerjaan_rpk_kode_sutri" VARCHAR(5) NULL DEFAULT NULL,
	"ref_pendidikan_rpe_kode_sutri" VARCHAR(5) NULL DEFAULT NULL,
	"ref_pekerjaan_rpk_kode_ayah" VARCHAR(5) NULL DEFAULT NULL,
	"ref_pendidikan_rpe_kode_ayah" VARCHAR(5) NULL DEFAULT NULL,
	"ref_pekerjaan_rpk_kode_ibu" VARCHAR(5) NULL DEFAULT NULL,
	"ref_pendidikan_rpe_kode_ibu" VARCHAR(5) NULL DEFAULT NULL,
	"mpas_kodebayi" CHAR(1) NULL DEFAULT NULL,
	"mpas_norm_ibu" VARCHAR(25) NULL DEFAULT NULL,
	"mpas_umur_perkiraan" BIGINT NULL DEFAULT NULL,
	"mpas_is_sistem" CHAR(1) NULL DEFAULT NULL,
	"mpas_norm_lain" VARCHAR(15) NULL DEFAULT NULL,
	"mpas_deposit" NUMERIC(17,2) NOT NULL,
	"mpas_userdaftar" BIGINT NULL DEFAULT NULL,
	"mpas_status_rm_pasien" CHAR(1) NOT NULL,
	"mpas_is_meninggal" CHAR(1) NOT NULL,
	"mpas_tgl_meninggal" TIMESTAMP NULL DEFAULT NULL,
	"mpas_rhesus" CHAR(1) NULL DEFAULT NULL,
	"mpas_finger" VARCHAR(4000) NULL DEFAULT NULL,
	"mpas_email" VARCHAR(100) NULL DEFAULT NULL,
	"mpas_alamat_ktp" VARCHAR(255) NULL DEFAULT NULL,
	"mpas_rt_ktp" VARCHAR(10) NULL DEFAULT NULL,
	"mpas_rw_ktp" VARCHAR(10) NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode_ktp" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode_ktp" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kecamatan_rkc_kode_ktp" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode_ktp" VARCHAR(15) NULL DEFAULT NULL,
	"mpas_kodepos_ktp" VARCHAR(10) NULL DEFAULT NULL,
	"mpas_notelp_keluarga" VARCHAR(30) NULL DEFAULT NULL,
	"mpas_is_hambatan_komunikasi" CHAR(1) NULL DEFAULT NULL,
	"mpas_nama_hambatan" VARCHAR(100) NULL DEFAULT NULL,
	"mpas_id_ihs" VARCHAR(100) NULL DEFAULT NULL,
	"set_file_shar_serv_sfsserv_kod" VARCHAR(5) NULL DEFAULT NULL,
	"mpas_no_registry_tb" VARCHAR(20) NULL DEFAULT NULL,
	"mpas_no_rm_berlaku" VARCHAR(15) NULL DEFAULT NULL,
	"mpas_noident_2" VARCHAR(30) NULL DEFAULT NULL,
	"mpas_pasphrase" VARCHAR(100) NULL DEFAULT NULL,
	"mpas_finger_2" VARCHAR(4000) NULL DEFAULT NULL,
	PRIMARY KEY ("mpas_norm")
);
CREATE INDEX IF NOT EXISTS "MPAS_NOIDENT_IDX" ON "mst_pasien" ("mpas_noident");
CREATE INDEX IF NOT EXISTS "MPAS_NORM_IBU" ON "mst_pasien" ("mpas_norm_ibu");
CREATE INDEX IF NOT EXISTS "MPAS_RAG_KODE" ON "mst_pasien" ("ref_agama_rag_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RGD_KODE" ON "mst_pasien" ("ref_goldar_rgd_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RKC_KODE" ON "mst_pasien" ("ref_kecamatan_rkc_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RKL_KODE" ON "mst_pasien" ("ref_kelurahan_rkl_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RKO_KODE" ON "mst_pasien" ("ref_kotakab_rko_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RMA_KODE" ON "mst_pasien" ("ref_marital_rma_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RNE_KODE" ON "mst_pasien" ("ref_negara_rne_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RPE_KODE1" ON "mst_pasien" ("ref_pendidikan_rpe_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RPK_KODE1" ON "mst_pasien" ("ref_pekerjaan_rpk_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RPR_KODE" ON "mst_pasien" ("ref_propinsi_rpr_kode");
CREATE INDEX IF NOT EXISTS "MPAS_RSUKU_KODE" ON "mst_pasien" ("ref_suku_rsuku_kode");
CREATE INDEX IF NOT EXISTS "NAMA_PAS_IDX" ON "mst_pasien" ("mpas_nama");
CREATE INDEX IF NOT EXISTS "TGL_LHR_IDX" ON "mst_pasien" ("mpas_tgl_lhr");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_pegawai
CREATE TABLE IF NOT EXISTS "mst_pegawai" (
	"mpg_kode" VARCHAR(5) NOT NULL,
	"mpg_tipe_pegawai" CHAR(1) NULL DEFAULT NULL,
	"mpg_handkey" VARCHAR(60) NULL DEFAULT NULL,
	"mpg_gelar_depan" VARCHAR(60) NULL DEFAULT NULL,
	"mpg_gelar_belakang" VARCHAR(60) NULL DEFAULT NULL,
	"mpg_nama" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_nick" VARCHAR(30) NULL DEFAULT NULL,
	"mpg_nip" VARCHAR(30) NULL DEFAULT NULL,
	"mpg_noktp" VARCHAR(30) NULL DEFAULT NULL,
	"mpg_noaskes" VARCHAR(30) NULL DEFAULT NULL,
	"mpg_alamat" VARCHAR(255) NULL DEFAULT NULL,
	"mpg_kodepos" VARCHAR(6) NULL DEFAULT NULL,
	"mpg_jk" CHAR(1) NULL DEFAULT NULL,
	"mpg_tinggi" BIGINT NULL DEFAULT NULL,
	"mpg_berat" BIGINT NULL DEFAULT NULL,
	"mpg_no_telp" VARCHAR(15) NULL DEFAULT NULL,
	"mpg_hp" VARCHAR(15) NULL DEFAULT NULL,
	"mpg_hp2" VARCHAR(15) NULL DEFAULT NULL,
	"mpg_email" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mpg_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mpg_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_marital_rma_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_is_verif" CHAR(1) NULL DEFAULT NULL,
	"ref_jenis_pegawai_rjpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_tmp_lahir" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_tgl_lahir" TIMESTAMP NULL DEFAULT NULL,
	"mps_is_wna" CHAR(1) NULL DEFAULT NULL,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_rt" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_rw" VARCHAR(5) NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(10) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(10) NULL DEFAULT NULL,
	"ref_kecamatan_rkc_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mpg_hobi" VARCHAR(255) NULL DEFAULT NULL,
	"ref_bentuk_rbt_rbr_kode" VARCHAR(3) NULL DEFAULT NULL,
	"ref_bentuk_muka_rbm_kode" VARCHAR(3) NULL DEFAULT NULL,
	"ref_warna_kulit_rwk_kode" VARCHAR(3) NULL DEFAULT NULL,
	"mpg_ciri_khusus" VARCHAR(255) NULL DEFAULT NULL,
	"mpg_cacat_tubuh" VARCHAR(255) NULL DEFAULT NULL,
	"mpg_keterangan" VARCHAR(255) NULL DEFAULT NULL,
	"ref_status_peg_rspg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_inisial" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_no_npwp" VARCHAR(30) NULL DEFAULT NULL,
	"mpg_is_meninggal" CHAR(1) NULL DEFAULT NULL,
	"mpg_is_gunakan_eprescribing" CHAR(1) NULL DEFAULT NULL,
	"mpg_is_allow_remun" CHAR(1) NULL DEFAULT NULL,
	"mpg_id_kartu" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_jml_anak" BIGINT NULL DEFAULT NULL,
	"mps_is_smf_default" CHAR(1) NULL DEFAULT NULL,
	"mst_sub_smf_mssmf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_ttd" BYTEA NULL DEFAULT NULL,
	"mpg_nama_kartu" VARCHAR(15) NULL DEFAULT NULL,
	"mpg_foto" BYTEA NULL DEFAULT NULL,
	"mpg_paraf" BYTEA NULL DEFAULT NULL,
	"mpg_status_pelayanan" CHAR(1) NULL DEFAULT NULL,
	"mpg_uid_kartu" VARCHAR(30) NULL DEFAULT NULL,
	"mpg_is_pensiun" CHAR(1) NULL DEFAULT NULL,
	"mpg_file_berkas_pendaftaran" VARCHAR(1000) NULL DEFAULT NULL,
	"mpg_tgl_update_kartu" TIMESTAMP NULL DEFAULT NULL,
	"mpg_profil_singkat" VARCHAR(4000) NULL DEFAULT NULL,
	"mpg_foto_publish" VARCHAR(50) NULL DEFAULT NULL,
	"mpg_email_instansi" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_nama_ibu" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_is_allow_wfh" CHAR(1) NULL DEFAULT NULL,
	"mpg_norm" VARCHAR(15) NULL DEFAULT NULL,
	"mpg_is_punya_komorbid" CHAR(1) NULL DEFAULT NULL,
	"ref_jenis_peny_kom_rjpk_kode" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_is_vaksin" CHAR(1) NULL DEFAULT NULL,
	"mst_prod_imunisasi_mpi_kode" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_tgl_vaksin" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_status_pemberian_gaji" CHAR(1) NOT NULL,
	"mpg_nama_npwp" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"mpg_userinsert" BIGINT NULL DEFAULT NULL,
	"mpg_no_karpeg" VARCHAR(30) NULL DEFAULT NULL,
	"mpg_no_nidk" VARCHAR(30) NULL DEFAULT NULL,
	"mpg_id_ihs" VARCHAR(100) NULL DEFAULT NULL,
	"set_file_shar_serv_sfsserv_kod" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_sub_tipe_pegawai" VARCHAR(5) NULL DEFAULT NULL,
	"mpg_tgl_vaksin_hepatitis_b" VARCHAR(100) NULL DEFAULT NULL,
	"mpg_foto_2" BYTEA NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_pendonor_darah
CREATE TABLE IF NOT EXISTS "mst_pendonor_darah" (
	"mpd_no_kartu" VARCHAR(15) NOT NULL,
	"mpd_nama_pendonor" VARCHAR(100) NOT NULL,
	"mpd_tgldaftar" TIMESTAMP NOT NULL,
	"mpd_userdaftar" BIGINT NOT NULL,
	"mpd_tmp_lhr" VARCHAR(100) NULL DEFAULT NULL,
	"mpd_tgl_lhr" TIMESTAMP NULL DEFAULT NULL,
	"mpd_gender" CHAR(1) NOT NULL,
	"mpd_notelp" VARCHAR(30) NULL DEFAULT NULL,
	"mpd_noident" VARCHAR(30) NULL DEFAULT NULL,
	"mpd_status_wni" CHAR(1) NOT NULL,
	"mpd_alamat" VARCHAR(100) NULL DEFAULT NULL,
	"mpd_rt" VARCHAR(5) NULL DEFAULT NULL,
	"mpd_rw" VARCHAR(5) NULL DEFAULT NULL,
	"mpd_kodepos" VARCHAR(10) NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_pekerjaan_rpk_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mpd_lastupdate" TIMESTAMP NOT NULL,
	"mpd_userupdate" BIGINT NOT NULL,
	"mpd_is_pegawai_rs" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mpd_catatan" VARCHAR(255) NULL DEFAULT NULL,
	"mpd_file_photo" VARCHAR(100) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_petugas" VARCHAR(5) NULL DEFAULT NULL,
	"mpd_rhesus" CHAR(1) NULL DEFAULT NULL,
	"mpd_is_cekal_permanen" CHAR(1) NULL DEFAULT NULL,
	"mpd_alasan_cekal_permanen" VARCHAR(1000) NULL DEFAULT NULL,
	"ref_als_cekal_dnr_drh_racdd_kd" VARCHAR(3) NULL DEFAULT NULL,
	PRIMARY KEY ("mpd_no_kartu")
);
CREATE INDEX IF NOT EXISTS "mst_pendonor_darah_mpd_noident_idx" ON "mst_pendonor_darah" ("mpd_noident");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_penerima_donor_uptd
CREATE TABLE IF NOT EXISTS "mst_penerima_donor_uptd" (
	"mpdu_kode" VARCHAR(10) NOT NULL,
	"mpdu_is_pasien_rs" CHAR(1) NOT NULL,
	"mpdu_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"mpdu_nama" VARCHAR(100) NULL DEFAULT NULL,
	"mpdu_tmp_lhr" VARCHAR(100) NULL DEFAULT NULL,
	"mpdu_tgl_lhr" TIMESTAMP NULL DEFAULT NULL,
	"mpdu_gender" CHAR(1) NOT NULL,
	"mpdu_notelp" VARCHAR(30) NULL DEFAULT NULL,
	"mpdu_noident" VARCHAR(30) NULL DEFAULT NULL,
	"mpdu_alamat" VARCHAR(500) NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(5) NOT NULL,
	"mpdu_insertdate" TIMESTAMP NOT NULL,
	"mpdu_userinsert" BIGINT NOT NULL,
	"mpdu_lastupdate" TIMESTAMP NOT NULL,
	"mpdu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("mpdu_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_ppkrs
CREATE TABLE IF NOT EXISTS "mst_ppkrs" (
	"mppkrs_kode" VARCHAR(10) NOT NULL,
	"mppkrs_nama" VARCHAR(200) NULL DEFAULT NULL,
	"mppkrs_alamat" VARCHAR(1000) NULL DEFAULT NULL,
	"mppkrs_notelp" VARCHAR(50) NULL DEFAULT NULL,
	"mppkrs_cp" VARCHAR(50) NULL DEFAULT NULL,
	"mppkrs_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mppkrs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mppkrs_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_jenis_ppk_rjppk_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mppkrs_kode_kemenkes" VARCHAR(25) NULL DEFAULT NULL,
	"mppkrs_is_bpjs" CHAR(1) NOT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"mppkrs_email" VARCHAR(100) NULL DEFAULT NULL,
	"mppkrs_kode_ahs" VARCHAR(30) NULL DEFAULT NULL,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("mppkrs_kode")
);
CREATE INDEX IF NOT EXISTS "MPPKRS_KODE_KEMENKES" ON "mst_ppkrs" ("mppkrs_kode_kemenkes");
CREATE INDEX IF NOT EXISTS "MPPKRS_RJPPK_KODE" ON "mst_ppkrs" ("ref_jenis_ppk_rjppk_kode");
CREATE INDEX IF NOT EXISTS "MPPKRS_RKO_KODE" ON "mst_ppkrs" ("ref_kotakab_rko_kode");
CREATE INDEX IF NOT EXISTS "MPPKRS_RPR_KODE" ON "mst_ppkrs" ("ref_propinsi_rpr_kode");
CREATE INDEX IF NOT EXISTS "NAMA_PPK_IDX" ON "mst_ppkrs" ("mppkrs_nama");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_privileges
CREATE TABLE IF NOT EXISTS "mst_privileges" (
	"mp_id" INTEGER NOT NULL,
	"mp_nama" VARCHAR(100) NOT NULL,
	"mst_modul_mm_id" INTEGER NOT NULL,
	PRIMARY KEY ("mp_id")
);
CREATE INDEX IF NOT EXISTS "MST_MODUL_MM_ID" ON "mst_privileges" ("mst_modul_mm_id");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_produk
CREATE TABLE IF NOT EXISTS "mst_produk" (
	"mpro_kode" VARCHAR(10) NOT NULL,
	"mpro_nama" VARCHAR(500) NULL DEFAULT NULL,
	"mpro_parent" VARCHAR(10) NULL DEFAULT NULL,
	"mpro_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mpro_isgeneral" CHAR(1) NULL DEFAULT NULL,
	"mpro_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mpro_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_kategori_ply_rkpl_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mpro_isgroup" CHAR(1) NULL DEFAULT NULL,
	"ref_klas_tind_rktind_kode" VARCHAR(5) NOT NULL,
	"mpro_tipe_tind" VARCHAR(2) NULL DEFAULT NULL,
	"mpro_input_manual" CHAR(1) NULL DEFAULT NULL,
	"ref_frm_tnd_rftind_kd" VARCHAR(100) NULL DEFAULT NULL,
	"mpro_is_adjust_jsrs" CHAR(1) NULL DEFAULT NULL,
	"mpro_is_adjust_jsbhp" CHAR(1) NULL DEFAULT NULL,
	"mpro_is_adjust_jsalat" CHAR(1) NULL DEFAULT NULL,
	"mpro_is_adjust_jpoperator" CHAR(1) NULL DEFAULT NULL,
	"mpro_is_adjust_jpanesthesi" CHAR(1) NULL DEFAULT NULL,
	"mpro_is_adjust_jpparamedik" CHAR(1) NOT NULL,
	"ref_jns_tenagakerja_kd" VARCHAR(100) NULL DEFAULT NULL,
	"ref_waktu_tind_rwtind_kode" VARCHAR(2) NOT NULL,
	"mst_keg_logb_mkl_kode" VARCHAR(10) NULL DEFAULT NULL,
	"ref_komp_trf_ina_rktina_kode" VARCHAR(2) NULL DEFAULT NULL,
	"mpro_nama_en" VARCHAR(500) NULL DEFAULT NULL,
	"mst_prod_mpro_kd_remun_reg" VARCHAR(10) NULL DEFAULT NULL,
	"mst_prod_mpro_kod_remun_khu" VARCHAR(10) NULL DEFAULT NULL,
	"mpro_is_produk_remun" CHAR(1) NOT NULL,
	"mpro_kode_bridging_kemkes" VARCHAR(100) NULL DEFAULT NULL,
	"mpro_is_tind_paket" CHAR(1) NOT NULL,
	"mpro_label" VARCHAR(5) NULL DEFAULT NULL,
	"mpro_nama_bridging_kemkes" VARCHAR(300) NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("mpro_kode")
);
CREATE INDEX IF NOT EXISTS "MPRO_MKL_KODE" ON "mst_produk" ("mst_keg_logb_mkl_kode");
CREATE INDEX IF NOT EXISTS "MPRO_PARENT" ON "mst_produk" ("mpro_parent");
CREATE INDEX IF NOT EXISTS "MPRO_RFTIND_KODE" ON "mst_produk" ("ref_frm_tnd_rftind_kd");
CREATE INDEX IF NOT EXISTS "MPRO_RKPL_KODE" ON "mst_produk" ("ref_kategori_ply_rkpl_kode");
CREATE INDEX IF NOT EXISTS "MPRO_RKTIND_KODE" ON "mst_produk" ("ref_klas_tind_rktind_kode");
CREATE INDEX IF NOT EXISTS "MPRO_TIPE_TIND" ON "mst_produk" ("mpro_tipe_tind");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_produk_labu_darah
CREATE TABLE IF NOT EXISTS "mst_produk_labu_darah" (
	"mplabu_mpro_kode" VARCHAR(10) NOT NULL,
	"mplabu_is_detail" CHAR(1) NULL DEFAULT NULL,
	"mplabu_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mplabu_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mplabu_userupdate" BIGINT NULL DEFAULT NULL,
	"mplabu_nourut" BIGINT NULL DEFAULT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(1000) NULL DEFAULT NULL,
	PRIMARY KEY ("mplabu_mpro_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_rs
CREATE TABLE IF NOT EXISTS "mst_rs" (
	"mrs_id" BIGINT NOT NULL,
	"mrs_kode" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_nama" VARCHAR(60) NULL DEFAULT NULL,
	"mrs_alamat" VARCHAR(256) NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL,
	"mrs_telp1" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_telp2" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_fax1" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_fax2" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_email" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_website" VARCHAR(50) NULL DEFAULT NULL,
	"mrs_sk_rs" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_tgl_skrs" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mrs_sk_dir" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_tgl_skdir" TIMESTAMP NULL DEFAULT NULL,
	"ref_jenis_rs_rjrs_kode" VARCHAR(25) NULL DEFAULT NULL,
	"ref_kelas_rs_rkrs_kode" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_jmlbed_vvip" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_jmlbed_vip" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_jmlbed_utama" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_jmlbed_i" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_jmlbed_ii" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_jmlbed_iii" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_jml_smf" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_jml_instalasi" VARCHAR(25) NULL DEFAULT NULL,
	"mrs_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mrs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mrs_userupdate" BIGINT NULL DEFAULT NULL,
	"mrs_kota" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_kota_lain" VARCHAR(30) NULL DEFAULT NULL,
	"mrs_file_logo" VARCHAR(256) NULL DEFAULT NULL,
	"mrs_kode_anggaran" VARCHAR(10) NULL DEFAULT NULL,
	"mrs_kode_unit_org" VARCHAR(10) NULL DEFAULT NULL,
	"mrs_nama_unit_org" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_kode_institusi" VARCHAR(10) NULL DEFAULT NULL,
	"mrs_nama_institusi" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_kode_lokasi_angg" VARCHAR(10) NULL DEFAULT NULL,
	"mrs_npwp" VARCHAR(20) NULL DEFAULT NULL,
	"mrs_kode_wilayah" VARCHAR(10) NULL DEFAULT NULL,
	"mrs_status_pengelolaan_aset" CHAR(1) NOT NULL,
	"mrs_kode_unit_aset" VARCHAR(10) NULL DEFAULT NULL,
	"mrs_kode_tarif_inacbg" VARCHAR(5) NULL DEFAULT NULL,
	"mrs_kode_surat" VARCHAR(10) NULL DEFAULT NULL,
	"mrs_label_rs" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_nama_npwp" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_jmlbed_igd" BIGINT NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"mrs_telp_humas" VARCHAR(30) NULL DEFAULT NULL,
	"mrs_sk_oleh" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_sk_sifat" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_sk_masa_berlaku" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_nama_penyelenggara_rs" VARCHAR(100) NULL DEFAULT NULL,
	"mrs_luas_tanah" NUMERIC(10,2) NULL DEFAULT NULL,
	"mrs_luas_bangunan" NUMERIC(10,2) NULL DEFAULT NULL,
	"mrs_jmlbed_igd_cov" BIGINT NULL DEFAULT NULL,
	"mrs_id_induk" BIGINT NULL DEFAULT NULL,
	"mrs_is_id_rs_default" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("mrs_id")
);
CREATE INDEX IF NOT EXISTS "MRS_MPG_KODE" ON "mst_rs" ("mst_pegawai_mpg_kode");
CREATE INDEX IF NOT EXISTS "MRS_RJRS_KODE" ON "mst_rs" ("ref_jenis_rs_rjrs_kode");
CREATE INDEX IF NOT EXISTS "MRS_RKL_KODE" ON "mst_rs" ("ref_kelurahan_rkl_kode");
CREATE INDEX IF NOT EXISTS "MRS_RKRS_KODE" ON "mst_rs" ("ref_kelas_rs_rkrs_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_ruang
CREATE TABLE IF NOT EXISTS "mst_ruang" (
	"msr_kode" VARCHAR(10) NOT NULL,
	"msr_nama" VARCHAR(100) NULL DEFAULT NULL,
	"msr_lantai" BIGINT NULL DEFAULT NULL,
	"msr_stat_rwtgab" CHAR(1) NULL DEFAULT NULL,
	"msr_isaktif" CHAR(1) NULL DEFAULT NULL,
	"msr_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"msr_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_ply_gedung_mpge_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_fungsi_ruang_rfr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(6) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_unit_msu_kode" VARCHAR(10) NULL DEFAULT NULL,
	"msr_label" VARCHAR(5) NULL DEFAULT NULL,
	"mst_unit_inst_mins_kd_ref" VARCHAR(10) NULL DEFAULT NULL,
	"msr_is_via_reservasi" CHAR(1) NULL DEFAULT NULL,
	"msr_notelp" VARCHAR(30) NULL DEFAULT NULL,
	"msr_is_allow_fast_track" CHAR(1) NOT NULL,
	"msr_is_infeksius" CHAR(1) NOT NULL,
	"msr_is_allow_titip" CHAR(1) NOT NULL,
	"msr_is_airbone" CHAR(1) NOT NULL,
	"msr_jml_bed_sk" BIGINT NULL DEFAULT NULL,
	"msr_no_sk" VARCHAR(100) NULL DEFAULT NULL,
	"ref_jns_kmr_kemk_rjkk_kode" VARCHAR(2) NULL DEFAULT NULL,
	"msr_ip_komputer_eprens" VARCHAR(1000) NULL DEFAULT NULL,
	"msr_id_ihs" VARCHAR(100) NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("msr_kode")
);
CREATE INDEX IF NOT EXISTS "MSR_MINS_KD_REF" ON "mst_ruang" ("mst_unit_inst_mins_kd_ref");
CREATE INDEX IF NOT EXISTS "MSR_MINS_KODE" ON "mst_ruang" ("mst_unit_instalasi_mins_kode");
CREATE INDEX IF NOT EXISTS "MSR_MPGE_KODE" ON "mst_ruang" ("mst_ply_gedung_mpge_kode");
CREATE INDEX IF NOT EXISTS "MSR_MPG_KODE" ON "mst_ruang" ("mst_pegawai_mpg_kode");
CREATE INDEX IF NOT EXISTS "MSR_MSMF_KODE" ON "mst_ruang" ("mst_smf_msmf_kode");
CREATE INDEX IF NOT EXISTS "MSR_MSU_KODE" ON "mst_ruang" ("mst_unit_msu_kode");
CREATE INDEX IF NOT EXISTS "MSR_RFR_KODE" ON "mst_ruang" ("ref_fungsi_ruang_rfr_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_ruang_rs
CREATE TABLE IF NOT EXISTS "mst_ruang_rs" (
	"msrrs_kode" VARCHAR(50) NOT NULL,
	"msrrs_nama" VARCHAR(100) NOT NULL,
	"msrrs_kode_invent" VARCHAR(50) NOT NULL,
	"mst_gedung_mpge_kode" VARCHAR(5) NULL DEFAULT NULL,
	"msrrs_lantai" BIGINT NULL DEFAULT NULL,
	"ref_fungsi_ruang_rfr_kode" VARCHAR(5) NOT NULL,
	"mst_unit_msu_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_peg_mpg_kode_pj" VARCHAR(5) NULL DEFAULT NULL,
	"mst_peg_mpg_kode_kepala" VARCHAR(5) NULL DEFAULT NULL,
	"msrrs_isaktif" CHAR(1) NOT NULL,
	"msrrs_insertdate" TIMESTAMP NOT NULL,
	"msrrs_userinsert" BIGINT NOT NULL,
	"msrrs_lastupdate" TIMESTAMP NOT NULL,
	"msrrs_userupdate" BIGINT NOT NULL,
	"msrrs_parent" VARCHAR(50) NULL DEFAULT NULL,
	"msrrs_kapasitas" BIGINT NULL DEFAULT NULL,
	"msrrs_photo" VARCHAR(1000) NULL DEFAULT NULL,
	"msrrs_ip_finger" VARCHAR(20) NULL DEFAULT NULL,
	"msrrs_panjang" NUMERIC(17,2) NULL DEFAULT NULL,
	"msrrs_lebar" NUMERIC(17,2) NULL DEFAULT NULL,
	"msrrs_tinggi" NUMERIC(17,2) NULL DEFAULT NULL,
	"msrrs_luas" NUMERIC(17,2) NULL DEFAULT NULL,
	"msrrs_kode_bagian" VARCHAR(20) NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("msrrs_kode")
);
CREATE INDEX IF NOT EXISTS "MSRRS_KODE_INVENT" ON "mst_ruang_rs" ("msrrs_kode_invent");
CREATE INDEX IF NOT EXISTS "MSRRS_MPGE_KODE" ON "mst_ruang_rs" ("mst_gedung_mpge_kode");
CREATE INDEX IF NOT EXISTS "MSRRS_MPG_KODE_KEPALA" ON "mst_ruang_rs" ("mst_peg_mpg_kode_kepala");
CREATE INDEX IF NOT EXISTS "MSRRS_MPG_KODE_PJ" ON "mst_ruang_rs" ("mst_peg_mpg_kode_pj");
CREATE INDEX IF NOT EXISTS "MSRRS_MSU_KODE" ON "mst_ruang_rs" ("mst_unit_msu_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_setting_general
CREATE TABLE IF NOT EXISTS "mst_setting_general" (
	"msg_id" BIGINT NOT NULL,
	"msg_nama" VARCHAR(60) NULL DEFAULT NULL,
	"msg_value" VARCHAR(4000) NULL DEFAULT NULL,
	"msg_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"msg_userupdate" BIGINT NULL DEFAULT NULL,
	"msg_keterangan" VARCHAR(1000) NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("msg_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_smf
CREATE TABLE IF NOT EXISTS "mst_smf" (
	"msmf_kode" VARCHAR(5) NOT NULL,
	"msmf_nama" VARCHAR(60) NOT NULL,
	"msmf_deskripsi" VARCHAR(100) NULL DEFAULT NULL,
	"msmf_isaktif" CHAR(1) NOT NULL,
	"msmf_lastupdate" TIMESTAMP NOT NULL,
	"msmf_userupdate" BIGINT NOT NULL,
	"msmf_nama_lain" VARCHAR(60) NULL DEFAULT NULL,
	"mst_unit_msu_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_smf_msmf_kode_lain" VARCHAR(100) NULL DEFAULT NULL,
	"msmf_kode_ahs" VARCHAR(5) NULL DEFAULT NULL,
	"msmf_label" VARCHAR(10) NULL DEFAULT NULL,
	"msmf_no_kontak" VARCHAR(30) NULL DEFAULT NULL,
	"msmf_is_allow_emr_instr_cppt" CHAR(1) NOT NULL,
	"msmf_id_telegram" BIGINT NULL DEFAULT NULL,
	"msmf_parent" VARCHAR(5) NULL DEFAULT NULL,
	"msmf_status_remun" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("msmf_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_tab_utama
CREATE TABLE IF NOT EXISTS "mst_tab_utama" (
	"mtu_kode" VARCHAR(5) NOT NULL,
	"mtu_nama" VARCHAR(100) NULL DEFAULT NULL,
	"mst_modul_mm_id" BIGINT NULL DEFAULT NULL,
	"mtu_nourut" BIGINT NULL DEFAULT NULL,
	"mtu_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mtu_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mtu_userupdate" BIGINT NULL DEFAULT NULL,
	"mtu_is_perlu_verif" CHAR(1) NULL DEFAULT NULL,
	"mtu_is_auto_input_log" CHAR(1) NOT NULL,
	"mst_keg_logb_mkl_kode" VARCHAR(100) NULL DEFAULT NULL,
	"mst_unit_inst_mins_kode" VARCHAR(4000) NULL DEFAULT NULL,
	"ref_jns_tngkrj_rjktk_kode" VARCHAR(100) NULL DEFAULT NULL,
	"mst_smf_msmf_kode" VARCHAR(100) NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_tempat_cooler_barang_rs
CREATE TABLE IF NOT EXISTS "mst_tempat_cooler_barang_rs" (
	"mtcbrs_kode" VARCHAR(5) NOT NULL,
	"mtcbrs_label" VARCHAR(30) NOT NULL,
	"mtcbrs_nama" VARCHAR(100) NOT NULL,
	"mst_barang_mb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"mtcbrs_peruntukan" CHAR(1) NOT NULL,
	"mtcbrs_jml_rak" BIGINT NULL DEFAULT NULL,
	"mtcbrs_isaktif" CHAR(1) NOT NULL,
	"mtcbrs_insertdate" TIMESTAMP NOT NULL,
	"mtcbrs_userinsert" BIGINT NOT NULL,
	"mtcbrs_lastupdate" TIMESTAMP NOT NULL,
	"mtcbrs_userupdate" BIGINT NOT NULL,
	"mtcbrs_nama_ruang" VARCHAR(200) NULL DEFAULT NULL,
	"mtcbrs_no_inventaris" VARCHAR(60) NULL DEFAULT NULL,
	PRIMARY KEY ("mtcbrs_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.mst_unit
CREATE TABLE IF NOT EXISTS "mst_unit" (
	"msu_kode" VARCHAR(10) NOT NULL,
	"msu_nama" VARCHAR(100) NULL DEFAULT NULL,
	"msu_tglsk" TIMESTAMP NULL DEFAULT NULL,
	"msu_alamat" VARCHAR(255) NULL DEFAULT NULL,
	"msu_telp" VARCHAR(15) NULL DEFAULT NULL,
	"msu_fax" VARCHAR(15) NULL DEFAULT NULL,
	"msu_website" VARCHAR(60) NULL DEFAULT NULL,
	"msu_email" VARCHAR(60) NULL DEFAULT NULL,
	"msu_parent" VARCHAR(10) NULL DEFAULT NULL,
	"msu_isaktif" CHAR(1) NULL DEFAULT NULL,
	"msu_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"msu_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"msu_ext" VARCHAR(10) NULL DEFAULT NULL,
	"ref_jns_jb_str_rjjabs_kode" VARCHAR(25) NULL DEFAULT NULL,
	"msu_label_surat" VARCHAR(15) NULL DEFAULT NULL,
	"msu_kode_warna" VARCHAR(100) NULL DEFAULT NULL,
	"msu_is_default_terima_srt_rs" CHAR(1) NOT NULL,
	"msu_is_satker_penerima_surat" CHAR(1) NOT NULL,
	"ref_jn_jb_fng_rjjabf_kode" VARCHAR(25) NULL DEFAULT NULL,
	"msu_jenis_unit" CHAR(1) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_sekdir" VARCHAR(5) NULL DEFAULT NULL,
	"msu_is_ttd_surat_keluar" CHAR(1) NOT NULL,
	"msu_loc_kode" VARCHAR(4000) NULL DEFAULT NULL,
	"msu_label" VARCHAR(100) NULL DEFAULT NULL,
	"msu_id_ihs" VARCHAR(100) NULL DEFAULT NULL,
	"msu_area_mesin_presensi" CHAR(1) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_tt_cuti" VARCHAR(5) NULL DEFAULT NULL,
	"msu_qrcode" VARCHAR(15) NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	"msu_kode_bmn" VARCHAR(20) NULL DEFAULT NULL,
	PRIMARY KEY ("msu_kode")
);
CREATE INDEX IF NOT EXISTS "MSU_MPG_KODE" ON "mst_unit" ("mst_pegawai_mpg_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_unit_instalasi
CREATE TABLE IF NOT EXISTS "mst_unit_instalasi" (
	"mins_kode" VARCHAR(6) NOT NULL,
	"mins_nama" VARCHAR(100) NULL DEFAULT NULL,
	"mins_label" VARCHAR(60) NULL DEFAULT NULL,
	"mins_deskripsi" VARCHAR(255) NULL DEFAULT NULL,
	"mins_resetno" VARCHAR(10) NULL DEFAULT NULL,
	"mins_resetkwi" VARCHAR(10) NULL DEFAULT NULL,
	"mins_parent" VARCHAR(5) NULL DEFAULT NULL,
	"mins_level" CHAR(1) NULL DEFAULT NULL,
	"mins_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mins_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mins_userupdate" BIGINT NULL DEFAULT NULL,
	"mins_jenis_instalasi" VARCHAR(5) NULL DEFAULT NULL,
	"mins_msu_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mins_msmf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mins_backdate_reg" CHAR(1) NULL DEFAULT NULL,
	"mins_backdate_ply" CHAR(1) NULL DEFAULT NULL,
	"mins_backdate_byr" CHAR(1) NULL DEFAULT NULL,
	"mins_validate_byr" CHAR(1) NULL DEFAULT NULL,
	"mins_status_byr" CHAR(1) NULL DEFAULT NULL,
	"mins_status_bridging" CHAR(1) NULL DEFAULT NULL,
	"mins_backdate_rujukan" BIGINT NULL DEFAULT NULL,
	"set_gd_sgbrgm_kd_default" VARCHAR(25) NULL DEFAULT NULL,
	"ref_cara_bayar_rcb_kode_exc" VARCHAR(1000) NULL DEFAULT NULL,
	"mins_resetkunj" VARCHAR(10) NULL DEFAULT NULL,
	"mins_max_backdate_ply" BIGINT NULL DEFAULT NULL,
	"mins_is_reservasi_non_umum" CHAR(1) NULL DEFAULT NULL,
	"mins_status_byr_otomatis" CHAR(1) NULL DEFAULT NULL,
	"mins_image" VARCHAR(100) NULL DEFAULT NULL,
	"mins_no_urut_tampil" BIGINT NULL DEFAULT NULL,
	"mins_is_pilih_dokter" CHAR(1) NOT NULL,
	"mins_jenis_shift" CHAR(1) NULL DEFAULT NULL,
	"mins_loc_kode" VARCHAR(4000) NULL DEFAULT NULL,
	"mins_is_lihat_jadwal" CHAR(1) NOT NULL,
	"mins_is_dokter_tampil" CHAR(1) NULL DEFAULT NULL,
	"mins_max_regirj_with_reservasi" BIGINT NOT NULL,
	"mins_is_tampil_no_urut_rsv" CHAR(1) NOT NULL,
	"mins_is_transfer_tag_rujukan" CHAR(1) NOT NULL,
	"mins_status_ganti_dokter_rsv" CHAR(1) NULL DEFAULT NULL,
	"mins_nama_en" VARCHAR(100) NULL DEFAULT NULL,
	"mins_is_emr" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_pj" VARCHAR(5) NULL DEFAULT NULL,
	"mins_loc_kode_default" VARCHAR(4000) NULL DEFAULT NULL,
	"mins_notelp_pic_pelayanan" VARCHAR(100) NULL DEFAULT NULL,
	"mins_kode_ahs" VARCHAR(10) NULL DEFAULT NULL,
	"mins_status_cetak_skdp" CHAR(1) NULL DEFAULT NULL,
	"mins_status_no_urut_tampil" CHAR(1) NOT NULL,
	"mins_is_tujuan_sisrute" CHAR(1) NULL DEFAULT NULL,
	"mins_ip_antrian" VARCHAR(15) NULL DEFAULT NULL,
	"mins_allow_reserv_by_produk" CHAR(1) NOT NULL,
	"mins_pola_hitung_remun" CHAR(1) NOT NULL,
	"mins_model_esign_dpjp" CHAR(1) NOT NULL,
	"mins_id_ihs" VARCHAR(100) NULL DEFAULT NULL,
	"mins_kelompok_jasa" CHAR(1) NULL DEFAULT NULL,
	"mins_qrcode" VARCHAR(15) NULL DEFAULT NULL,
	"mins_no_urut_mulai" BIGINT NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	"mins_area_rs" CHAR(1) NOT NULL,
	PRIMARY KEY ("mins_kode")
);
CREATE INDEX IF NOT EXISTS "MINS_MSU_KODE" ON "mst_unit_instalasi" ("mins_msu_kode");
CREATE INDEX IF NOT EXISTS "MINS_SGBRGM_KD" ON "mst_unit_instalasi" ("set_gd_sgbrgm_kd_default");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_uptd
CREATE TABLE IF NOT EXISTS "mst_uptd" (
	"muptd_kode" VARCHAR(10) NOT NULL,
	"muptd_nama" VARCHAR(100) NOT NULL,
	"muptd_alamat" VARCHAR(1000) NULL DEFAULT NULL,
	"muptd_notelp" VARCHAR(30) NULL DEFAULT NULL,
	"muptd_cp" VARCHAR(100) NULL DEFAULT NULL,
	"muptd_isaktif" CHAR(1) NOT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"muptd_lastupdate" TIMESTAMP NOT NULL,
	"muptd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("muptd_kode")
);
CREATE INDEX IF NOT EXISTS "MUPTD_RKO_KODE" ON "mst_uptd" ("ref_kotakab_rko_kode");
CREATE INDEX IF NOT EXISTS "MUPTD_RPR_KODE" ON "mst_uptd" ("ref_propinsi_rpr_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.mst_user
CREATE TABLE IF NOT EXISTS "mst_user" (
	"mu_userid" BIGINT NOT NULL,
	"mu_username" VARCHAR(100) NULL DEFAULT NULL,
	"mu_password" VARCHAR(60) NULL DEFAULT NULL,
	"mu_namalengkap" VARCHAR(100) NULL DEFAULT NULL,
	"mst_group_mg_id" BIGINT NULL DEFAULT NULL,
	"mu_isaktif" CHAR(1) NULL DEFAULT NULL,
	"mu_islogin" CHAR(1) NULL DEFAULT NULL,
	"mu_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mu_userupdate" BIGINT NULL DEFAULT NULL,
	"mu_email" VARCHAR(60) NULL DEFAULT NULL,
	"mst_unit_msu_kode" VARCHAR(4000) NULL DEFAULT NULL,
	"mst_peg_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mu_confirm" CHAR(1) NULL DEFAULT NULL,
	"mst_peg_res_mpres_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mu_is_resident" CHAR(1) NOT NULL,
	"mu_lastlogin" TIMESTAMP NULL DEFAULT NULL,
	"mu_lastactivity" TIMESTAMP NULL DEFAULT NULL,
	"mu_ip_login" VARCHAR(20) NULL DEFAULT NULL,
	"mu_is_allow_akses_luar" CHAR(1) NOT NULL,
	"mu_new_password" CHAR(60) NULL DEFAULT NULL,
	"mu_lastupdate_password" TIMESTAMP NULL DEFAULT NULL,
	"mu_is_peneliti" CHAR(1) NULL DEFAULT NULL,
	"mu_no_identitas_peneliti" VARCHAR(30) NULL DEFAULT NULL,
	"mst_peg_mpg_kode_dpjp" VARCHAR(5) NULL DEFAULT NULL,
	"mst_ruang_periksa_mrp_kode" VARCHAR(10) NULL DEFAULT NULL,
	PRIMARY KEY ("mu_userid")
);
CREATE UNIQUE INDEX IF NOT EXISTS "MST_USER_PK" ON "mst_user" ("mu_userid");
CREATE UNIQUE INDEX IF NOT EXISTS "MU_USERNAME" ON "mst_user" ("mu_username");

-- Data exporting was unselected.

-- Dumping structure for table public.ref_agama
CREATE TABLE IF NOT EXISTS "ref_agama" (
	"rag_kode" VARCHAR(5) NOT NULL,
	"rag_nama" VARCHAR(30) NULL DEFAULT NULL,
	"rag_nourut" BIGINT NULL DEFAULT NULL,
	"rag_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rag_default" CHAR(1) NULL DEFAULT NULL,
	"rag_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rag_userupdate" BIGINT NULL DEFAULT NULL,
	"rag_kode_lain" VARCHAR(20) NULL DEFAULT NULL,
	PRIMARY KEY ("rag_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_alasan
CREATE TABLE IF NOT EXISTS "ref_alasan" (
	"rals_kode" VARCHAR(5) NOT NULL,
	"rals_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rals_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rals_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rals_userupdate" BIGINT NULL DEFAULT NULL,
	"rals_rjtrans_kode" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("rals_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_alasan_cekal_donor_darah
CREATE TABLE IF NOT EXISTS "ref_alasan_cekal_donor_darah" (
	"racdd_kode" VARCHAR(3) NOT NULL,
	"racdd_nama" VARCHAR(100) NOT NULL,
	"racdd_is_cekal_permanen" CHAR(1) NOT NULL,
	"racdd_lama_cekal" BIGINT NOT NULL,
	"racdd_isaktif" CHAR(1) NOT NULL,
	"racdd_lastupdate" TIMESTAMP NOT NULL,
	"racdd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("racdd_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_alat_uptd
CREATE TABLE IF NOT EXISTS "ref_alat_uptd" (
	"rau_kode" VARCHAR(2) NOT NULL,
	"rau_nama" VARCHAR(100) NOT NULL,
	"rau_isaktif" CHAR(1) NOT NULL,
	"rau_lastupdate" TIMESTAMP NOT NULL,
	"rau_userupdate" BIGINT NOT NULL,
	"rau_tipe" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("rau_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_antikogulan_labu_darah
CREATE TABLE IF NOT EXISTS "ref_antikogulan_labu_darah" (
	"rald_kode" VARCHAR(2) NOT NULL,
	"rald_nama" VARCHAR(100) NOT NULL,
	"rald_isaktif" CHAR(1) NOT NULL,
	"rald_lastupdate" TIMESTAMP NOT NULL,
	"rald_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rald_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_bahasa
CREATE TABLE IF NOT EXISTS "ref_bahasa" (
	"rbhs_kode" VARCHAR(5) NOT NULL,
	"rbhs_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rbhs_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rbhs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rbhs_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rbhs_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_cara_bayar
CREATE TABLE IF NOT EXISTS "ref_cara_bayar" (
	"rcb_kode" VARCHAR(10) NOT NULL,
	"rcb_nama" VARCHAR(255) NULL DEFAULT NULL,
	"rcb_group" CHAR(1) NULL DEFAULT NULL,
	"rcb_parent" VARCHAR(5) NULL DEFAULT NULL,
	"rcb_level" CHAR(1) NULL DEFAULT NULL,
	"rcb_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rcb_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rcb_userupdate" BIGINT NULL DEFAULT NULL,
	"rcb_allow_titip" CHAR(1) NULL DEFAULT NULL,
	"rcb_rsr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"rcb_status_diakui" CHAR(1) NULL DEFAULT NULL,
	"rcb_status_hitung" CHAR(1) NULL DEFAULT NULL,
	"rcb_tipe_jaminan" CHAR(1) NULL DEFAULT NULL,
	"rcb_maks_titip" BIGINT NULL DEFAULT NULL,
	"rcb_transfer_bayi" CHAR(1) NULL DEFAULT NULL,
	"rcb_no_urut" BIGINT NULL DEFAULT NULL,
	"rcb_is_gabung_tag" CHAR(1) NOT NULL,
	"rcb_kode_mapping" VARCHAR(10) NULL DEFAULT NULL,
	"rcb_is_tampil_apm" CHAR(1) NOT NULL,
	"rcb_status_jenis_pembayaran" CHAR(1) NOT NULL,
	"rcb_nama_en" VARCHAR(100) NULL DEFAULT NULL,
	"rcb_jenis_reservasi" CHAR(1) NOT NULL,
	"rcb_is_allow_reservasi" CHAR(1) NOT NULL,
	"rcb_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"rcb_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"rcb_jenis_penjamin" VARCHAR(30) NULL DEFAULT NULL,
	"rcb_penjamin" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("rcb_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_cetak_dok
CREATE TABLE IF NOT EXISTS "ref_cetak_dok" (
	"rcdok_kode" VARCHAR(50) NOT NULL,
	"rcdok_nama" VARCHAR(100) NULL DEFAULT NULL,
	"rcdok_tanda" VARCHAR(100) NULL DEFAULT NULL,
	"rcdok_isaktif" VARCHAR(1) NULL DEFAULT NULL,
	"rcdok_lastupdate" TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	"rcdok_userupdate" INTEGER NULL DEFAULT NULL,
	"rcdok_jml_cetak" NUMERIC NULL DEFAULT NULL,
	PRIMARY KEY ("rcdok_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_formasi_tindakan
CREATE TABLE IF NOT EXISTS "ref_formasi_tindakan" (
	"rftind_kode" VARCHAR(15) NOT NULL,
	"rftind_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rftind_jasa" BIGINT NULL DEFAULT NULL,
	"rftind_is_ply" CHAR(1) NULL DEFAULT NULL,
	"rftind_jenis_ply" VARCHAR(60) NULL DEFAULT NULL,
	"rftind_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rftind_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rftind_userupdate" BIGINT NULL DEFAULT NULL,
	"rftind_bagian" CHAR(1) NULL DEFAULT NULL,
	"rftind_is_dokter" CHAR(1) NULL DEFAULT NULL,
	"rftind_is_residen" CHAR(1) NULL DEFAULT NULL,
	"ref_jns_tngkrj_rjktk_kode" VARCHAR(100) NULL DEFAULT NULL,
	"rftind_is_billing" CHAR(1) NOT NULL,
	"rftind_is_supervisi_dokter" CHAR(1) NOT NULL,
	"rftind_is_tim_operasi" CHAR(1) NOT NULL,
	"rftind_status_assign_emr_cppt" CHAR(1) NOT NULL,
	PRIMARY KEY ("rftind_kode")
);
CREATE INDEX IF NOT EXISTS "REF_FORMASI_TINDAKAN2" ON "ref_formasi_tindakan" ("rftind_bagian");

-- Data exporting was unselected.

-- Dumping structure for table public.ref_goldar
CREATE TABLE IF NOT EXISTS "ref_goldar" (
	"rgd_kode" VARCHAR(3) NOT NULL,
	"rgd_nama" VARCHAR(30) NULL DEFAULT NULL,
	"rgd_nourut" BIGINT NULL DEFAULT NULL,
	"rgd_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rgd_default" CHAR(1) NULL DEFAULT NULL,
	"rgd_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rgd_userupdate" BIGINT NULL DEFAULT NULL,
	"rgd_kode_warna" VARCHAR(25) NULL DEFAULT NULL,
	PRIMARY KEY ("rgd_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_grade_uji_golongan_darah
CREATE TABLE IF NOT EXISTS "ref_grade_uji_golongan_darah" (
	"rgugd_kode" VARCHAR(2) NOT NULL,
	"rgugd_nama" VARCHAR(100) NOT NULL,
	"rgugd_urutan" BIGINT NOT NULL,
	"rgugd_isaktif" CHAR(1) NOT NULL,
	"rgugd_lastupdate" TIMESTAMP NOT NULL,
	"rgugd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rgugd_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_grade_uji_serasi
CREATE TABLE IF NOT EXISTS "ref_grade_uji_serasi" (
	"rgus_kode" VARCHAR(2) NOT NULL,
	"rgus_nama" VARCHAR(100) NOT NULL,
	"rgus_urutan" BIGINT NOT NULL,
	"rgus_isaktif" CHAR(1) NOT NULL,
	"rgus_lastupdate" TIMESTAMP NOT NULL,
	"rgus_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rgus_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_jenis_darah
CREATE TABLE IF NOT EXISTS "ref_jenis_darah" (
	"rjdrh_kode" VARCHAR(20) NOT NULL,
	"rjdrh_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rjdrh_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rjdrh_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rjdrh_userupdate" BIGINT NULL DEFAULT NULL,
	"rjdrh_jenis_waktu" CHAR(1) NULL DEFAULT NULL,
	"rjdrh_masa_ed" BIGINT NULL DEFAULT NULL,
	"rjdrh_is_metode_apheresis" CHAR(1) NOT NULL,
	"rjdrh_parent" VARCHAR(20) NULL DEFAULT NULL,
	"rjdrh_level" BIGINT NULL DEFAULT NULL,
	"rjdrh_is_tambah_kantong" CHAR(1) NOT NULL,
	"rjdrh_kode_wash" VARCHAR(20) NULL DEFAULT NULL,
	"rjdrh_label_suhu" VARCHAR(100) NULL DEFAULT NULL,
	"rjdrh_kriteria_tgl_ed" CHAR(1) NULL DEFAULT NULL,
	"rjdrh_singkatan" VARCHAR(10) NULL DEFAULT NULL,
	"rjdrh_berat_jenis" NUMERIC(7,3) NULL DEFAULT NULL,
	"rjdrh_jenis" CHAR(1) NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_jenis_indikasi_transfusi
CREATE TABLE IF NOT EXISTS "ref_jenis_indikasi_transfusi" (
	"rjit_kode" VARCHAR(2) NOT NULL,
	"rjit_nama" VARCHAR(100) NOT NULL,
	"rjit_isaktif" CHAR(1) NOT NULL,
	"rjit_lastupdate" TIMESTAMP NOT NULL,
	"rjit_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rjit_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_jenis_kamar_kemkes
CREATE TABLE IF NOT EXISTS "ref_jenis_kamar_kemkes" (
	"rjkk_kode" VARCHAR(2) NOT NULL,
	"rjkk_nama" VARCHAR(100) NOT NULL,
	"rjkk_kode_lain" VARCHAR(3) NULL DEFAULT NULL,
	"rjkk_isaktif" CHAR(1) NOT NULL DEFAULT '1',
	"rjkk_lastupdate" TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	"rjkk_userupdate" INTEGER NOT NULL,
	"rjkk_is_laporan_rl" CHAR(1) NOT NULL DEFAULT '1',
	PRIMARY KEY ("rjkk_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_jenis_kantong_uptd
CREATE TABLE IF NOT EXISTS "ref_jenis_kantong_uptd" (
	"rjku_kode" VARCHAR(3) NOT NULL,
	"rjku_nama" VARCHAR(100) NOT NULL,
	"rjku_isdefault" CHAR(1) NOT NULL,
	"rjku_isaktif" CHAR(1) NOT NULL,
	"rjku_lastupdate" TIMESTAMP NOT NULL,
	"rjku_userupdate" BIGINT NOT NULL,
	"rjku_jumlah" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rjku_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_jenis_ketenagakerjaan
CREATE TABLE IF NOT EXISTS "ref_jenis_ketenagakerjaan" (
	"rjktk_kode" VARCHAR(3) NOT NULL,
	"rjktk_nama" VARCHAR(100) NULL DEFAULT NULL,
	"rjktk_tipe" CHAR(1) NULL DEFAULT NULL,
	"rjktk_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rjktk_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rjktk_userupdate" BIGINT NULL DEFAULT NULL,
	"rjktk_parent" VARCHAR(3) NULL DEFAULT NULL,
	"mst_kat_pst_diklat_mkpd_kode" VARCHAR(3) NULL DEFAULT NULL,
	"ref_kat_ketngkerja_rkatk_kode" VARCHAR(2) NULL DEFAULT NULL,
	"rjktk_is_profesi" CHAR(1) NOT NULL,
	"ref_kel_ppa_rkppa_kode" VARCHAR(2) NULL DEFAULT NULL,
	"rjktk_kel_ketenagakerjaan" VARCHAR(2) NULL DEFAULT NULL,
	"ref_kel_ppa_rkppa_kode_lain" VARCHAR(2) NULL DEFAULT NULL,
	"rjktk_mdui_jenis" CHAR(1) NULL DEFAULT NULL,
	"rjktk_min_tingkat_pendidikan" BIGINT NULL DEFAULT NULL,
	"rjktk_jenis_remun" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("rjktk_kode")
);
CREATE INDEX IF NOT EXISTS "RJKTK_MKPD_KODE" ON "ref_jenis_ketenagakerjaan" ("mst_kat_pst_diklat_mkpd_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.ref_jenis_rs
CREATE TABLE IF NOT EXISTS "ref_jenis_rs" (
	"rjrs_kode" VARCHAR(25) NOT NULL,
	"rjrs_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rjrs_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rjrs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rjrs_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rjrs_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_kategori_berita_rs
CREATE TABLE IF NOT EXISTS "ref_kategori_berita_rs" (
	"rkbrs_kode" VARCHAR(2) NOT NULL,
	"rkbrs_nama" VARCHAR(100) NOT NULL,
	"rkbrs_nourut" BIGINT NOT NULL,
	"rkbrs_isaktif" CHAR(1) NOT NULL,
	"rkbrs_default" CHAR(1) NULL DEFAULT NULL,
	"rkbrs_lastupdate" TIMESTAMP NOT NULL,
	"rkbrs_userupdate" BIGINT NOT NULL,
	"rkbrs_parent" VARCHAR(2) NULL DEFAULT NULL,
	PRIMARY KEY ("rkbrs_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_kategori_uji_sample_uptd
CREATE TABLE IF NOT EXISTS "ref_kategori_uji_sample_uptd" (
	"rkusu_kode" VARCHAR(2) NOT NULL,
	"rkusu_nama" VARCHAR(100) NOT NULL,
	"rkusu_jenis" CHAR(1) NOT NULL,
	"rkusu_urutan" BIGINT NOT NULL,
	"rkusu_isaktif" CHAR(1) NOT NULL,
	"rkusu_lastupdate" TIMESTAMP NOT NULL,
	"rkusu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rkusu_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_kecamatan
CREATE TABLE IF NOT EXISTS "ref_kecamatan" (
	"rkc_kode" VARCHAR(15) NOT NULL,
	"rkc_nama" VARCHAR(255) NULL DEFAULT NULL,
	"rkc_isaktif" CHAR(1) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"rkc_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rkc_userupdate" BIGINT NULL DEFAULT NULL,
	"rkc_kode_lain" VARCHAR(30) NULL DEFAULT NULL,
	"rkc_kode_bps" VARCHAR(30) NULL DEFAULT NULL,
	"rkc_kode_kemendagri" VARCHAR(31) NULL DEFAULT NULL,
	PRIMARY KEY ("rkc_kode")
);
CREATE INDEX IF NOT EXISTS "REF_KOTAKAB_RKO_KODE" ON "ref_kecamatan" ("ref_kotakab_rko_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.ref_kelas
CREATE TABLE IF NOT EXISTS "ref_kelas" (
	"rkls_kode" VARCHAR(5) NOT NULL,
	"rkls_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rkls_tingkat" VARCHAR(10) NULL DEFAULT NULL,
	"rkls_parent" VARCHAR(5) NULL DEFAULT NULL,
	"rkls_level" BIGINT NULL DEFAULT NULL,
	"rkls_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rkls_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rkls_userupdate" BIGINT NULL DEFAULT NULL,
	"rkls_intensif" CHAR(1) NULL DEFAULT NULL,
	"rkls_is_allow_titip" CHAR(1) NULL DEFAULT NULL,
	"rkls_kelompok_jasa" CHAR(1) NULL DEFAULT NULL,
	"ref_jns_kmr_kemk_rjkk_kode" VARCHAR(100) NULL DEFAULT NULL,
	PRIMARY KEY ("rkls_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_kelurahan
CREATE TABLE IF NOT EXISTS "ref_kelurahan" (
	"rkl_kode" VARCHAR(15) NOT NULL,
	"rkl_nama" VARCHAR(255) NULL DEFAULT NULL,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL,
	"rkl_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rkl_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rkl_userupdate" BIGINT NULL DEFAULT NULL,
	"rkl_kodepos" VARCHAR(6) NULL DEFAULT NULL,
	"rkl_kode_lain" VARCHAR(30) NULL DEFAULT NULL,
	"rkl_kode_bps" VARCHAR(30) NULL DEFAULT NULL,
	"rkl_kode_kemendagri" VARCHAR(30) NULL DEFAULT NULL,
	PRIMARY KEY ("rkl_kode")
);
CREATE INDEX IF NOT EXISTS "REF_KECAMATAN_RKC_KODE" ON "ref_kelurahan" ("ref_kecamatan_rkc_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.ref_kesadaran
CREATE TABLE IF NOT EXISTS "ref_kesadaran" (
	"rksdr_kode" VARCHAR(2) NOT NULL,
	"rksdr_nama" VARCHAR(100) NULL DEFAULT NULL,
	"rksdr_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rksdr_lastupdate" TIMESTAMP NOT NULL,
	"rksdr_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rksdr_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_klasifikasi_rs
CREATE TABLE IF NOT EXISTS "ref_klasifikasi_rs" (
	"rkrs_kode" VARCHAR NOT NULL,
	"rkrs_nama" VARCHAR NULL DEFAULT NULL,
	"rkrs_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rkrs_lastupdate" TIMESTAMP NULL DEFAULT 'now()',
	"rkrs_userupdate" INTEGER NULL DEFAULT NULL,
	PRIMARY KEY ("rkrs_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_kode_kunj_berulang
CREATE TABLE IF NOT EXISTS "ref_kode_kunj_berulang" (
	"rkkber_kode" VARCHAR(5) NOT NULL,
	"rkkber_nama" VARCHAR(4000) NULL DEFAULT NULL,
	"rkkber_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rkkber_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rkkber_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL,
	"rkkber_is_default" CHAR(1) NULL DEFAULT NULL,
	"rkkber_isi_pesan" VARCHAR(4000) NULL DEFAULT NULL,
	"rkkber_is_tracer" CHAR(1) NOT NULL,
	"rkkber_kuota" BIGINT NULL DEFAULT NULL,
	"rkkber_grup" BIGINT NULL DEFAULT NULL,
	"rkkber_is_input_kunj_berulang" CHAR(1) NOT NULL,
	"rkkber_is_rencana_tindakan" CHAR(1) NOT NULL,
	"rkkber_kat_kode_kunj_ulang" CHAR(1) NULL DEFAULT NULL,
	"ref_jns_tind_rs_jdw_rjtrst_kod" VARCHAR(100) NULL DEFAULT NULL,
	"rkkber_is_akses_tertentu" CHAR(1) NOT NULL,
	"rkkber_kode_tind_lain" VARCHAR(5) NULL DEFAULT NULL,
	"rkkber_is_jenis_regio" CHAR(1) NOT NULL,
	"ref_jenis_detail_inst_rjdi_kod" VARCHAR(3) NULL DEFAULT NULL,
	"ref_frm_tnd_rftind_kd_plks" VARCHAR(100) NULL DEFAULT NULL,
	PRIMARY KEY ("rkkber_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_kotakab
CREATE TABLE IF NOT EXISTS "ref_kotakab" (
	"rko_kode" VARCHAR(15) NOT NULL,
	"rko_nama" VARCHAR(60) NOT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NOT NULL,
	"rko_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rko_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rko_userupdate" BIGINT NULL DEFAULT NULL,
	"rko_kode_lain" VARCHAR(30) NULL DEFAULT NULL,
	"rko_kode_bps" VARCHAR(30) NULL DEFAULT NULL,
	"rko_kode_kemendagri" VARCHAR(30) NULL DEFAULT NULL,
	PRIMARY KEY ("rko_kode")
);
CREATE INDEX IF NOT EXISTS "REF_PROPINSI_RPR_KODE" ON "ref_kotakab" ("ref_propinsi_rpr_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.ref_lokasi_proses_uptd
CREATE TABLE IF NOT EXISTS "ref_lokasi_proses_uptd" (
	"rlpu_kode" VARCHAR(2) NOT NULL,
	"rlpu_nama" VARCHAR(100) NOT NULL,
	"rlpu_isaktif" CHAR(1) NOT NULL,
	"rlpu_lastupdate" TIMESTAMP NOT NULL,
	"rlpu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rlpu_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_marital
CREATE TABLE IF NOT EXISTS "ref_marital" (
	"rma_kode" VARCHAR(5) NOT NULL,
	"rma_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rma_nourut" BIGINT NULL DEFAULT NULL,
	"rma_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rma_default" CHAR(1) NULL DEFAULT NULL,
	"rma_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rma_userupdate" BIGINT NULL DEFAULT NULL,
	"rma_kode_lain" VARCHAR(20) NULL DEFAULT NULL,
	PRIMARY KEY ("rma_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_negara
CREATE TABLE IF NOT EXISTS "ref_negara" (
	"rne_kode" VARCHAR(5) NOT NULL,
	"rne_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rne_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rne_default" CHAR(1) NULL DEFAULT NULL,
	"rne_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rne_userupdate" BIGINT NULL DEFAULT NULL,
	"rne_kode_lain" VARCHAR(5) NULL DEFAULT NULL,
	"rne_is_luar_negeri" CHAR(1) NOT NULL,
	"rne_kode_bps" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("rne_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_pekerjaan
CREATE TABLE IF NOT EXISTS "ref_pekerjaan" (
	"rpk_kode" VARCHAR(5) NOT NULL,
	"rpk_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rpk_nourut" BIGINT NULL DEFAULT NULL,
	"rpk_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rpk_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rpk_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_status_rm_rsr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"rpk_jenis_pekerjaan" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("rpk_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_penangguhan_donor
CREATE TABLE IF NOT EXISTS "ref_penangguhan_donor" (
	"rpd_kode" VARCHAR(3) NOT NULL,
	"rpd_nama" VARCHAR(1000) NOT NULL,
	"rpd_is_permanen" CHAR(1) NOT NULL,
	"rpd_durasi_penangguhan" BIGINT NULL DEFAULT NULL,
	"rpd_jenis_waktu" VARCHAR(20) NULL DEFAULT NULL,
	"rpd_isaktif" CHAR(1) NOT NULL,
	"rpd_lastupdate" TIMESTAMP NOT NULL,
	"rpd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rpd_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_pendidikan
CREATE TABLE IF NOT EXISTS "ref_pendidikan" (
	"rpe_kode" VARCHAR(5) NOT NULL,
	"rpe_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rpe_nourut" BIGINT NULL DEFAULT NULL,
	"rpe_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rpe_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rpe_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_status_rm_rsr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"rpe_tingkat" BIGINT NULL DEFAULT NULL,
	"rpe_ada_penjurusan" CHAR(1) NOT NULL,
	PRIMARY KEY ("rpe_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_printer
CREATE TABLE IF NOT EXISTS "ref_printer" (
	"rprint_kode" VARCHAR(15) NOT NULL,
	"rprint_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rprint_ipaddr" VARCHAR(30) NULL DEFAULT NULL,
	"rprint_port" VARCHAR(30) NULL DEFAULT NULL,
	"rprint_noinvent" VARCHAR(30) NULL DEFAULT NULL,
	"rprint_jns" VARCHAR(30) NULL DEFAULT NULL,
	"rprint_desc" VARCHAR(255) NULL DEFAULT NULL,
	"rprint_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rprint_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rprint_userupdate" BIGINT NULL DEFAULT NULL,
	"rprint_nama_komp" VARCHAR(100) NULL DEFAULT NULL,
	"rprint_username" VARCHAR(100) NULL DEFAULT NULL,
	"rprint_password" VARCHAR(60) NULL DEFAULT NULL,
	"rprint_peruntukan" VARCHAR(2) NOT NULL,
	PRIMARY KEY ("rprint_kode")
);
CREATE UNIQUE INDEX IF NOT EXISTS "IP_KODE_IDX" ON "ref_printer" ("rprint_kode", "rprint_ipaddr");

-- Data exporting was unselected.

-- Dumping structure for table public.ref_propinsi
CREATE TABLE IF NOT EXISTS "ref_propinsi" (
	"rpr_kode" VARCHAR(5) NOT NULL,
	"rpr_nama" VARCHAR(60) NOT NULL,
	"ref_negara_rne_kode" VARCHAR(3) NOT NULL,
	"rpr_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rpr_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rpr_userupdate" BIGINT NULL DEFAULT NULL,
	"rpr_kode_lain" VARCHAR(30) NULL DEFAULT NULL,
	"rpr_kode_bps" VARCHAR(30) NULL DEFAULT NULL,
	"rpr_kode_kemendagri" VARCHAR(30) NULL DEFAULT NULL,
	PRIMARY KEY ("rpr_kode")
);
CREATE INDEX IF NOT EXISTS "REF_NEGARA_RNE_KODE" ON "ref_propinsi" ("ref_negara_rne_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.ref_reagan_skrining_darah
CREATE TABLE IF NOT EXISTS "ref_reagan_skrining_darah" (
	"rrsd_kode" VARCHAR(2) NOT NULL,
	"rrsd_nama" VARCHAR(100) NOT NULL,
	"rrsd_keterangan" VARCHAR(1000) NULL DEFAULT NULL,
	"rrsd_isaktif" CHAR(1) NOT NULL,
	"rrsd_lastupdate" TIMESTAMP NOT NULL,
	"rrsd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rrsd_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_reaksi_transfusi_darah
CREATE TABLE IF NOT EXISTS "ref_reaksi_transfusi_darah" (
	"rrtd_kode" VARCHAR(3) NOT NULL,
	"rrtd_nama" VARCHAR(100) NOT NULL,
	"rrtd_isaktif" CHAR(1) NOT NULL,
	"rrtd_lastupdate" TIMESTAMP NOT NULL,
	"rrtd_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rrtd_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_skrining_tes_darah
CREATE TABLE IF NOT EXISTS "ref_skrining_tes_darah" (
	"rstd_kode" VARCHAR(2) NOT NULL,
	"rstd_nama" VARCHAR(100) NOT NULL,
	"rstd_isaktif" CHAR(1) NOT NULL,
	"rstd_lastupdate" TIMESTAMP NOT NULL,
	"rstd_userupdate" BIGINT NOT NULL,
	"rstd_tipe" CHAR(1) NULL DEFAULT NULL,
	"rstd_urut" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rstd_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_status_kunj_pasien
CREATE TABLE IF NOT EXISTS "ref_status_kunj_pasien" (
	"rskpas_kode" CHAR(2) NOT NULL,
	"rskpas_kategori" CHAR(1) NULL DEFAULT NULL,
	"rskpas_nama" VARCHAR(60) NULL DEFAULT NULL,
	"rskpas_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rskpas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rskpas_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rskpas_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_status_labu_uptd
CREATE TABLE IF NOT EXISTS "ref_status_labu_uptd" (
	"rslu_kode" VARCHAR(2) NOT NULL,
	"rslu_nama" VARCHAR(60) NOT NULL,
	"rslu_isaktif" CHAR(1) NOT NULL,
	"rslu_urut" BIGINT NULL DEFAULT NULL,
	"rslu_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rslu_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rslu_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_status_pegawai
CREATE TABLE IF NOT EXISTS "ref_status_pegawai" (
	"rjpg_kode" VARCHAR(5) NOT NULL,
	"rjpg_nama" VARCHAR(100) NULL DEFAULT NULL,
	"rjpg_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rjpg_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rjpg_userupdate" BIGINT NULL DEFAULT NULL,
	"rspg_is_swadana_rs" CHAR(1) NOT NULL,
	"rspg_is_outsourching" CHAR(1) NOT NULL,
	"rspg_status_tunjangan_lp" CHAR(1) NOT NULL,
	"rspg_kode_lain" VARCHAR(5) NULL DEFAULT NULL,
	"rspg_no_urut_tampil" BIGINT NULL DEFAULT NULL,
	"rspg_level" BIGINT NULL DEFAULT NULL,
	"mst_supplier_msupp_kode" VARCHAR(15) NULL DEFAULT NULL,
	PRIMARY KEY ("rjpg_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_suku
CREATE TABLE IF NOT EXISTS "ref_suku" (
	"rsuku_kode" VARCHAR(5) NOT NULL,
	"rsuku_nama" VARCHAR(30) NULL DEFAULT NULL,
	"rsuku_isaktif" CHAR(1) NULL DEFAULT NULL,
	"rsuku_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"rsuku_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rsuku_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_tekanan_darah_basal
CREATE TABLE IF NOT EXISTS "ref_tekanan_darah_basal" (
	"rtdb_kode" VARCHAR(2) NOT NULL,
	"rtdb_nama" VARCHAR(100) NOT NULL,
	"rtdb_skor" BIGINT NOT NULL,
	"rtdb_isaktif" CHAR(1) NOT NULL,
	"rtdb_lastupdate" TIMESTAMP NOT NULL,
	"rtdb_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("rtdb_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_tipe_transfusi_thalass
CREATE TABLE IF NOT EXISTS "ref_tipe_transfusi_thalass" (
	"rttt_kode" VARCHAR(2) NOT NULL,
	"rttt_nama" VARCHAR(100) NOT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NOT NULL,
	"rttt_isaktif" CHAR(1) NOT NULL,
	"rttt_lastupdate" TIMESTAMP NOT NULL,
	"rttt_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rttt_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_uji_golongan_darah_uptd
CREATE TABLE IF NOT EXISTS "ref_uji_golongan_darah_uptd" (
	"rugdu_kode" VARCHAR(2) NOT NULL,
	"rugdu_nama" VARCHAR(100) NOT NULL,
	"rugdu_uji_sample_1" VARCHAR(100) NOT NULL,
	"rugdu_uji_sample_2" VARCHAR(100) NOT NULL,
	"ref_kat_uji_sampl_rkusu_kode" VARCHAR(2) NOT NULL,
	"rugdu_urutan" BIGINT NOT NULL,
	"rugdu_isaktif" CHAR(1) NOT NULL,
	"rugdu_lastupdate" TIMESTAMP NOT NULL,
	"rugdu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rugdu_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.ref_volume_labu_darah
CREATE TABLE IF NOT EXISTS "ref_volume_labu_darah" (
	"rvlb_kode" VARCHAR(2) NOT NULL,
	"rvlb_nama" VARCHAR(100) NOT NULL,
	"rvlb_volume" BIGINT NOT NULL,
	"rvlb_isaktif" CHAR(1) NOT NULL,
	"rvlb_is_default" CHAR(1) NOT NULL,
	"rvlb_lastupdate" TIMESTAMP NOT NULL,
	"rvlb_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("rvlb_kode")
);

-- Data exporting was unselected.

-- Dumping structure for table public.set_default_ruang_karantina
CREATE TABLE IF NOT EXISTS "set_default_ruang_karantina" (
	"sdrk_kode" VARCHAR(5) NOT NULL,
	"sdrk_nama" VARCHAR(100) NOT NULL,
	"mst_ruang_rs_msrrs_kode" VARCHAR(50) NOT NULL,
	"sdrk_isdefault" CHAR(1) NOT NULL,
	"sdrk_isaktif" CHAR(1) NOT NULL,
	"sdrk_lastupdate" TIMESTAMP NOT NULL,
	"sdrk_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("sdrk_kode")
);
CREATE INDEX IF NOT EXISTS "SDRK_MSRRS_KODE" ON "set_default_ruang_karantina" ("mst_ruang_rs_msrrs_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.set_file_sharing_server
CREATE TABLE IF NOT EXISTS "set_file_sharing_server" (
	"sfsserv_kode" VARCHAR(5) NOT NULL,
	"sfsserv_nama_fungsi" VARCHAR(100) NULL DEFAULT NULL,
	"sfsserv_lokasi_server" VARCHAR(255) NULL DEFAULT NULL,
	"sfsserv_lokasi_lokal" VARCHAR(255) NULL DEFAULT NULL,
	"sfsserv_username" VARCHAR(100) NULL DEFAULT NULL,
	"sfsserv_password" VARCHAR(100) NULL DEFAULT NULL,
	"sfsserv_isaktif" CHAR(1) NULL DEFAULT NULL,
	"sfsserv_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"sfsserv_userupdate" BIGINT NULL DEFAULT NULL,
	"sfsserv_folder" VARCHAR(50) NULL DEFAULT NULL,
	"sfsserv_port" VARCHAR(8) NULL DEFAULT NULL,
	"mst_vendor_app_mva_kode" VARCHAR(2) NULL DEFAULT NULL,
	"sfsserv_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"sfsserv_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("sfsserv_kode")
);
CREATE INDEX IF NOT EXISTS "SFSSERV_MVA_KODE" ON "set_file_sharing_server" ("mst_vendor_app_mva_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.set_konstanta_tabel
CREATE TABLE IF NOT EXISTS "set_konstanta_tabel" (
	"sktbl_id" BIGINT NOT NULL,
	"sktbl_nama_tabel" VARCHAR(100) NULL DEFAULT NULL,
	"sktbl_field_tabel" VARCHAR(100) NULL DEFAULT NULL,
	"sktbl_value" VARCHAR(255) NULL DEFAULT NULL,
	"sktbl_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"sktbl_userupdate" BIGINT NULL DEFAULT NULL,
	"sktbl_nama_var" VARCHAR(100) NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("sktbl_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.set_printer_komp
CREATE TABLE IF NOT EXISTS "set_printer_komp" (
	"sprinta_id" BIGINT NOT NULL,
	"sprinta_ipuser" VARCHAR(30) NULL DEFAULT NULL,
	"sprinta_gender" VARCHAR(2) NULL DEFAULT NULL,
	"sprinta_usia" VARCHAR(3) NULL DEFAULT NULL,
	"sprinta_isaktif" CHAR(1) NULL DEFAULT NULL,
	"sprinta_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"sprinta_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_printer_rprint_kode" VARCHAR(50) NULL DEFAULT NULL,
	"sprinta_is_auto" CHAR(1) NULL DEFAULT NULL,
	"sprinta_mins_kode_ex" VARCHAR(4000) NULL DEFAULT NULL,
	"ref_cetak_dok_rcdok_kode" VARCHAR(50) NULL DEFAULT NULL,
	"sprinta_mins_kode" VARCHAR(4000) NULL DEFAULT NULL,
	PRIMARY KEY ("sprinta_id")
);
CREATE INDEX IF NOT EXISTS "SPRINTA_IDX" ON "set_printer_komp" ("sprinta_ipuser", "sprinta_gender", "sprinta_usia", "ref_cetak_dok_rcdok_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.set_printer_unit
CREATE TABLE IF NOT EXISTS "set_printer_unit" (
	"spu_kode" VARCHAR(5) NOT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_unit_msu_kode" VARCHAR(10) NULL DEFAULT NULL,
	"ref_printer_rprint_kode" VARCHAR(15) NOT NULL,
	"ref_ctk_dok_rcdok_kode" VARCHAR(50) NOT NULL,
	"spu_isaktif" CHAR(1) NOT NULL,
	"spu_lastupdate" TIMESTAMP NOT NULL,
	"spu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("spu_kode")
);
CREATE INDEX IF NOT EXISTS "SPU_MINS_KODE" ON "set_printer_unit" ("mst_unit_instalasi_mins_kode");
CREATE INDEX IF NOT EXISTS "SPU_MSU_KODE" ON "set_printer_unit" ("mst_unit_msu_kode");
CREATE INDEX IF NOT EXISTS "SPU_RCDOK_KODE" ON "set_printer_unit" ("ref_ctk_dok_rcdok_kode");
CREATE INDEX IF NOT EXISTS "SPU_RPRINT_KODE" ON "set_printer_unit" ("ref_printer_rprint_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_action
CREATE TABLE IF NOT EXISTS "trans_action" (
	"mst_group_mg_id" BIGINT NOT NULL,
	"mst_privileges_mp_id" BIGINT NOT NULL,
	PRIMARY KEY ("mst_group_mg_id", "mst_privileges_mp_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_agenda_uptd_mobile
CREATE TABLE IF NOT EXISTS "trans_agenda_uptd_mobile" (
	"taum_id" BIGINT NOT NULL,
	"taum_jenis_agenda" CHAR(1) NOT NULL,
	"mst_kel_donor_drh_mkdd_kd" VARCHAR(5) NOT NULL,
	"taum_tgl_rencana_awal" TIMESTAMP NOT NULL,
	"taum_tgl_rencana_akhir" TIMESTAMP NOT NULL,
	"taum_jam_awal" TIMESTAMP NULL DEFAULT NULL,
	"taum_jam_akhir" TIMESTAMP NULL DEFAULT NULL,
	"taum_lokasi" VARCHAR(1000) NOT NULL,
	"taum_nama_agenda" VARCHAR(1000) NOT NULL,
	"taum_tgl_realisasi_awal" TIMESTAMP NULL DEFAULT NULL,
	"taum_tgl_realisasi_akhir" TIMESTAMP NULL DEFAULT NULL,
	"taum_is_batal" CHAR(1) NOT NULL,
	"taum_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"taum_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"taum_userbatal" BIGINT NULL DEFAULT NULL,
	"taum_insertdate" TIMESTAMP NOT NULL,
	"taum_userinsert" BIGINT NOT NULL,
	"taum_lastupdate" TIMESTAMP NOT NULL,
	"taum_userupdate" BIGINT NOT NULL,
	"mst_pegawai_mpg_kode_pic" VARCHAR(5) NOT NULL,
	PRIMARY KEY ("taum_id")
);
CREATE INDEX IF NOT EXISTS "TAUM_MPG_KODE_PIC" ON "trans_agenda_uptd_mobile" ("mst_pegawai_mpg_kode_pic");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_ambil_wo_labu_darah
CREATE TABLE IF NOT EXISTS "trans_ambil_wo_labu_darah" (
	"tawld_id" CHAR(32) NOT NULL,
	"trans_labu_darah_tlabudrh_id" BIGINT NOT NULL,
	"tawld_jml_rencana_ambil" BIGINT NULL DEFAULT NULL,
	"tawld_tgl_rencana_ambil" TIMESTAMP NOT NULL,
	"tawld_tgl_realisasi_ambil" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_ambil" VARCHAR(5) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_serah" VARCHAR(5) NULL DEFAULT NULL,
	"tawld_insertdate" TIMESTAMP NOT NULL,
	"tawld_userinsert" BIGINT NOT NULL,
	"tawld_lastupdate" TIMESTAMP NOT NULL,
	"tawld_userupdate" BIGINT NOT NULL,
	"tawld_jml_serah" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tawld_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_berita_rs
CREATE TABLE IF NOT EXISTS "trans_berita_rs" (
	"tbrs_id" BIGINT NOT NULL,
	"tbrs_judul_berita" VARCHAR(255) NULL DEFAULT NULL,
	"tbrs_ringkasan" VARCHAR(500) NULL DEFAULT NULL,
	"tbrs_mu_id" BIGINT NULL DEFAULT NULL,
	"tbrs_image_header" VARCHAR(255) NULL DEFAULT NULL,
	"tbrs_isaktif" CHAR(1) NULL DEFAULT NULL,
	"tbrs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tbrs_userupdate" BIGINT NULL DEFAULT NULL,
	"tbrs_link" VARCHAR(255) NULL DEFAULT NULL,
	"tbrs_is_pinned" CHAR(1) NULL DEFAULT NULL,
	"tbrs_is_allow_download" CHAR(1) NOT NULL,
	"tbrs_isi_berita" VARCHAR(4000) NULL DEFAULT NULL,
	"tbrs_status_tampil" CHAR(1) NOT NULL,
	"tbrs_status_akses_berita" CHAR(1) NOT NULL,
	"mst_unit_msu_kode" VARCHAR(1000) NULL DEFAULT NULL,
	"ref_kat_berita_rs_rkbrs_kode" VARCHAR(2) NULL DEFAULT NULL,
	PRIMARY KEY ("tbrs_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_cara_bayar
CREATE TABLE IF NOT EXISTS "trans_cara_bayar" (
	"tcbyr_id" BIGINT NOT NULL,
	"tcbyr_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_no_urut" BIGINT NOT NULL,
	"tcbyr_noreg" VARCHAR(25) NOT NULL,
	"tcbyr_nomr" VARCHAR(20) NULL DEFAULT NULL,
	"tcbyr_jns_bayar" VARCHAR(10) NULL DEFAULT NULL,
	"tcbyr_nosjp" VARCHAR(50) NULL DEFAULT NULL,
	"tcbyr_nopst" VARCHAR(50) NULL DEFAULT NULL,
	"tcbyr_maks_jam" BIGINT NULL DEFAULT NULL,
	"tcbyr_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_userupdate" BIGINT NULL DEFAULT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"ref_cr_byr_rcb_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_peg_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_hub_peserta_rhpst_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_gol_peserta_rgp_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_kelas_rkls_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_jns_peg_rjpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_jns_jab_fung_rjjabf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_jns_jab_str_rjjabs_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_gol_peg_rgpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tcbyr_mpiks_kode" VARCHAR(15) NULL DEFAULT NULL,
	"tcbyr_nama_peg" VARCHAR(100) NULL DEFAULT NULL,
	"tcbyr_genderpst" CHAR(1) NULL DEFAULT NULL,
	"tcbyr_namapst" VARCHAR(100) NULL DEFAULT NULL,
	"tcbyr_tgl_lahir_pst" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_catatan" VARCHAR(255) NULL DEFAULT NULL,
	"tcbyr_tgl_jaminan" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_nama_jns_peserta" VARCHAR(100) NULL DEFAULT NULL,
	"tcbyr_kode_ppk_i" VARCHAR(15) NULL DEFAULT NULL,
	"tcbyr_nama_ppk_i" VARCHAR(100) NULL DEFAULT NULL,
	"tcbyr_is_bridging" CHAR(1) NULL DEFAULT NULL,
	"tcbyr_tgl_jaminan_lama" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_no_jaminan_lama" VARCHAR(50) NULL DEFAULT NULL,
	"tcbyr_is_generate_sistem" CHAR(1) NOT NULL,
	"tcbyr_tgl_generate" TIMESTAMP NULL DEFAULT NULL,
	"tcbyr_user_generate" BIGINT NULL DEFAULT NULL,
	"tcbyr_ket_generate" VARCHAR(1000) NULL DEFAULT NULL,
	"tcbyr_status_generate" CHAR(1) NULL DEFAULT NULL,
	"tcbyr_is_via_anjungan" CHAR(1) NOT NULL,
	"tcbyr_kode_spesialisasi_bpjs" VARCHAR(10) NULL DEFAULT NULL,
	"tcbyr_kode_dokter_bpjs" VARCHAR(10) NULL DEFAULT NULL,
	"ref_kelas_rkls_kode_hak" VARCHAR(5) NULL DEFAULT NULL,
	"tcbyr_no_surat_skdp_bpjs" VARCHAR(30) NULL DEFAULT NULL,
	"tcbyr_is_allow_reservasi" CHAR(1) NOT NULL,
	PRIMARY KEY ("tcbyr_id")
);
CREATE INDEX IF NOT EXISTS "NOPST_IDX" ON "trans_cara_bayar" ("tcbyr_nopst");
CREATE INDEX IF NOT EXISTS "TCBYR_NOMR" ON "trans_cara_bayar" ("tcbyr_nomr");
CREATE INDEX IF NOT EXISTS "TCBYR_NOREG_IDX" ON "trans_cara_bayar" ("tcbyr_noreg");
CREATE INDEX IF NOT EXISTS "TCBYR_NOSJP" ON "trans_cara_bayar" ("tcbyr_nosjp");
CREATE INDEX IF NOT EXISTS "TCBYR_RCB_KODE" ON "trans_cara_bayar" ("ref_cr_byr_rcb_kode");
CREATE INDEX IF NOT EXISTS "TCBYR_RGP_KODE" ON "trans_cara_bayar" ("ref_gol_peserta_rgp_kode");
CREATE INDEX IF NOT EXISTS "TCBYR_RHPST_KODE" ON "trans_cara_bayar" ("ref_hub_peserta_rhpst_kode");
CREATE INDEX IF NOT EXISTS "TCBYR_RKLS_KODE" ON "trans_cara_bayar" ("ref_kelas_rkls_kode");
CREATE INDEX IF NOT EXISTS "TCBYR_TGL_AKHIR" ON "trans_cara_bayar" ("tcbyr_tgl_akhir");
CREATE INDEX IF NOT EXISTS "TCBYR_TGL_AWAL" ON "trans_cara_bayar" ("tcbyr_tgl_awal");
CREATE INDEX IF NOT EXISTS "TCBYR_TKPAS_ID" ON "trans_cara_bayar" ("trans_kunj_pasien_tkpas_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_crossmatch_uptd
CREATE TABLE IF NOT EXISTS "trans_crossmatch_uptd" (
	"tcu_id" BIGINT NOT NULL,
	"tcu_no_crossmatch" VARCHAR(20) NOT NULL,
	"tcu_tgl_crossmatch" TIMESTAMP NOT NULL,
	"tcu_is_pasien_rs" CHAR(1) NOT NULL,
	"mst_penrm_donor_mpdu_kode" VARCHAR(10) NULL DEFAULT NULL,
	"trans_labu_drh_tlabudrh_id" BIGINT NULL DEFAULT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"tcu_noreg" VARCHAR(21) NULL DEFAULT NULL,
	"tcu_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"tr_smpl_pas_labu_drh_tspld_id" BIGINT NULL DEFAULT NULL,
	"tcu_id_sample" VARCHAR(20) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_proses" VARCHAR(5) NULL DEFAULT NULL,
	"tcu_nama_pegawai_proses" VARCHAR(100) NOT NULL,
	"mst_pegawai_mpg_kode_verif" VARCHAR(5) NULL DEFAULT NULL,
	"tcu_nama_pegawai_verif" VARCHAR(100) NULL DEFAULT NULL,
	"tcu_tgl_crossmatch_verif" TIMESTAMP NULL DEFAULT NULL,
	"tcu_isverif" CHAR(1) NOT NULL,
	"tcu_isbatal" CHAR(1) NOT NULL,
	"tcu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tcu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tcu_userbatal" BIGINT NULL DEFAULT NULL,
	"tcu_insertdate" TIMESTAMP NOT NULL,
	"tcu_userinsert" BIGINT NOT NULL,
	"tcu_lastupdate" TIMESTAMP NOT NULL,
	"tcu_userupdate" BIGINT NOT NULL,
	"mst_pegawai_mpg_kode_pj" VARCHAR(5) NULL DEFAULT NULL,
	"tcu_nama_pegawai_pj" VARCHAR(100) NULL DEFAULT NULL,
	"tcu_tgl_crossmatch_pj" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("tcu_id")
);
CREATE INDEX IF NOT EXISTS "TCU_ID_SAMPLE" ON "trans_crossmatch_uptd" ("tcu_id_sample");
CREATE INDEX IF NOT EXISTS "TCU_MPDU_KODE" ON "trans_crossmatch_uptd" ("mst_penrm_donor_mpdu_kode");
CREATE INDEX IF NOT EXISTS "TCU_MPG_KODE_PJ" ON "trans_crossmatch_uptd" ("mst_pegawai_mpg_kode_pj");
CREATE INDEX IF NOT EXISTS "TCU_MPG_KODE_PROSES" ON "trans_crossmatch_uptd" ("mst_pegawai_mpg_kode_proses");
CREATE INDEX IF NOT EXISTS "TCU_MPG_KODE_VERIF" ON "trans_crossmatch_uptd" ("mst_pegawai_mpg_kode_verif");
CREATE INDEX IF NOT EXISTS "TCU_NOMR" ON "trans_crossmatch_uptd" ("tcu_nomr");
CREATE INDEX IF NOT EXISTS "TCU_TLABUDRH_ID" ON "trans_crossmatch_uptd" ("trans_labu_drh_tlabudrh_id");
CREATE INDEX IF NOT EXISTS "TCU_TKPAS_ID" ON "trans_crossmatch_uptd" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "TCU_TSPLD_ID" ON "trans_crossmatch_uptd" ("tr_smpl_pas_labu_drh_tspld_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_det_notifikasi_sistem
CREATE TABLE IF NOT EXISTS "trans_det_notifikasi_sistem" (
	"tdns_id" BIGINT NOT NULL,
	"tr_notif_sys_tns_id" BIGINT NOT NULL,
	"tdns_jam_mulai_tampil" TIMESTAMP NOT NULL,
	"tdns_jam_selesai_tampil" TIMESTAMP NOT NULL,
	"tdns_interval" BIGINT NULL DEFAULT NULL,
	"tdns_is_aktif" CHAR(1) NOT NULL,
	"tdns_lastupdate" TIMESTAMP NOT NULL,
	"tdns_userupdate" BIGINT NOT NULL,
	"tdns_min_toleransi" BIGINT NOT NULL,
	"tdns_jml_hari" BIGINT NOT NULL,
	PRIMARY KEY ("tdns_id")
);
CREATE INDEX IF NOT EXISTS "TDNS_TNS_ID" ON "trans_det_notifikasi_sistem" ("tr_notif_sys_tns_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_distribusi_labu_darah
CREATE TABLE IF NOT EXISTS "trans_distribusi_labu_darah" (
	"tdld_id" BIGINT NOT NULL,
	"tdld_no" VARCHAR(30) NOT NULL,
	"trans_ruang_rawat_trrwt_id" BIGINT NULL DEFAULT NULL,
	"tdld_tgl_distribusi" TIMESTAMP NOT NULL,
	"tdld_pengambil" VARCHAR(100) NOT NULL,
	"tdld_is_batal" CHAR(1) NOT NULL,
	"tdld_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tdld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tdld_userbatal" BIGINT NULL DEFAULT NULL,
	"tdld_insertdate" TIMESTAMP NOT NULL,
	"tdld_userinsert" BIGINT NOT NULL,
	"tdld_lastupdate" TIMESTAMP NOT NULL,
	"tdld_userupdate" BIGINT NOT NULL,
	"tdld_is_reaksi" CHAR(1) NOT NULL,
	"ref_reak_transf_drh_rrtd_kode" VARCHAR(3) NULL DEFAULT NULL,
	"tdld_tgl_reaksi" TIMESTAMP NULL DEFAULT NULL,
	"tdld_user_input_reaksi" BIGINT NULL DEFAULT NULL,
	"tdld_no_wo" BIGINT NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL,
	PRIMARY KEY ("tdld_id")
);
CREATE UNIQUE INDEX IF NOT EXISTS "TDLD_NO" ON "trans_distribusi_labu_darah" ("tdld_no");
CREATE INDEX IF NOT EXISTS "TDLD_TRRWT_ID" ON "trans_distribusi_labu_darah" ("trans_ruang_rawat_trrwt_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_dist_labu_darah_ekst
CREATE TABLE IF NOT EXISTS "trans_dist_labu_darah_ekst" (
	"tdlde_id" CHAR(32) NOT NULL,
	"tdlde_no_transaksi" VARCHAR(21) NOT NULL,
	"tdlde_tanggal" TIMESTAMP NOT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NOT NULL,
	"mst_tmp_cool_brg_rs_mtcbrs_kd" VARCHAR(5) NOT NULL,
	"tdlde_norak" VARCHAR(10) NULL DEFAULT NULL,
	"tdlde_no_baris" BIGINT NULL DEFAULT NULL,
	"tdlde_is_batal" CHAR(1) NOT NULL,
	"tdlde_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tdlde_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tdlde_userbatal" BIGINT NULL DEFAULT NULL,
	"tdlde_insertdate" TIMESTAMP NOT NULL,
	"tdlde_userinsert" BIGINT NOT NULL,
	"tdlde_lastupdate" TIMESTAMP NOT NULL,
	"tdlde_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("tdlde_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_hist_ubah_labu_darah
CREATE TABLE IF NOT EXISTS "trans_hist_ubah_labu_darah" (
	"thuld_id" BIGINT NOT NULL,
	"thuld_nama_tabel" VARCHAR(100) NOT NULL,
	"thuld_id_data" BIGINT NOT NULL,
	"thuld_field" VARCHAR(100) NOT NULL,
	"thuld_old_value" VARCHAR(4000) NULL DEFAULT NULL,
	"thuld_new_value" VARCHAR(4000) NULL DEFAULT NULL,
	"thuld_lastupdate" TIMESTAMP NOT NULL,
	"thuld_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("thuld_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_isian_pasien
CREATE TABLE IF NOT EXISTS "trans_isian_pasien" (
	"tip_id" BIGINT NOT NULL,
	"trans_kunj_pas_tkpas_id" BIGINT NULL DEFAULT NULL,
	"tip_noreg" VARCHAR(21) NULL DEFAULT NULL,
	"tip_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"tip_tgl" TIMESTAMP NULL DEFAULT NULL,
	"mst_tab_utm_mtu_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_kat_emr_mkemr_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_isian_mis_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tip_value" VARCHAR(1500) NULL DEFAULT NULL,
	"tip_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tip_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_wkt_priksa_rwk_kode" VARCHAR(3) NULL DEFAULT NULL,
	"tip_tgl_waktu_priksa" TIMESTAMP NULL DEFAULT NULL,
	"tip_urutan_isian" BIGINT NULL DEFAULT NULL,
	"tip_no_group_gabung" BIGINT NULL DEFAULT NULL,
	"tip_seq_kategori" BIGINT NULL DEFAULT NULL,
	"tip_text" VARCHAR(4000) NULL DEFAULT NULL,
	"trans_emr_pas_tepas_id" BIGINT NULL DEFAULT NULL,
	"tip_nama_tabel" VARCHAR(100) NULL DEFAULT NULL,
	"tip_id_tabel" BIGINT NULL DEFAULT NULL,
	"trans_req_donor_darah_trdd_id" CHAR(32) NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_isian_uptd
CREATE TABLE IF NOT EXISTS "trans_isian_uptd" (
	"tiu_id" BIGINT NOT NULL,
	"trans_med_checkup_tmcp_id" BIGINT NOT NULL,
	"mst_kuis_uptd_mku_kode" VARCHAR(3) NOT NULL,
	"tiu_jawaban" CHAR(1) NOT NULL,
	"tiu_insertdate" TIMESTAMP NOT NULL,
	"tiu_userinsert" BIGINT NOT NULL,
	"tiu_lastupdate" TIMESTAMP NOT NULL,
	"tiu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("tiu_id")
);
CREATE INDEX IF NOT EXISTS "TIU_MKU_KODE" ON "trans_isian_uptd" ("mst_kuis_uptd_mku_kode");
CREATE INDEX IF NOT EXISTS "TIU_TMCP_ID" ON "trans_isian_uptd" ("trans_med_checkup_tmcp_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_kegiatan_uptd
CREATE TABLE IF NOT EXISTS "trans_kegiatan_uptd" (
	"tku_id" BIGINT NOT NULL,
	"tku_nama_penyelenggara" VARCHAR(100) NULL DEFAULT NULL,
	"tku_nama_kegiatan" VARCHAR(100) NULL DEFAULT NULL,
	"tku_lokasi" VARCHAR(1000) NULL DEFAULT NULL,
	"tku_tgl_mulai" TIMESTAMP NULL DEFAULT NULL,
	"tku_tgl_selesai" TIMESTAMP NULL DEFAULT NULL,
	"tku_isaktif" CHAR(1) NULL DEFAULT NULL,
	"tku_insertdate" TIMESTAMP NOT NULL,
	"tku_userinsert" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tku_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_ketenagakerjaan
CREATE TABLE IF NOT EXISTS "trans_ketenagakerjaan" (
	"tktk_id" BIGINT NOT NULL,
	"mst_peg_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_jns_tngkrj_rjktk_kode" VARCHAR(3) NULL DEFAULT NULL,
	"tktk_no_sk" VARCHAR(100) NULL DEFAULT NULL,
	"tktk_tgl_sk" TIMESTAMP NULL DEFAULT NULL,
	"tktk_isaktif" CHAR(1) NULL DEFAULT NULL,
	"tktk_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tktk_userupdate" BIGINT NULL DEFAULT NULL,
	"tktk_gelar_depan" VARCHAR(20) NULL DEFAULT NULL,
	"tktk_gelar_belakang" VARCHAR(70) NULL DEFAULT NULL,
	"ref_jns_kons_rjkons_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tktk_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"tktk_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	"tktk_file" VARCHAR(1000) NULL DEFAULT NULL,
	"tktk_kewenangan_klinis" VARCHAR(4000) NULL DEFAULT NULL,
	"ref_spesialis_rpps_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_sub_smf_mssmf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tktk_no_surat_verif" VARCHAR(30) NULL DEFAULT NULL,
	"tktk_file_verif" VARCHAR(1000) NULL DEFAULT NULL,
	"tktk_isverif_data_sdm" CHAR(1) NOT NULL,
	"tktk_tgl_verif_data" TIMESTAMP NULL DEFAULT NULL,
	"tktk_no_kompetensi" VARCHAR(30) NULL DEFAULT NULL,
	"tktk_file_kewenangan_klinis" VARCHAR(1000) NULL DEFAULT NULL,
	"ref_pendidikan_rpe_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tktk_file_kredensial" VARCHAR(1000) NULL DEFAULT NULL,
	"tktk_tgl_surat_verif" TIMESTAMP NULL DEFAULT NULL,
	"tktk_maknd_kode" VARCHAR(3) NULL DEFAULT NULL,
	"mst_kfk_mkfk_kode" VARCHAR(3) NULL DEFAULT NULL,
	"ref_lvl_pk_perawat_rlpkp_kode" VARCHAR(2) NULL DEFAULT NULL,
	"tktk_is_input_sk" CHAR(1) NOT NULL,
	"tktk_is_hitung_remun" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("tktk_id")
);
CREATE INDEX IF NOT EXISTS "TKTK_MPG_KODE" ON "trans_ketenagakerjaan" ("mst_peg_mpg_kode");
CREATE INDEX IF NOT EXISTS "TKTK_RJKONS_KODE" ON "trans_ketenagakerjaan" ("ref_jns_kons_rjkons_kode");
CREATE INDEX IF NOT EXISTS "TKTK_RJKTK_KODE" ON "trans_ketenagakerjaan" ("ref_jns_tngkrj_rjktk_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_kirim_labu_darah_ekst
CREATE TABLE IF NOT EXISTS "trans_kirim_labu_darah_ekst" (
	"tklde_id" CHAR(32) NOT NULL,
	"tklde_no_transaksi" VARCHAR(30) NOT NULL,
	"tklde_tanggal" TIMESTAMP NOT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NOT NULL,
	"mst_inst_luar_mil_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tklde_nama_instansi" VARCHAR(100) NULL DEFAULT NULL,
	"ref_cara_bayar_rcb_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tklde_nomor_bol" VARCHAR(20) NULL DEFAULT NULL,
	"tklde_nomor_barcode" VARCHAR(25) NOT NULL,
	"tklde_is_batal" CHAR(1) NOT NULL,
	"tklde_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tklde_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tklde_userbatal" BIGINT NULL DEFAULT NULL,
	"tklde_insertdate" TIMESTAMP NOT NULL,
	"tklde_userinsert" BIGINT NOT NULL,
	"tklde_lastupdate" TIMESTAMP NOT NULL,
	"tklde_userupdate" BIGINT NOT NULL,
	"tklde_catatan" VARCHAR(1000) NULL DEFAULT NULL,
	"tklde_is_kirim" CHAR(1) NOT NULL,
	"tklde_tgl_kirim" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_kirim" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("tklde_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_kirim_labu_darah_uptd
CREATE TABLE IF NOT EXISTS "trans_kirim_labu_darah_uptd" (
	"tkldu_id" BIGINT NOT NULL,
	"tkldu_no_dokumen_kirim" VARCHAR(30) NOT NULL,
	"tkldu_tgl_dokumen_kirim" TIMESTAMP NOT NULL,
	"tkldu_is_kirim_labu" CHAR(1) NOT NULL,
	"tkldu_is_kirim_sample" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_kirim" VARCHAR(5) NOT NULL,
	"tkldu_isbatal" CHAR(1) NOT NULL,
	"tkldu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tkldu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tkldu_userbatal" BIGINT NULL DEFAULT NULL,
	"tkldu_insertdate" TIMESTAMP NOT NULL,
	"tkldu_userinsert" BIGINT NOT NULL,
	"tkldu_lastupdate" TIMESTAMP NOT NULL,
	"tkldu_userupdate" BIGINT NOT NULL,
	"tkldu_isfinal" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_cek" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("tkldu_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_konfirm_darah_antibodi
CREATE TABLE IF NOT EXISTS "trans_konfirm_darah_antibodi" (
	"tkda_id" BIGINT NOT NULL,
	"tkda_no_pemeriksaan" VARCHAR(20) NOT NULL,
	"tkda_tgl_pemeriksaan" TIMESTAMP NOT NULL,
	"tkda_pegawai_periksa" VARCHAR(5) NULL DEFAULT NULL,
	"tkda_pegawai_cek" VARCHAR(5) NULL DEFAULT NULL,
	"ref_alat_uptd_rau_kode" VARCHAR(2) NULL DEFAULT NULL,
	"tkda_no_lot_reagent" VARCHAR(10) NULL DEFAULT NULL,
	"tkda_tgl_exp_reagent" TIMESTAMP NULL DEFAULT NULL,
	"tkda_final" CHAR(1) NULL DEFAULT NULL,
	"tkda_is_batal" CHAR(1) NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tkda_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tkda_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tkda_userbatal" BIGINT NULL DEFAULT NULL,
	"tkda_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tkda_userinsert" BIGINT NULL DEFAULT NULL,
	"tkda_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tkda_userupdate" BIGINT NULL DEFAULT NULL
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_kunj_pasien
CREATE TABLE IF NOT EXISTS "trans_kunj_pasien" (
	"tkpas_id" BIGINT NOT NULL,
	"tkpas_noreg" VARCHAR(25) NOT NULL,
	"tkpas_nomr" VARCHAR(20) NULL DEFAULT NULL,
	"tkpas_tgl_reg" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_nourut_inst" BIGINT NULL DEFAULT NULL,
	"tkpas_rujuk_status" CHAR(1) NULL DEFAULT NULL,
	"tkpas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_jenis_pelayanan_rjply_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_prosedur_masuk_rpm_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_cara_masuk_rcm_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_ppkrs_mppkrs_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(6) NULL DEFAULT NULL,
	"tkpas_tgl_rujuk" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_smf_perujuk" VARCHAR(5) NULL DEFAULT NULL,
	"tkpas_noreg_asal" VARCHAR(21) NULL DEFAULT NULL,
	"tkpas_nosurat" VARCHAR(50) NULL DEFAULT NULL,
	"tkpas_isdatang" CHAR(1) NULL DEFAULT NULL,
	"tkpas_isbatal" CHAR(1) NOT NULL,
	"tkpas_ismelahirkan" CHAR(1) NULL DEFAULT NULL,
	"mst_unit_ins_mins_kode_perujuk" VARCHAR(6) NULL DEFAULT NULL,
	"ref_penyebab_sakit_rps_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_icd10code_micd10_kode" VARCHAR(10) NULL DEFAULT NULL,
	"map_pemeriksaan_produk_mppr_id" BIGINT NULL DEFAULT NULL,
	"ref_kelas_rkls_kode" VARCHAR(5) NULL DEFAULT NULL,
	"trans_pic_irna_tpir_id" BIGINT NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tkpas_nama_dr" VARCHAR(60) NULL DEFAULT NULL,
	"tkpas_mpg_kode_perujuk" VARCHAR(5) NULL DEFAULT NULL,
	"tkpas_micd10_kode_perujuk" VARCHAR(5) NULL DEFAULT NULL,
	"ref_alsn_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"rals_desc" VARCHAR(150) NULL DEFAULT NULL,
	"tkpas_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userinsert" BIGINT NULL DEFAULT NULL,
	"tkpas_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userbatal" BIGINT NULL DEFAULT NULL,
	"tkpas_id_utama" BIGINT NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tkpas_catatan" VARCHAR(1000) NULL DEFAULT NULL,
	"mst_div_ply_mdply_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tkpas_ppk_nama" VARCHAR(100) NULL DEFAULT NULL,
	"tkpas_nourut_pas" BIGINT NULL DEFAULT NULL,
	"tkpas_is_sistem" CHAR(1) NOT NULL,
	"tkpas_is_privasi" CHAR(1) NOT NULL,
	"tkpas_nokunj_pas" BIGINT NULL DEFAULT NULL,
	"tkpas_tgl_kejadian" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_lokasi_kejadian" VARCHAR(1000) NULL DEFAULT NULL,
	"tkpas_no_va" VARCHAR(30) NULL DEFAULT NULL,
	"tkpas_is_kirim_va" CHAR(1) NOT NULL,
	"tkpas_tgl_kirim_va" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_no_antrian" VARCHAR(10) NULL DEFAULT NULL,
	"tkpas_tgl_antrian" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_status_no_urut_inst" CHAR(1) NOT NULL,
	"tkpas_is_pro_opname" CHAR(1) NOT NULL,
	"tkpas_jam_datang" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_urut_sampel" BIGINT NULL DEFAULT NULL,
	"tkpas_no_urut_dokter" BIGINT NULL DEFAULT NULL,
	"tkpas_is_diluar_kuota" CHAR(1) NOT NULL,
	"tkpas_status_general_consent" CHAR(1) NOT NULL,
	"tkpas_isbatal_periksa" CHAR(1) NULL DEFAULT NULL,
	"tkpas_no_urut_supervisi" BIGINT NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_spv" VARCHAR(5) NULL DEFAULT NULL,
	"tkpas_status_verif_ply" CHAR(1) NULL DEFAULT NULL,
	"tkpas_tgl_verif_ply" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userverif_ply" BIGINT NULL DEFAULT NULL,
	"mst_peg_mpg_kode_presensi" VARCHAR(5) NULL DEFAULT NULL,
	"tkpas_tgl_presensi" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_is_fast_track" CHAR(1) NOT NULL,
	"tkpas_is_anjungan" CHAR(1) NOT NULL,
	"tkpas_nosurat_internal" VARCHAR(100) NULL DEFAULT NULL,
	"ref_prog_ungg_rs_rpurs_kode" VARCHAR(2) NULL DEFAULT NULL,
	"tkpas_status_privasi" VARCHAR(1000) NULL DEFAULT NULL,
	"tkpas_is_prb" CHAR(1) NOT NULL,
	"tkpas_is_dilayani" CHAR(1) NULL DEFAULT NULL,
	"tkpas_tgl_dilayani" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_ip_address" VARCHAR(20) NULL DEFAULT NULL,
	"tkpas_is_pasien_privileges" CHAR(1) NOT NULL,
	"tkpas_no_urut_divisi" BIGINT NULL DEFAULT NULL,
	"tkpas_is_final_bisa_pelunasan" CHAR(1) NULL DEFAULT NULL,
	"tkpas_tgl_final_pelunasan" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_userverif_final_lunas" BIGINT NULL DEFAULT NULL,
	"tkpas_is_penguncian_pasien" CHAR(1) NOT NULL,
	"tkpas_kode_booking" VARCHAR(20) NULL DEFAULT NULL,
	"tkpas_is_dokumen_datang" CHAR(1) NULL DEFAULT NULL,
	"tkpas_jam_dokumen_datang" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_user_dokumen_datang" BIGINT NULL DEFAULT NULL,
	"tkpas_id_ihs" VARCHAR(100) NULL DEFAULT NULL,
	"tkpas_is_final_coding" CHAR(1) NULL DEFAULT NULL,
	"tkpas_tgl_final_coding" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_user_final_coding" BIGINT NULL DEFAULT NULL,
	"tkpas_is_batal_final_coding" CHAR(1) NOT NULL,
	"tkpas_tgl_batal_final_coding" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_user_batal_final_coding" BIGINT NULL DEFAULT NULL,
	"tkpas_is_finger" CHAR(1) NULL DEFAULT NULL,
	"tkpas_prosedur_stemi_igd" CHAR(1) NULL DEFAULT NULL,
	"tkpas_prosedur_stemi_igd_mulai" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_prosedur_stemi_igd_stop" TIMESTAMP NULL DEFAULT NULL,
	"tkpas_is_pasien_paket_tind" CHAR(1) NOT NULL,
	"mst_paket_tind_rs_mptrs_kode" VARCHAR(3) NULL DEFAULT NULL,
	"mst_pkt_tind_rs_mptrs_kd_ubah" VARCHAR(3) NULL DEFAULT NULL,
	"tkpas_user_ubah_paket" BIGINT NULL DEFAULT NULL,
	"tkpas_tgl_ubah_paket" TIMESTAMP NULL DEFAULT NULL,
	"map_pkt_tind_rs_mptrcb_id" CHAR(32) NULL DEFAULT NULL,
	"map_pkt_tind_rs_mptrcb_id_ubah" CHAR(32) NULL DEFAULT NULL,
	"tkpas_nosurat_kontrol" VARCHAR(50) NULL DEFAULT NULL,
	"tkpas_status_tuj_registrasi" CHAR(1) NULL DEFAULT NULL,
	"tkpas_shift" BIGINT NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tkpas_id")
);
CREATE INDEX IF NOT EXISTS "MAP_PEMERIKSAAN_PRODUK_MPPR_ID" ON "trans_kunj_pasien" ("map_pemeriksaan_produk_mppr_id");
CREATE INDEX IF NOT EXISTS "TKPAS_TKPAS_ID_UTAMA" ON "trans_kunj_pasien" ("tkpas_id_utama");
CREATE UNIQUE INDEX IF NOT EXISTS "IDX_NOREG" ON "trans_kunj_pasien" ("tkpas_noreg");
CREATE INDEX IF NOT EXISTS "MST_SMF_KODE" ON "trans_kunj_pasien" ("mst_smf_msmf_kode");
CREATE INDEX IF NOT EXISTS "NOMR_IDX" ON "trans_kunj_pasien" ("tkpas_nomr");
CREATE INDEX IF NOT EXISTS "TKPAS_ISBATALIDX" ON "trans_kunj_pasien" ("tkpas_isbatal");
CREATE INDEX IF NOT EXISTS "TKPAS_KDBOOK" ON "trans_kunj_pasien" ("tkpas_kode_booking");
CREATE INDEX IF NOT EXISTS "TKPAS_MDPLY_KODE" ON "trans_kunj_pasien" ("mst_div_ply_mdply_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_MICD10_KODE" ON "trans_kunj_pasien" ("mst_icd10code_micd10_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_MICD10_KODE2" ON "trans_kunj_pasien" ("tkpas_micd10_kode_perujuk");
CREATE INDEX IF NOT EXISTS "TKPAS_MINS_KODE1" ON "trans_kunj_pasien" ("mst_unit_instalasi_mins_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_MINS_KODE2" ON "trans_kunj_pasien" ("mst_unit_ins_mins_kode_perujuk");
CREATE INDEX IF NOT EXISTS "TKPAS_MPG_KODE1" ON "trans_kunj_pasien" ("mst_pegawai_mpg_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_MPG_KODE2" ON "trans_kunj_pasien" ("tkpas_mpg_kode_perujuk");
CREATE INDEX IF NOT EXISTS "TKPAS_MPPKRS_KODE" ON "trans_kunj_pasien" ("mst_ppkrs_mppkrs_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_NOREG_ASAL_IDX" ON "trans_kunj_pasien" ("tkpas_noreg_asal");
CREATE INDEX IF NOT EXISTS "TKPAS_NOSURAT_IDX" ON "trans_kunj_pasien" ("tkpas_nosurat");
CREATE INDEX IF NOT EXISTS "TKPAS_RCM_KODE" ON "trans_kunj_pasien" ("ref_cara_masuk_rcm_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_RJPLY_KODE" ON "trans_kunj_pasien" ("ref_jenis_pelayanan_rjply_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_RKLS_KODE" ON "trans_kunj_pasien" ("ref_kelas_rkls_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_RPM_KODE" ON "trans_kunj_pasien" ("ref_prosedur_masuk_rpm_kode");
CREATE INDEX IF NOT EXISTS "TKPAS_SMF_KODE" ON "trans_kunj_pasien" ("tkpas_smf_perujuk");
CREATE INDEX IF NOT EXISTS "TKPAS_TGL_REG" ON "trans_kunj_pasien" ("tkpas_tgl_reg");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_labu_darah
CREATE TABLE IF NOT EXISTS "trans_labu_darah" (
	"tlabudrh_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tlabudrh_noreg" VARCHAR(21) NULL DEFAULT NULL,
	"tlabudrh_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(6) NULL DEFAULT NULL,
	"trans_ruang_rawat_trrwt_id" BIGINT NULL DEFAULT NULL,
	"tlabudrh_tgl_req" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_no" VARCHAR(25) NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(20) NULL DEFAULT NULL,
	"tlabudrh_rhesus" VARCHAR(20) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tlabudrh_pengambil" VARCHAR(60) NULL DEFAULT NULL,
	"tlabudrh_isbatal" CHAR(1) NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tlabudrh_ket_batal" VARCHAR(60) NULL DEFAULT NULL,
	"tlabudrh_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_produk_mpro_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tlabudrh_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_userinsert" BIGINT NULL DEFAULT NULL,
	"tlabudrh_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_userbatal" BIGINT NULL DEFAULT NULL,
	"tlabudrh_tppas_id" BIGINT NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tlabudrh_tgl_pakai" TIMESTAMP NULL DEFAULT NULL,
	"tlabudrh_is_pasien_rs" CHAR(1) NOT NULL,
	"mst_penrm_donor_mpdu_kode" VARCHAR(10) NULL DEFAULT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NULL DEFAULT NULL,
	"tlabudrh_jumlah_permintaan" BIGINT NULL DEFAULT NULL,
	"tlabudrh_status_verif" CHAR(1) NOT NULL,
	"tlabudrh_no_lot" VARCHAR(30) NULL DEFAULT NULL,
	"tlabudrh_keterangan" VARCHAR(1000) NULL DEFAULT NULL,
	"tlabudrh_is_komponen" CHAR(1) NOT NULL,
	"mst_icd10cd_micd10_kd" VARCHAR(10) NULL DEFAULT NULL,
	"tlabudrh_ket_diag" VARCHAR(1000) NULL DEFAULT NULL,
	"tlabudrh_no_wo" BIGINT NULL DEFAULT NULL,
	"tlabudrh_is_wash" CHAR(1) NOT NULL,
	"mst_peg_res_mpres_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tlabudrh_nama_peminta" VARCHAR(100) NULL DEFAULT NULL,
	"trans_kunj_pas_tkpas_id_pakai" BIGINT NULL DEFAULT NULL,
	"tlabudrh_noreg_pakai" VARCHAR(21) NULL DEFAULT NULL,
	"tlabudrh_tppas_id_pakai" BIGINT NULL DEFAULT NULL,
	"tlabudrh_keterangan_uptd" VARCHAR(1000) NULL DEFAULT NULL,
	"ref_jns_indik_transf_rjit_kode" VARCHAR(2) NULL DEFAULT NULL,
	"tlabudrh_jns_satuan_kantong" CHAR(1) NULL DEFAULT NULL,
	"tlabudrh_volume_kantong" NUMERIC(5,2) NULL DEFAULT NULL,
	"ref_goldar_rgd_kode_konf" VARCHAR(20) NULL DEFAULT NULL,
	"tlabudrh_rhesus_konf" VARCHAR(20) NULL DEFAULT NULL,
	"tlabudrh_is_cito" CHAR(1) NULL DEFAULT NULL,
	"tlabudrh_jenis_pemeriksaan_drh" CHAR(1) NULL DEFAULT NULL,
	"trans_emr_rencana_tind_tert_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tlabudrh_id")
);
CREATE INDEX IF NOT EXISTS "TLABUDRH_MINS_KODE" ON "trans_labu_darah" ("mst_unit_instalasi_mins_kode");
CREATE INDEX IF NOT EXISTS "TLABUDRH_MPDU_KODE" ON "trans_labu_darah" ("mst_penrm_donor_mpdu_kode");
CREATE INDEX IF NOT EXISTS "TLABUDRH_MPG_KODE" ON "trans_labu_darah" ("mst_pegawai_mpg_kode");
CREATE INDEX IF NOT EXISTS "TLABUDRH_MPRES_KODE" ON "trans_labu_darah" ("mst_peg_res_mpres_kode");
CREATE INDEX IF NOT EXISTS "TLABUDRH_MPRO_KODE" ON "trans_labu_darah" ("mst_produk_mpro_kode");
CREATE INDEX IF NOT EXISTS "TLABUDRH_NOMR" ON "trans_labu_darah" ("tlabudrh_nomr");
CREATE INDEX IF NOT EXISTS "TLABUDRH_NOREG" ON "trans_labu_darah" ("tlabudrh_noreg");
CREATE INDEX IF NOT EXISTS "TLABUDRH_RALS_KODE" ON "trans_labu_darah" ("ref_alasan_rals_kode");
CREATE INDEX IF NOT EXISTS "TLABUDRH_RGD_KODE" ON "trans_labu_darah" ("ref_goldar_rgd_kode");
CREATE INDEX IF NOT EXISTS "TLABUDRH_TKPAS_ID" ON "trans_labu_darah" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "TPPASID_LABUDRH_IDX" ON "trans_labu_darah" ("tlabudrh_tppas_id");
CREATE INDEX IF NOT EXISTS "TLABUDRH_TKPAS_ID_PAKAI" ON "trans_labu_darah" ("trans_kunj_pas_tkpas_id_pakai");
CREATE INDEX IF NOT EXISTS "TLABUDRH_TPPAS_ID_PAKAI" ON "trans_labu_darah" ("tlabudrh_tppas_id_pakai");
CREATE INDEX IF NOT EXISTS "TLABUDRH_TRRWT_ID" ON "trans_labu_darah" ("trans_ruang_rawat_trrwt_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_med_check_pendonor
CREATE TABLE IF NOT EXISTS "trans_med_check_pendonor" (
	"tmcp_id" BIGINT NOT NULL,
	"tmcp_tgl_med_check" TIMESTAMP NULL DEFAULT NULL,
	"mst_pend_drh_mpd_no_kartu" VARCHAR(15) NOT NULL,
	"tmcp_jenis_donor" CHAR(1) NOT NULL,
	"tmcp_is_luar_rs" CHAR(1) NOT NULL,
	"tmcp_norm" VARCHAR(15) NULL DEFAULT NULL,
	"tmcp_nama_pasien" VARCHAR(100) NULL DEFAULT NULL,
	"tmcp_nama_rs" VARCHAR(100) NULL DEFAULT NULL,
	"tmcp_bb" BIGINT NULL DEFAULT NULL,
	"tmcp_tb" BIGINT NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL,
	"tmcp_rhesus" CHAR(1) NULL DEFAULT NULL,
	"tmcp_tekanan_darah_atas" BIGINT NULL DEFAULT NULL,
	"tmcp_tekanan_darah_bawah" BIGINT NULL DEFAULT NULL,
	"tmcp_tgl_donasi_terakhir" TIMESTAMP NULL DEFAULT NULL,
	"tmcp_donasi_ke" BIGINT NULL DEFAULT NULL,
	"tmcp_uptd_muptd_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tmcp_status_diterima" CHAR(1) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_hb" VARCHAR(5) NULL DEFAULT NULL,
	"tmcp_nama_petugas_hb" VARCHAR(100) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_aftap" VARCHAR(5) NULL DEFAULT NULL,
	"tmcp_nama_petugas_aftap" VARCHAR(100) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_dkt" VARCHAR(5) NULL DEFAULT NULL,
	"tmcp_nama_petugas_dkt" VARCHAR(100) NULL DEFAULT NULL,
	"tmcp_isbatal" CHAR(1) NOT NULL,
	"tmcp_ket_batal" VARCHAR(100) NULL DEFAULT NULL,
	"tmcp_insertdate" TIMESTAMP NOT NULL,
	"tmcp_userinsert" BIGINT NOT NULL,
	"tmcp_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tpbyr_userbatal" BIGINT NULL DEFAULT NULL,
	"tmcp_lastupdate" TIMESTAMP NOT NULL,
	"tmcp_userupdate" BIGINT NOT NULL,
	"tmcp_alasan" VARCHAR(1000) NULL DEFAULT NULL,
	"tmcp_hb" NUMERIC(5,2) NULL DEFAULT NULL,
	"tmcp_status_diterima_labu" CHAR(1) NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tmcp_alasan_labu" VARCHAR(100) NULL DEFAULT NULL,
	"ref_volume_labu_drh_rvlb_kd" VARCHAR(2) NULL DEFAULT NULL,
	"tmcp_status_apheresis" CHAR(1) NOT NULL,
	"tmcp_volume_labu" BIGINT NULL DEFAULT NULL,
	"ref_jns_kant_uptd_rjku_kode" VARCHAR(3) NULL DEFAULT NULL,
	"mst_peg_resident_mpres_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tmcp_is_resident" CHAR(1) NULL DEFAULT NULL,
	"tmcp_tgl_registrasi" TIMESTAMP NULL DEFAULT NULL,
	"ref_alasan_rals_kode_med_check" VARCHAR(5) NULL DEFAULT NULL,
	"tmcp_is_mobile_unit" CHAR(1) NULL DEFAULT NULL,
	"mst_kel_donor_drh_mkdd_kd" VARCHAR(5) NULL DEFAULT NULL,
	"trans_agenda_uptd_taum_id" BIGINT NULL DEFAULT NULL,
	"tmcp_lokasi_donor" VARCHAR(1000) NULL DEFAULT NULL,
	"tmcp_no_lot_reagensia" VARCHAR(100) NULL DEFAULT NULL,
	"tmcp_ed_lot_reagensia" TIMESTAMP NULL DEFAULT NULL,
	"tmcp_no_lot_reagen_rhesus" VARCHAR(100) NULL DEFAULT NULL,
	"tmcp_ed_lot_reagen_rhesus" TIMESTAMP NULL DEFAULT NULL,
	"tmcp_anamnesa" VARCHAR(4000) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_priksa" VARCHAR(5) NULL DEFAULT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"trans_labu_darah_tlabudrh_id" BIGINT NULL DEFAULT NULL,
	"trans_req_donor_darah_trdd_id" CHAR(32) NULL DEFAULT NULL,
	"ref_penangguhan_donor_rpd_kd" VARCHAR(3) NULL DEFAULT NULL,
	"tmcp_is_cekal" CHAR(1) NULL DEFAULT NULL,
	"ref_als_cekal_dnr_drh_racdd_kd" VARCHAR(3) NULL DEFAULT NULL,
	"tmcp_is_cekal_permanen" CHAR(1) NULL DEFAULT NULL,
	"tmcp_jml_hari_cekal" BIGINT NULL DEFAULT NULL
);
CREATE INDEX IF NOT EXISTS "trans_med_check_pendonor_mst_pend_drh_mpd_no_kartu_tmcp_id_idx" ON "trans_med_check_pendonor" ("mst_pend_drh_mpd_no_kartu", "tmcp_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_mr_pj_dokter_ply
CREATE TABLE IF NOT EXISTS "trans_mr_pj_dokter_ply" (
	"tmrpjply_id" BIGINT NOT NULL,
	"mst_peg_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_jns_pj_dkt_rjpjd_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tmrpjply_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tmrpjply_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_peg_res_mpres_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tmrpjply_nama" VARCHAR(100) NULL DEFAULT NULL,
	"trans_kunj_tkpas_id" BIGINT NULL DEFAULT NULL,
	"tmrpjply_noreg" VARCHAR(25) NULL DEFAULT NULL,
	"tmrpjply_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"tmrpjply_is_input_irm" CHAR(1) NULL DEFAULT NULL,
	"tmrpjply_dokter_sk" VARCHAR(100) NULL DEFAULT NULL,
	"tmrpjply_tgl_mulai" TIMESTAMP NULL DEFAULT NULL,
	"tmrpjply_tgl_selesai" TIMESTAMP NULL DEFAULT NULL,
	"tmrpjply_is_pengganti" CHAR(1) NULL DEFAULT NULL,
	"tmrpjply_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tmrpjply_userinsert" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tmrpjply_id")
);
CREATE INDEX IF NOT EXISTS "TMRPJPLY_MPG_KODE" ON "trans_mr_pj_dokter_ply" ("mst_peg_mpg_kode");
CREATE INDEX IF NOT EXISTS "TMRPJPLY_MPRES_KODE" ON "trans_mr_pj_dokter_ply" ("mst_peg_res_mpres_kode");
CREATE INDEX IF NOT EXISTS "TMRPJPLY_NOMR" ON "trans_mr_pj_dokter_ply" ("tmrpjply_nomr");
CREATE UNIQUE INDEX IF NOT EXISTS "TMRPJPLY_NOREG" ON "trans_mr_pj_dokter_ply" ("tmrpjply_noreg");
CREATE INDEX IF NOT EXISTS "TMRPJPLY_RJPJD_KODE" ON "trans_mr_pj_dokter_ply" ("ref_jns_pj_dkt_rjpjd_kode");
CREATE UNIQUE INDEX IF NOT EXISTS "TMRPJPLY_TKPAS_ID" ON "trans_mr_pj_dokter_ply" ("trans_kunj_tkpas_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_mr_vital_sign
CREATE TABLE IF NOT EXISTS "trans_mr_vital_sign" (
	"tmrvs_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tmrvs_noreg" VARCHAR(21) NOT NULL,
	"tmrvs_nomr" VARCHAR(15) NOT NULL,
	"tmrvs_tgl" TIMESTAMP NOT NULL,
	"tmrvs_sistole" NUMERIC(5,2) NULL DEFAULT NULL,
	"tmrvs_diastole" NUMERIC(5,2) NULL DEFAULT NULL,
	"tmrvs_suhu" NUMERIC(5,2) NULL DEFAULT NULL,
	"tmrvs_nadi" NUMERIC(5,0) NULL DEFAULT NULL,
	"tmrvs_respirasi" BIGINT NULL DEFAULT NULL,
	"tmrvs_is_nyeri" CHAR(1) NULL DEFAULT NULL,
	"tmrvs_skor_nyeri" BIGINT NULL DEFAULT NULL,
	"tmrvs_skor_malnutrisi_gizi" BIGINT NULL DEFAULT NULL,
	"ref_mtd_pnlaian_nyeri_rmpn_kd" VARCHAR(2) NULL DEFAULT NULL,
	"tmrvs_insertdate" TIMESTAMP NOT NULL,
	"tmrvs_userinsert" BIGINT NOT NULL,
	"tmrvs_lastupdate" TIMESTAMP NOT NULL,
	"tmrvs_userupdate" BIGINT NOT NULL,
	"trans_wo_operasi_twopr_id" BIGINT NULL DEFAULT NULL,
	"tmrvs_isi" VARCHAR(100) NULL DEFAULT NULL,
	"tmrvs_tegangan" VARCHAR(100) NULL DEFAULT NULL,
	"tmrvs_irama" VARCHAR(100) NULL DEFAULT NULL,
	"tmrvs_respirasi_tipe" VARCHAR(100) NULL DEFAULT NULL,
	"tmrvs_respirasi_irama" VARCHAR(100) NULL DEFAULT NULL,
	"tmrvs_is_td_tak_terukur" CHAR(1) NOT NULL,
	"tmrvs_status_nadi" CHAR(1) NULL DEFAULT NULL,
	"tmrvs_spo2" BIGINT NULL DEFAULT NULL,
	"trans_monitor_tind_hd_tmthd_id" BIGINT NULL DEFAULT NULL,
	"det_tr_mon_tind_hd_dtmthd_id" BIGINT NULL DEFAULT NULL,
	"trans_transfusi_uptd_ttu_id" BIGINT NULL DEFAULT NULL,
	"tmrvs_tahapan_transfusi" BIGINT NULL DEFAULT NULL,
	"trans_mon_tind_kemo_tmtk_id" BIGINT NULL DEFAULT NULL,
	"tmrvs_kesadaran_pas_inap" CHAR(1) NULL DEFAULT NULL,
	"tmrvs_is_pakai_o2" CHAR(1) NULL DEFAULT NULL,
	"tmrvs_persen_o2" NUMERIC(5,2) NULL DEFAULT NULL,
	"tmrvs_gds" BIGINT NULL DEFAULT NULL,
	"tmrvs_output_urin" BIGINT NULL DEFAULT NULL,
	"trans_emr_transfer_pas_tetp_id" CHAR(32) NULL DEFAULT NULL,
	"tmrvs_gcs_eye" BIGINT NULL DEFAULT NULL,
	"tmrvs_gcs_motorik" BIGINT NULL DEFAULT NULL,
	"tmrvs_gcs_verbal" BIGINT NULL DEFAULT NULL,
	"tmrvs_skor_gcs" BIGINT NULL DEFAULT NULL,
	"tmrvs_discharge" CHAR(1) NULL DEFAULT NULL,
	"tmrvs_proteinura" BIGINT NULL DEFAULT NULL,
	"tmrvs_sianosis" CHAR(1) NULL DEFAULT NULL,
	"tmrvs_kapiler" BIGINT NULL DEFAULT NULL,
	"tmrvs_retraksi" CHAR(1) NULL DEFAULT NULL,
	"tmrvs_skor_ews" BIGINT NULL DEFAULT NULL,
	"tmrvs_jenis_ews" CHAR(1) NOT NULL,
	"tmrvs_is_henti_jantung" CHAR(1) NOT NULL,
	"tmrvs_is_pakai_nebulizer" CHAR(1) NOT NULL,
	"tmrvs_is_muntah" CHAR(1) NOT NULL,
	"tmrvs_suhu_ruang" NUMERIC(5,2) NULL DEFAULT NULL,
	"tmrvs_is_kmc" CHAR(1) NOT NULL,
	"tmrvs_bb" NUMERIC(7,3) NULL DEFAULT NULL,
	PRIMARY KEY ("tmrvs_id")
);
CREATE INDEX IF NOT EXISTS "TMRVS_UPTD_TTU_ID" ON "trans_mr_vital_sign" ("trans_transfusi_uptd_ttu_id");
CREATE INDEX IF NOT EXISTS "TMRVS_TKPAS_ID" ON "trans_mr_vital_sign" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "TMRVS_TMTK_ID" ON "trans_mr_vital_sign" ("trans_mon_tind_kemo_tmtk_id");
CREATE INDEX IF NOT EXISTS "TMRVS_NOMR" ON "trans_mr_vital_sign" ("tmrvs_nomr");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_notifikasi_sistem
CREATE TABLE IF NOT EXISTS "trans_notifikasi_sistem" (
	"tns_id" BIGINT NOT NULL,
	"tns_nama_notifikasi" VARCHAR(100) NOT NULL,
	"tns_ringkasan_notifikasi" VARCHAR(256) NOT NULL,
	"tns_jns_formula" CHAR(1) NOT NULL,
	"tns_formula" VARCHAR(4000) NULL DEFAULT NULL,
	"tns_isi_notifikasi" VARCHAR(4000) NULL DEFAULT NULL,
	"mst_modul_mm_id" BIGINT NULL DEFAULT NULL,
	"mst_group_mg_id" BIGINT NULL DEFAULT NULL,
	"tns_is_pelayanan" CHAR(1) NOT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_unit_msu_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tns_status_tampil" CHAR(1) NULL DEFAULT NULL,
	"tns_is_aktif" CHAR(1) NOT NULL,
	"tns_lastupdate" TIMESTAMP NOT NULL,
	"tns_userupdate" BIGINT NOT NULL,
	"tns_var_name" VARCHAR(255) NULL DEFAULT NULL,
	"tns_header" VARCHAR(1000) NULL DEFAULT NULL,
	"tns_ip_komputer" VARCHAR(1000) NULL DEFAULT NULL,
	PRIMARY KEY ("tns_id")
);
CREATE INDEX IF NOT EXISTS "TNS_MM_ID" ON "trans_notifikasi_sistem" ("mst_modul_mm_id");
CREATE INDEX IF NOT EXISTS "TNS_MG_ID" ON "trans_notifikasi_sistem" ("mst_group_mg_id");
CREATE INDEX IF NOT EXISTS "TNS_MINS_KODE" ON "trans_notifikasi_sistem" ("mst_unit_instalasi_mins_kode");
CREATE INDEX IF NOT EXISTS "TNS_MSU_KODE" ON "trans_notifikasi_sistem" ("mst_unit_msu_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_pci_ambil_darah
CREATE TABLE IF NOT EXISTS "trans_pci_ambil_darah" (
	"tpciad_id" BIGINT NOT NULL,
	"tpciad_tanggal_priksa" TIMESTAMP NOT NULL,
	"tpciad_tanggal_opr" TIMESTAMP NOT NULL,
	"trans_kunj_pas_tkpas_id" BIGINT NOT NULL,
	"tpciad_noreg" VARCHAR(21) NOT NULL,
	"tpciad_nomr" VARCHAR(15) NOT NULL,
	"mst_peg_mpg_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_peg_res_mpres_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tpciad_nama_dokter" VARCHAR(100) NOT NULL,
	"tpciad_is_pesan_darah" CHAR(1) NOT NULL,
	"tpciad_is_digunakan" CHAR(1) NOT NULL,
	"tpciad_insertdate" TIMESTAMP NOT NULL,
	"tpciad_userinsert" BIGINT NOT NULL,
	"tpciad_lastupdate" TIMESTAMP NOT NULL,
	"tpciad_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tpciad_id")
);
CREATE INDEX IF NOT EXISTS "TPCIAD_MPG_KODE" ON "trans_pci_ambil_darah" ("mst_peg_mpg_kode");
CREATE INDEX IF NOT EXISTS "TPCIAD_MPRES_KODE" ON "trans_pci_ambil_darah" ("mst_peg_res_mpres_kode");
CREATE INDEX IF NOT EXISTS "TPCIAD_NOMR" ON "trans_pci_ambil_darah" ("tpciad_nomr");
CREATE INDEX IF NOT EXISTS "TPCIAD_NOREG" ON "trans_pci_ambil_darah" ("tpciad_noreg");
CREATE INDEX IF NOT EXISTS "TPCIAD_TKPAS_ID" ON "trans_pci_ambil_darah" ("trans_kunj_pas_tkpas_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_pelayanan_pasien
CREATE TABLE IF NOT EXISTS "trans_pelayanan_pasien" (
	"tppas_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tppas_noreg" VARCHAR(25) NOT NULL,
	"tppas_nomr" VARCHAR(25) NOT NULL,
	"mst_paket_tarif_mpt_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_produk_mpro_kode" VARCHAR(10) NOT NULL,
	"tppas_qty" VARCHAR(3) NOT NULL,
	"tppas_tgl_ply" TIMESTAMP NOT NULL,
	"tppas_is_cito" CHAR(1) NULL DEFAULT NULL,
	"tppas_harga" BIGINT NULL DEFAULT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(6) NULL DEFAULT NULL,
	"trans_ruang_rawat_trrwt_id" BIGINT NULL DEFAULT NULL,
	"tppas_status_batal" CHAR(1) NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tppas_ket_batal" VARCHAR(255) NULL DEFAULT NULL,
	"tppas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tppas_userupdate" BIGINT NULL DEFAULT NULL,
	"tppas_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tppas_userinsert" BIGINT NULL DEFAULT NULL,
	"tppas_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tppas_userbatal" BIGINT NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tppas_is_autocharge" CHAR(1) NOT NULL,
	"tppas_keterangan" VARCHAR(1000) NULL DEFAULT NULL,
	"mst_icd9cm_micd9cm_kode" VARCHAR(15) NULL DEFAULT NULL,
	"tppas_is_rujuk_luar_rs" CHAR(1) NOT NULL,
	"tppas_status_pelayanan" VARCHAR(2) NULL DEFAULT NULL,
	"mst_tind_idi_mtidi_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_pkt_prod_mppro_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tppas_nominal_overhead" NUMERIC(17,2) NULL DEFAULT NULL,
	"tppas_nominal_total_overhead" NUMERIC(17,2) NULL DEFAULT NULL,
	"tppas_nominal_unit_cost" NUMERIC(17,2) NULL DEFAULT NULL,
	"tppas_nominal_total_unit_cost" NUMERIC(17,2) NULL DEFAULT NULL,
	"tppas_nominal_bov_gaji" NUMERIC(17,2) NULL DEFAULT NULL,
	"tppas_nominal_bov_rutin" NUMERIC(17,2) NULL DEFAULT NULL,
	"tppas_nominal_bov_penyusutan" NUMERIC(17,2) NULL DEFAULT NULL,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tppas_id")
);
CREATE INDEX IF NOT EXISTS "TPPAS_TKPAS_ID" ON "trans_pelayanan_pasien" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "NOREG_TR_PLY_PAS_IDX" ON "trans_pelayanan_pasien" ("tppas_noreg");
CREATE INDEX IF NOT EXISTS "TPPAS_MINS_KODE" ON "trans_pelayanan_pasien" ("mst_unit_instalasi_mins_kode");
CREATE INDEX IF NOT EXISTS "TPPAS_MPRO_KODE" ON "trans_pelayanan_pasien" ("mst_produk_mpro_kode");
CREATE INDEX IF NOT EXISTS "TPPAS_NOMR" ON "trans_pelayanan_pasien" ("tppas_nomr");
CREATE INDEX IF NOT EXISTS "TPPAS_RALS_KODE" ON "trans_pelayanan_pasien" ("ref_alasan_rals_kode");
CREATE INDEX IF NOT EXISTS "TPPAS_STATUS_BATAL" ON "trans_pelayanan_pasien" ("tppas_status_batal");
CREATE INDEX IF NOT EXISTS "TPPAS_TGL_PLY_NATIVE" ON "trans_pelayanan_pasien" ("tppas_tgl_ply");
CREATE INDEX IF NOT EXISTS "TPPAS_TRRWT_ID" ON "trans_pelayanan_pasien" ("trans_ruang_rawat_trrwt_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_penerimaan_darah_luar_rs
CREATE TABLE IF NOT EXISTS "trans_penerimaan_darah_luar_rs" (
	"tpdlrs_id" BIGINT NOT NULL,
	"tpdlrs_no_permintaan" VARCHAR(30) NULL DEFAULT NULL,
	"tpdlrs_tgl_permintaan" TIMESTAMP NULL DEFAULT NULL,
	"tpdlrs_no_penerimaan" VARCHAR(30) NOT NULL,
	"tpdlrs_tgl_penerimaan" TIMESTAMP NOT NULL,
	"mst_ppkrs_mppkrs_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tpdlrs_nama_instansi" VARCHAR(100) NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"tpdlrs_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"mst_peg_mpg_kode_terima" VARCHAR(5) NULL DEFAULT NULL,
	"tpdlrs_nama_peg_terima" VARCHAR(100) NULL DEFAULT NULL,
	"tpdlrs_nama_penyerah" VARCHAR(100) NULL DEFAULT NULL,
	"tpdlrs_isbatal" CHAR(1) NOT NULL DEFAULT '0',
	"tpdlrs_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tpdlrs_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tpdlrs_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tpdlrs_userbatal" BIGINT NULL DEFAULT NULL,
	"tpdlrs_insertdate" TIMESTAMP NOT NULL,
	"tpdlrs_userinsert" BIGINT NOT NULL,
	"tpdlrs_lastupdate" TIMESTAMP NOT NULL,
	"tpdlrs_userupdate" BIGINT NOT NULL,
	"tpdlrs_is_selesai" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("tpdlrs_id")
);
CREATE INDEX IF NOT EXISTS "TPDLRS_MPPKRS_KODE" ON "trans_penerimaan_darah_luar_rs" ("mst_ppkrs_mppkrs_kode");
CREATE INDEX IF NOT EXISTS "TPDLRS_TKPAS_ID" ON "trans_penerimaan_darah_luar_rs" ("trans_kunj_pasien_tkpas_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_penerimaan_labu_darah
CREATE TABLE IF NOT EXISTS "trans_penerimaan_labu_darah" (
	"tpld_id" BIGINT NOT NULL,
	"mst_barang_mb_kode" VARCHAR(60) NULL DEFAULT NULL,
	"tpld_kode_labu" VARCHAR(30) NOT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NOT NULL,
	"tpld_status_penerimaan" VARCHAR(1) NOT NULL,
	"tpld_status_labu" VARCHAR(2) NOT NULL,
	"tpld_tgl_penerimaan" TIMESTAMP NULL DEFAULT NULL,
	"tpld_tgl_mutasi_terakhir" TIMESTAMP NULL DEFAULT NULL,
	"mst_ruang_rs_msrrs_kode" VARCHAR(50) NULL DEFAULT NULL,
	"tpld_tgl_ed_labu" TIMESTAMP NULL DEFAULT NULL,
	"tpld_insertdate" TIMESTAMP NOT NULL,
	"tpld_userinsert" BIGINT NOT NULL,
	"tpld_lastupdate" TIMESTAMP NOT NULL,
	"tpld_userupdate" BIGINT NOT NULL,
	"tpld_norak" VARCHAR(20) NULL DEFAULT NULL,
	"ref_volume_labu_drh_rvlb_kd" VARCHAR(2) NULL DEFAULT NULL,
	"tpld_volume_lain" NUMERIC(17,2) NULL DEFAULT NULL,
	"tpld_status_apheresis" CHAR(1) NOT NULL DEFAULT '0',
	"ref_jns_kant_uptd_rjku_kode" VARCHAR(3) NULL DEFAULT NULL,
	"tpld_status_lokasi_labu" VARCHAR(2) NULL DEFAULT NULL,
	"tpld_kode_fisik" VARCHAR(30) NULL DEFAULT NULL,
	"tpld_is_ppk_lain" CHAR(1) NOT NULL DEFAULT '0',
	"mst_ppkrs_mppkrs_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tpld_nama_ppk" VARCHAR(200) NULL DEFAULT NULL,
	"trans_med_checkup_tmcp_id" BIGINT NULL DEFAULT NULL,
	"tpld_is_batal" CHAR(1) NOT NULL DEFAULT '0',
	"tpld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tpld_userbatal" BIGINT NULL DEFAULT NULL,
	"tpld_kode_labu_asal" VARCHAR(30) NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL,
	"tpld_rhesus" CHAR(1) NULL DEFAULT NULL,
	"tpld_tgl_aftaf_drh_luar_rs" TIMESTAMP NULL DEFAULT NULL,
	"tpld_tgl_priksa_drh_luar_rs" TIMESTAMP NULL DEFAULT NULL,
	"tr_pnrm_drh_lrs_tpdlrs_id" BIGINT NULL DEFAULT NULL,
	"tpld_no_lot_aftap" VARCHAR(30) NULL DEFAULT NULL,
	"tpld_merk_kantong" VARCHAR(100) NULL DEFAULT NULL,
	"tpld_durasi_aftap" BIGINT NULL DEFAULT NULL,
	"tpld_no_blood_mixer" VARCHAR(30) NULL DEFAULT NULL,
	"tpld_no_bed_donor" VARCHAR(30) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_aftap" VARCHAR(5) NULL DEFAULT NULL,
	"tpld_nama_petugas_aftap" VARCHAR(100) NULL DEFAULT NULL,
	"tpld_kondisi_kemasan" CHAR(1) NULL DEFAULT NULL,
	"tpld_warna_antikoagulan" CHAR(1) NULL DEFAULT NULL,
	"tpld_kelembaban_kantong" CHAR(1) NULL DEFAULT NULL,
	"tpld_kondisi_jarum" CHAR(1) NULL DEFAULT NULL,
	"tpld_kondisi_selang" CHAR(1) NULL DEFAULT NULL,
	"ref_lok_proses_uptd_rlpu_kode" VARCHAR(2) NULL DEFAULT NULL,
	"tpld_status_release" CHAR(1) NOT NULL DEFAULT '1',
	"tpld_tgl_status_release" TIMESTAMP NULL DEFAULT NULL,
	"tpld_tgl_olah" TIMESTAMP NULL DEFAULT NULL,
	"tpld_is_for_fractionation" CHAR(1) NOT NULL DEFAULT '0',
	"mst_tmp_cool_brg_rs_mtcbrs_kd" VARCHAR(5) NULL DEFAULT NULL,
	"tpld_no_baris" BIGINT NULL DEFAULT NULL,
	"det_mst_kant_labu_drh_dmkld_kd" VARCHAR(5) NULL DEFAULT NULL
);
CREATE INDEX IF NOT EXISTS "trans_penerimaan_labu_darah_tpld_kode_labu_tpld_id_idx" ON "trans_penerimaan_labu_darah" ("tpld_kode_labu", "tpld_id");
CREATE INDEX IF NOT EXISTS "trans_penerimaan_labu_darah_tpld_kode_labu_tpld_id_idx1" ON "trans_penerimaan_labu_darah" ("tpld_kode_labu", "tpld_id");
CREATE INDEX IF NOT EXISTS "trans_penerimaan_labu_darah_tmcp_id_idx" ON "trans_penerimaan_labu_darah" ("trans_med_checkup_tmcp_id", "tpld_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_pengumuman_rs
CREATE TABLE IF NOT EXISTS "trans_pengumuman_rs" (
	"tprs_id" BIGINT NOT NULL,
	"tprs_judul" VARCHAR(255) NULL DEFAULT NULL,
	"tprs_ringkasan" VARCHAR(1000) NULL DEFAULT NULL,
	"tprs_isi" VARCHAR(4000) NULL DEFAULT NULL,
	"tprs_kategori" CHAR(1) NULL DEFAULT NULL,
	"tprs_tgl_awal_tampil" TIMESTAMP NULL DEFAULT NULL,
	"tprs_tgl_akhir_tampil" TIMESTAMP NULL DEFAULT NULL,
	"tprs_mu_id" BIGINT NULL DEFAULT NULL,
	"tprs_lokasi_image" VARCHAR(255) NULL DEFAULT NULL,
	"tprs_isaktif" CHAR(1) NULL DEFAULT NULL,
	"tprs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tprs_userupdate" BIGINT NULL DEFAULT NULL,
	"tprs_warna" VARCHAR(60) NULL DEFAULT NULL,
	"tprs_mg_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tprs_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_privileges
CREATE TABLE IF NOT EXISTS "trans_privileges" (
	"mst_group_mg_id" BIGINT NOT NULL,
	"mst_application_ma_id" BIGINT NOT NULL,
	PRIMARY KEY ("mst_group_mg_id", "mst_application_ma_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_reaksi_transfusi
CREATE TABLE IF NOT EXISTS "trans_reaksi_transfusi" (
	"trt_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"trt_noreg" VARCHAR(21) NOT NULL,
	"trt_mr" VARCHAR(15) NOT NULL,
	"trt_tgl_transfusi" TIMESTAMP NOT NULL,
	"trt_reaksi" VARCHAR(1000) NOT NULL,
	"trt_lastupdate" TIMESTAMP NOT NULL,
	"trt_userupdate" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("trt_id")
);
CREATE INDEX IF NOT EXISTS "TRT_TKPAS_ID" ON "trans_reaksi_transfusi" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "TRT_MR" ON "trans_reaksi_transfusi" ("trt_mr");
CREATE INDEX IF NOT EXISTS "TRT_NOREG" ON "trans_reaksi_transfusi" ("trt_noreg");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_registrasi_keluar
CREATE TABLE IF NOT EXISTS "trans_registrasi_keluar" (
	"tregkel_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tregkel_noreg" VARCHAR(21) NOT NULL,
	"tregkel_nomr" VARCHAR(15) NOT NULL,
	"tregkel_tgljam_keluar" TIMESTAMP NULL DEFAULT NULL,
	"ref_cara_keluar_rck_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_keadaan_keluar_rkk_kode" VARCHAR(15) NULL DEFAULT NULL,
	"tregkel_is_meninggal" CHAR(1) NULL DEFAULT NULL,
	"tregkel_tgljam_meninggal" TIMESTAMP NULL DEFAULT NULL,
	"ref_sebab_meninggal_rsm_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_jenis_diagnosa_rjdiag_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tregkel_diagnosa" VARCHAR(1024) NULL DEFAULT NULL,
	"mst_icd10code_micd10_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tregkel_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tregkel_userupdate" BIGINT NULL DEFAULT NULL,
	"mst_ppkrs_mppkrs_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tregkel_ket_diag" VARCHAR(1000) NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tregkel_nama_ppk" VARCHAR(100) NULL DEFAULT NULL,
	"mst_unit_instalasi_mins_kode" VARCHAR(10) NULL DEFAULT NULL,
	"tregkel_ket_keluar" VARCHAR(1000) NULL DEFAULT NULL,
	"tregkel_is_batch" CHAR(1) NOT NULL,
	"tregkel_alasan" VARCHAR(1000) NULL DEFAULT NULL,
	"tregkel_is_jadwal_penunjang" CHAR(1) NOT NULL,
	"tregkel_status_kunj_berikutnya" CHAR(1) NULL DEFAULT NULL,
	"tregkel_no_surat_kematian" VARCHAR(100) NULL DEFAULT NULL,
	"tregkel_ket_pulang" VARCHAR(1000) NULL DEFAULT NULL,
	"ref_alasan_rals_kode_pulang" VARCHAR(5) NULL DEFAULT NULL,
	"tregkel_poli_tujuan" VARCHAR(100) NULL DEFAULT NULL,
	"tregkel_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tregkel_userinsert" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tregkel_id")
);
CREATE INDEX IF NOT EXISTS "REGKEL_NOMR_IDX" ON "trans_registrasi_keluar" ("tregkel_nomr");
CREATE UNIQUE INDEX IF NOT EXISTS "REGKEL_NOREG_IDX" ON "trans_registrasi_keluar" ("tregkel_noreg");
CREATE INDEX IF NOT EXISTS "TREGKEL_MICD10_KODE" ON "trans_registrasi_keluar" ("mst_icd10code_micd10_kode");
CREATE INDEX IF NOT EXISTS "TREGKEL_MINS_KODE" ON "trans_registrasi_keluar" ("mst_unit_instalasi_mins_kode");
CREATE INDEX IF NOT EXISTS "TREGKEL_MPG_KODE" ON "trans_registrasi_keluar" ("mst_pegawai_mpg_kode");
CREATE INDEX IF NOT EXISTS "TREGKEL_MPPKRS_KODE" ON "trans_registrasi_keluar" ("mst_ppkrs_mppkrs_kode");
CREATE INDEX IF NOT EXISTS "TREGKEL_RCK_KODE" ON "trans_registrasi_keluar" ("ref_cara_keluar_rck_kode");
CREATE INDEX IF NOT EXISTS "TREGKEL_RJDIAG_KODE" ON "trans_registrasi_keluar" ("ref_jenis_diagnosa_rjdiag_kode");
CREATE INDEX IF NOT EXISTS "TREGKEL_RKK_KODE" ON "trans_registrasi_keluar" ("ref_keadaan_keluar_rkk_kode");
CREATE INDEX IF NOT EXISTS "TREGKEL_RSM_KODE" ON "trans_registrasi_keluar" ("ref_sebab_meninggal_rsm_kode");
CREATE INDEX IF NOT EXISTS "TREGKEL_TGLJAM_KELUAR" ON "trans_registrasi_keluar" ("tregkel_tgljam_keluar");
CREATE UNIQUE INDEX IF NOT EXISTS "TREGKEL_TKPAS_ID" ON "trans_registrasi_keluar" ("trans_kunj_pasien_tkpas_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_request_donor
CREATE TABLE IF NOT EXISTS "trans_request_donor" (
	"trd_id" BIGINT NOT NULL,
	"trans_med_checkup_tmcp_id" BIGINT NOT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NOT NULL,
	"trd_isbatal" CHAR(1) NOT NULL,
	"trd_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"trd_insertdate" TIMESTAMP NOT NULL,
	"trd_userinsert" BIGINT NOT NULL,
	"trd_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"trd_userbatal" BIGINT NULL DEFAULT NULL,
	"trd_lastupdate" TIMESTAMP NOT NULL,
	"trd_userupdate" BIGINT NOT NULL,
	"trd_tanggal_rencana" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("trd_id")
);
CREATE INDEX IF NOT EXISTS "TRD_RJDRH_KODE" ON "trans_request_donor" ("ref_jenis_darah_rjdrh_kode");
CREATE INDEX IF NOT EXISTS "TRD_TMCP_ID" ON "trans_request_donor" ("trans_med_checkup_tmcp_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_request_donor_darah
CREATE TABLE IF NOT EXISTS "trans_request_donor_darah" (
	"trdd_id" CHAR(32) NOT NULL,
	"trdd_tgl_request" TIMESTAMP NOT NULL,
	"trdd_status_pendonor" CHAR(1) NOT NULL,
	"trdd_no_ident" VARCHAR(30) NOT NULL,
	"trdd_nama" VARCHAR(100) NOT NULL,
	"trdd_gender" CHAR(1) NOT NULL,
	"trdd_tempat_lahir" VARCHAR(100) NULL DEFAULT NULL,
	"trdd_tanggal_lahir" TIMESTAMP NOT NULL,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL,
	"trdd_nama_alamat" VARCHAR(1000) NULL DEFAULT NULL,
	"trdd_rt" VARCHAR(10) NULL DEFAULT NULL,
	"trdd_rw" VARCHAR(10) NULL DEFAULT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(10) NULL DEFAULT NULL,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL,
	"trdd_bb" BIGINT NULL DEFAULT NULL,
	"trdd_tb" BIGINT NULL DEFAULT NULL,
	"trdd_tgl_donor_terakhir" TIMESTAMP NULL DEFAULT NULL,
	"trdd_tempat_donor_terakhir" VARCHAR(100) NULL DEFAULT NULL,
	"trdd_donor_ke" BIGINT NULL DEFAULT NULL,
	"trdd_no_kartu_donor" VARCHAR(30) NULL DEFAULT NULL,
	"ref_pekerjaan_rpk_kode" VARCHAR(5) NULL DEFAULT NULL,
	"trdd_telp" VARCHAR(15) NOT NULL,
	"ref_goldar_rgd_kode" VARCHAR(5) NULL DEFAULT NULL,
	"trdd_insertdate" TIMESTAMP NOT NULL,
	"trdd_userinsert" BIGINT NOT NULL,
	"trdd_lastupdate" TIMESTAMP NOT NULL,
	"trdd_userupdate" BIGINT NOT NULL,
	"trdd_tanggal_rencana" TIMESTAMP NULL DEFAULT NULL,
	"trans_kegiatan_uptd_tku_id" BIGINT NULL DEFAULT NULL,
	"trdd_no_antrian_kegiatan" VARCHAR(4) NULL DEFAULT NULL,
	"trans_agenda_uptd_taum_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("trdd_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_ruang_rawat
CREATE TABLE IF NOT EXISTS "trans_ruang_rawat" (
	"trrwt_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"trrwt_noreg" VARCHAR(30) NULL DEFAULT NULL,
	"trrwt_nomr" VARCHAR(25) NULL DEFAULT NULL,
	"trrwt_tgl_masuk" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_tgl_keluar" TIMESTAMP NULL DEFAULT NULL,
	"mst_ruang_msr_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_kmr_rwt_mkrwt_kode" VARCHAR(10) NULL DEFAULT NULL,
	"mst_bed_rwt_mbrwt_kode" VARCHAR(15) NULL DEFAULT NULL,
	"trrwt_istitip" CHAR(1) NULL DEFAULT NULL,
	"trrwt_nomr_gabung" VARCHAR(25) NULL DEFAULT NULL,
	"ref_kls_rlks_kode_titip" VARCHAR(5) NULL DEFAULT NULL,
	"ref_kelas_rkls_kode" VARCHAR(5) NULL DEFAULT NULL,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL,
	"trrwt_ket_batal" VARCHAR(60) NULL DEFAULT NULL,
	"trrwt_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_userupdate" BIGINT NULL DEFAULT NULL,
	"trrwt_isbatal" CHAR(1) NULL DEFAULT NULL,
	"trrwt_dateinsert" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_userinsert" BIGINT NULL DEFAULT NULL,
	"trrwt_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_userbatal" BIGINT NULL DEFAULT NULL,
	"trrwt_nourut" BIGINT NULL DEFAULT NULL,
	"ref_alasan_rals_kode_mut" VARCHAR(5) NULL DEFAULT NULL,
	"trrwt_tgl_hitung" TIMESTAMP NULL DEFAULT NULL,
	"trrwt_ket_mutasi" VARCHAR(255) NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"trans_rrwt_asal" BIGINT NULL DEFAULT NULL,
	"trrwt_isfinal_titip" CHAR(1) NOT NULL,
	"trrwt_ket_final_titip" VARCHAR(1000) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_prwt" VARCHAR(5) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_plks" VARCHAR(5) NULL DEFAULT NULL,
	"trrwt_is_terima" CHAR(1) NOT NULL,
	"ref_jns_kmr_kemk_rjkk_kode" VARCHAR(2) NULL DEFAULT NULL,
	"trrwt_is_buka_billing" CHAR(1) NOT NULL,
	"trrwt_ket_buka_billing" VARCHAR(1000) NULL DEFAULT NULL,
	PRIMARY KEY ("trrwt_id")
);
CREATE INDEX IF NOT EXISTS "TRRWT_TKPAS_ID" ON "trans_ruang_rawat" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "TRRWT_TRRWT_ID" ON "trans_ruang_rawat" ("trans_rrwt_asal");
CREATE INDEX IF NOT EXISTS "MKRWT_IDX" ON "trans_ruang_rawat" ("mst_kmr_rwt_mkrwt_kode");
CREATE INDEX IF NOT EXISTS "TRRWT_MBRWT_KODE" ON "trans_ruang_rawat" ("mst_bed_rwt_mbrwt_kode");
CREATE INDEX IF NOT EXISTS "TRRWT_MPG_KODE" ON "trans_ruang_rawat" ("mst_pegawai_mpg_kode");
CREATE INDEX IF NOT EXISTS "TRRWT_MPG_KODE_PLKS" ON "trans_ruang_rawat" ("mst_pegawai_mpg_kode_plks");
CREATE INDEX IF NOT EXISTS "TRRWT_MPG_KODE_PRWT" ON "trans_ruang_rawat" ("mst_pegawai_mpg_kode_prwt");
CREATE INDEX IF NOT EXISTS "TRRWT_MSMF_KODE" ON "trans_ruang_rawat" ("mst_smf_msmf_kode");
CREATE INDEX IF NOT EXISTS "TRRWT_MSR_KODE" ON "trans_ruang_rawat" ("mst_ruang_msr_kode");
CREATE INDEX IF NOT EXISTS "TRRWT_NOMR" ON "trans_ruang_rawat" ("trrwt_nomr");
CREATE INDEX IF NOT EXISTS "TRRWT_NOREG_IDX" ON "trans_ruang_rawat" ("trrwt_noreg");
CREATE INDEX IF NOT EXISTS "TRRWT_RALS_KODE" ON "trans_ruang_rawat" ("ref_alasan_rals_kode");
CREATE INDEX IF NOT EXISTS "TRRWT_RALS_KODE2" ON "trans_ruang_rawat" ("ref_alasan_rals_kode_mut");
CREATE INDEX IF NOT EXISTS "TRRWT_RKLS_KODE1" ON "trans_ruang_rawat" ("ref_kls_rlks_kode_titip");
CREATE INDEX IF NOT EXISTS "TRRWT_RKLS_KODE2" ON "trans_ruang_rawat" ("ref_kelas_rkls_kode");
CREATE INDEX IF NOT EXISTS "TRRWT_TGL_KELUAR" ON "trans_ruang_rawat" ("trrwt_tgl_keluar");
CREATE INDEX IF NOT EXISTS "TRRWT_TGL_MASUK" ON "trans_ruang_rawat" ("trrwt_tgl_masuk");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_sample_pasien_labu_darah
CREATE TABLE IF NOT EXISTS "trans_sample_pasien_labu_darah" (
	"tspld_id" BIGINT NOT NULL,
	"trans_labu_drh_tlabudrh_id" BIGINT NOT NULL,
	"tspld_no_sample" VARCHAR(20) NOT NULL,
	"tspld_isbatal" CHAR(1) NOT NULL,
	"tspld_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tspld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tspld_userbatal" BIGINT NULL DEFAULT NULL,
	"tspld_insertdate" TIMESTAMP NOT NULL,
	"tspld_userinsert" BIGINT NOT NULL,
	"tspld_lastupdate" TIMESTAMP NOT NULL,
	"tspld_userupdate" BIGINT NOT NULL,
	"tspld_tgl_ambil" TIMESTAMP NULL DEFAULT NULL,
	"tspld_status_verif" CHAR(1) NOT NULL,
	PRIMARY KEY ("tspld_id")
);
CREATE INDEX IF NOT EXISTS "TSPLD_NO_SAMPLE" ON "trans_sample_pasien_labu_darah" ("tspld_no_sample");
CREATE INDEX IF NOT EXISTS "TSPLD_TLABUDRH_ID" ON "trans_sample_pasien_labu_darah" ("trans_labu_drh_tlabudrh_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_skrining_labu_darah
CREATE TABLE IF NOT EXISTS "trans_skrining_labu_darah" (
	"tsld_id" BIGINT NOT NULL,
	"ref_skrin_tes_drh_rstd_kode" VARCHAR(2) NOT NULL,
	"tsld_kode_labu" VARCHAR(30) NOT NULL,
	"tsld_tanggal" TIMESTAMP NOT NULL,
	"tsld_hasil" CHAR(1) NOT NULL,
	"tsld_insertdate" TIMESTAMP NOT NULL,
	"tsld_userinsert" BIGINT NOT NULL,
	"tsld_lastupdate" TIMESTAMP NOT NULL,
	"tsld_userupdate" BIGINT NOT NULL,
	"tsld_nilai" NUMERIC(6,2) NULL DEFAULT NULL,
	"tsld_is_cekal" CHAR(1) NOT NULL,
	"tsld_alasan_cekal" VARCHAR(1000) NULL DEFAULT NULL,
	"tsld_urutan" BIGINT NOT NULL,
	"ref_reag_skrin_drh_rrsd_kode" VARCHAR(2) NULL DEFAULT NULL,
	"tsld_nilai2" NUMERIC(6,2) NULL DEFAULT NULL,
	"tsld_nilai3" NUMERIC(6,2) NULL DEFAULT NULL,
	"tsld_nilai4" NUMERIC(6,2) NULL DEFAULT NULL,
	"tsld_nilai1" NUMERIC(6,2) NULL DEFAULT NULL,
	"ref_alat_uptd_rau_kode" VARCHAR(2) NULL DEFAULT NULL,
	"tsld_no_lot_reagent" VARCHAR(30) NULL DEFAULT NULL,
	"tsld_ed_reagent" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_periksa" VARCHAR(5) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_cek" VARCHAR(5) NULL DEFAULT NULL,
	"ref_penangguhan_donor_rpd_kd" VARCHAR(3) NULL DEFAULT NULL,
	"ref_als_cekal_dnr_drh_racdd_kd" VARCHAR(3) NULL DEFAULT NULL,
	"tsld_is_cekal_permanen" CHAR(1) NOT NULL,
	"tsld_jml_hari_cekal" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tsld_id")
);
CREATE INDEX IF NOT EXISTS "TSLD_KODE_LABU" ON "trans_skrining_labu_darah" ("tsld_kode_labu");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_status_kunj_pasien
CREATE TABLE IF NOT EXISTS "trans_status_kunj_pasien" (
	"tskpas_noreg" VARCHAR(25) NOT NULL,
	"tskpas_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"ref_status_kunj_kode_reg" CHAR(2) NOT NULL,
	"ref_status_kunj_kode_ply" CHAR(2) NOT NULL,
	"ref_status_kunj_kode_byr" CHAR(2) NOT NULL,
	"ref_status_kunj_kode_rgn" CHAR(2) NOT NULL,
	"ref_status_kunj_kode_piut" CHAR(2) NOT NULL,
	"tskpas_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tskpas_userupdate" BIGINT NULL DEFAULT NULL,
	"tskpas_ket_belum_close" VARCHAR(1000) NULL DEFAULT NULL,
	"tskpas_tgl_insert_alasan" TIMESTAMP NULL DEFAULT NULL,
	"tskpas_user_insert_alasan" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tskpas_noreg")
);
CREATE INDEX IF NOT EXISTS "TSKPAS_NOMR" ON "trans_status_kunj_pasien" ("tskpas_nomr");
CREATE INDEX IF NOT EXISTS "TSKPAS_REG_STATUS" ON "trans_status_kunj_pasien" ("tskpas_noreg", "ref_status_kunj_kode_byr");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_stop_hari_rawat
CREATE TABLE IF NOT EXISTS "trans_stop_hari_rawat" (
	"tshrwt_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"tshrwt_noreg" VARCHAR(21) NULL DEFAULT NULL,
	"tshrwt_nomr" VARCHAR(15) NULL DEFAULT NULL,
	"tshrwt_tgljam_stop" TIMESTAMP NULL DEFAULT NULL,
	"ref_cara_keluar_rck_kode" VARCHAR(15) NULL DEFAULT NULL,
	"ref_keadaan_keluar_rkk_kode" VARCHAR(15) NULL DEFAULT NULL,
	"tshrwt_is_meninggal" CHAR(1) NULL DEFAULT NULL,
	"tshrwt_tgljam_meninggal" TIMESTAMP NULL DEFAULT NULL,
	"ref_sebab_meninggal_rsm_kode" VARCHAR(15) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tshrwt_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tshrwt_userupdate" BIGINT NULL DEFAULT NULL,
	"tr_opclose_shift_ttockrs_id" BIGINT NULL DEFAULT NULL,
	"tshrwt_status_verif" CHAR(1) NULL DEFAULT NULL,
	"tshrwt_tgl_verif" TIMESTAMP NULL DEFAULT NULL,
	"tshrwt_userverif" BIGINT NULL DEFAULT NULL,
	"tshrwt_is_buka_billing" CHAR(1) NOT NULL,
	"tshrwt_ket_buka_billing" VARCHAR(1000) NULL DEFAULT NULL,
	PRIMARY KEY ("tshrwt_id")
);
CREATE UNIQUE INDEX IF NOT EXISTS "TSHRWT_TKPAS_ID" ON "trans_stop_hari_rawat" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "TSHRWT_TGLJAM_STOP" ON "trans_stop_hari_rawat" ("tshrwt_tgljam_stop");
CREATE INDEX IF NOT EXISTS "TSHRWT_MPG_KODE" ON "trans_stop_hari_rawat" ("mst_pegawai_mpg_kode");
CREATE INDEX IF NOT EXISTS "TSHRWT_NOMR" ON "trans_stop_hari_rawat" ("tshrwt_nomr");
CREATE INDEX IF NOT EXISTS "TSHRWT_NOREG" ON "trans_stop_hari_rawat" ("tshrwt_noreg");
CREATE INDEX IF NOT EXISTS "TSHRWT_RCK_KODE" ON "trans_stop_hari_rawat" ("ref_cara_keluar_rck_kode");
CREATE INDEX IF NOT EXISTS "TSHRWT_RKK_KODE" ON "trans_stop_hari_rawat" ("ref_keadaan_keluar_rkk_kode");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_terima_labu_darah_uptd
CREATE TABLE IF NOT EXISTS "trans_terima_labu_darah_uptd" (
	"ttldu_id" BIGINT NOT NULL,
	"ttldu_no_dokumen_terima" VARCHAR(30) NOT NULL,
	"ttldu_tgl_dokumen_terima" TIMESTAMP NOT NULL,
	"ttldu_jenis_terima" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_terima" VARCHAR(5) NOT NULL,
	"ttldu_isbatal" CHAR(1) NOT NULL,
	"ttldu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"ttldu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"ttldu_userbatal" BIGINT NULL DEFAULT NULL,
	"ttldu_insertdate" TIMESTAMP NOT NULL,
	"ttldu_userinsert" BIGINT NOT NULL,
	"ttldu_lastupdate" TIMESTAMP NOT NULL,
	"ttldu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("ttldu_id")
);

-- Data exporting was unselected.

-- Dumping structure for table public.trans_transfusi_pas_thalass
CREATE TABLE IF NOT EXISTS "trans_transfusi_pas_thalass" (
	"ttpt_id" BIGINT NOT NULL,
	"trans_reg_penya_khus_trpk_id" BIGINT NOT NULL,
	"ttpt_transfusi_dependent" CHAR(1) NOT NULL,
	"ttpt_bulan_mulai_transfusi" TIMESTAMP NULL DEFAULT NULL,
	"ttpt_freq_transfusi" BIGINT NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NOT NULL,
	"ttpt_tgl_terakhir_transfusi" TIMESTAMP NULL DEFAULT NULL,
	"ttpt_tgl_first_chelat_therapy" TIMESTAMP NULL DEFAULT NULL,
	"ref_chelat_agent_tha_rcat_kode" VARCHAR(2) NULL DEFAULT NULL,
	"ttpt_insertdate" TIMESTAMP NOT NULL,
	"ttpt_userinsert" BIGINT NOT NULL,
	"ttpt_lastupdate" TIMESTAMP NOT NULL,
	"ttpt_userupdate" BIGINT NOT NULL,
	"ttpt_rhesus" CHAR(1) NULL DEFAULT NULL,
	PRIMARY KEY ("ttpt_id")
);
CREATE INDEX IF NOT EXISTS "TTPT_TRPK_ID" ON "trans_transfusi_pas_thalass" ("trans_reg_penya_khus_trpk_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_transfusi_uptd
CREATE TABLE IF NOT EXISTS "trans_transfusi_uptd" (
	"ttu_id" BIGINT NOT NULL,
	"trans_kunj_pasien_tkpas_id" BIGINT NOT NULL,
	"ttu_noreg" VARCHAR(21) NOT NULL,
	"ttu_nomr" VARCHAR(15) NOT NULL,
	"ttu_tgl_monitoring" TIMESTAMP NULL DEFAULT NULL,
	"ttu_jam_mulai_transfusi" TIMESTAMP NULL DEFAULT NULL,
	"ttu_tahapan_transfusi_1" CHAR(1) NULL DEFAULT NULL,
	"ttu_tahapan_transfusi_2" CHAR(1) NULL DEFAULT NULL,
	"ttu_tahapan_transfusi_3" CHAR(1) NULL DEFAULT NULL,
	"ttu_tahapan_transfusi_4" CHAR(1) NULL DEFAULT NULL,
	"ttu_reaksi_transfusi_2" VARCHAR(1000) NULL DEFAULT NULL,
	"ttu_reaksi_transfusi_3" VARCHAR(1000) NULL DEFAULT NULL,
	"ttu_reaksi_transfusi_4" VARCHAR(1000) NULL DEFAULT NULL,
	"ttu_jam_selesai_transfusi" TIMESTAMP NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_input" VARCHAR(5) NULL DEFAULT NULL,
	"ttu_is_verif" CHAR(1) NOT NULL,
	"ttu_status_verif" CHAR(1) NULL DEFAULT NULL,
	"mst_pegawai_mpg_kode_verif" VARCHAR(5) NULL DEFAULT NULL,
	"ttu_alasan_verif" VARCHAR(1000) NULL DEFAULT NULL,
	"ttu_insertdate" TIMESTAMP NOT NULL,
	"ttu_userinsert" BIGINT NOT NULL,
	"ttu_lastupdate" TIMESTAMP NOT NULL,
	"ttu_userupdate" BIGINT NOT NULL,
	"ref_reak_transf_drh_rrtd_kode2" VARCHAR(3) NULL DEFAULT NULL,
	"ref_reak_transf_drh_rrtd_kode3" VARCHAR(3) NULL DEFAULT NULL,
	"ref_reak_transf_drh_rrtd_kode4" VARCHAR(3) NULL DEFAULT NULL,
	PRIMARY KEY ("ttu_id")
);
CREATE INDEX IF NOT EXISTS "TTU_TKPAS_ID" ON "trans_transfusi_uptd" ("trans_kunj_pasien_tkpas_id");
CREATE INDEX IF NOT EXISTS "TTU_MPG_KODE_INPUT" ON "trans_transfusi_uptd" ("mst_pegawai_mpg_kode_input");
CREATE INDEX IF NOT EXISTS "TTU_MPG_KODE_VERIF" ON "trans_transfusi_uptd" ("mst_pegawai_mpg_kode_verif");
CREATE INDEX IF NOT EXISTS "TTU_NOMR" ON "trans_transfusi_uptd" ("ttu_nomr");
CREATE INDEX IF NOT EXISTS "TTU_NOREG" ON "trans_transfusi_uptd" ("ttu_noreg");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_ubah_labu_darah
CREATE TABLE IF NOT EXISTS "trans_ubah_labu_darah" (
	"tuld_id" BIGINT NOT NULL,
	"tuld_tpld_id" BIGINT NOT NULL,
	"tuld_kode_fisik_lama" VARCHAR(30) NOT NULL,
	"tuld_kode_fisik_baru" VARCHAR(30) NOT NULL,
	"tuld_ket_ubah" VARCHAR(1000) NULL DEFAULT NULL,
	"tuld_updatedate" TIMESTAMP NOT NULL,
	"tuld_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("tuld_id")
);
CREATE INDEX IF NOT EXISTS "TULD_TPLD_ID" ON "trans_ubah_labu_darah" ("tuld_tpld_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_uji_cocok_serasi_uptd
CREATE TABLE IF NOT EXISTS "trans_uji_cocok_serasi_uptd" (
	"tucru_id" BIGINT NOT NULL,
	"tucru_status_inkubasi" CHAR(1) NOT NULL,
	"tucru_status_centrifuge" CHAR(1) NOT NULL,
	"tucru_status_baca_reaksi" CHAR(1) NOT NULL,
	"tucru_hasil" CHAR(1) NOT NULL,
	"tucru_keterangan_hasil" VARCHAR(1000) NULL DEFAULT NULL,
	"tucru_isbatal" CHAR(1) NOT NULL,
	"tucru_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tucru_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tucru_userbatal" BIGINT NULL DEFAULT NULL,
	"tucru_insertdate" TIMESTAMP NOT NULL,
	"tucru_userinsert" BIGINT NOT NULL,
	"tucru_lastupdate" TIMESTAMP NOT NULL,
	"tucru_userupdate" BIGINT NOT NULL,
	"trans_crossmatch_uptd_tcu_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tucru_id")
);
CREATE INDEX IF NOT EXISTS "TUCRU_TCU_ID" ON "trans_uji_cocok_serasi_uptd" ("trans_crossmatch_uptd_tcu_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_uji_golongan_darah_uptd
CREATE TABLE IF NOT EXISTS "trans_uji_golongan_darah_uptd" (
	"tugdu_id" BIGINT NOT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL,
	"tugdu_rhesus" CHAR(1) NULL DEFAULT NULL,
	"tugdu_hasil" VARCHAR(1) NULL DEFAULT NULL,
	"tugdu_keterangan_hasil" VARCHAR(1000) NULL DEFAULT NULL,
	"tugdu_isbatal" CHAR(1) NOT NULL,
	"tugdu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL,
	"tugdu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tugdu_userbatal" BIGINT NULL DEFAULT NULL,
	"tugdu_insertdate" TIMESTAMP NOT NULL,
	"tugdu_userinsert" BIGINT NOT NULL,
	"tugdu_lastupdate" TIMESTAMP NOT NULL,
	"tugdu_userupdate" BIGINT NOT NULL,
	"trans_crossmatch_uptd_tcu_id" BIGINT NOT NULL,
	PRIMARY KEY ("tugdu_id")
);
CREATE INDEX IF NOT EXISTS "TUGDU_TCU_ID" ON "trans_uji_golongan_darah_uptd" ("trans_crossmatch_uptd_tcu_id");

-- Data exporting was unselected.

-- Dumping structure for table public.trans_unit_pegawai
CREATE TABLE IF NOT EXISTS "trans_unit_pegawai" (
	"tup_id" BIGINT NOT NULL,
	"mst_pegawai_mpg_kode" VARCHAR(5) NULL DEFAULT NULL,
	"mst_unit_msu_kode" VARCHAR(10) NOT NULL,
	"tup_no_sk" VARCHAR(50) NULL DEFAULT NULL,
	"tup_tgl_skmulai" TIMESTAMP NULL DEFAULT NULL,
	"tup_tgl_skakhir" TIMESTAMP NULL DEFAULT NULL,
	"tup_isaktif" CHAR(1) NULL DEFAULT NULL,
	"tup_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tup_userupdate" BIGINT NULL DEFAULT NULL,
	"tup_tgl_sk_ditetapkan" TIMESTAMP NULL DEFAULT NULL,
	"mst_peg_mpg_kode_pengesah" VARCHAR(5) NULL DEFAULT NULL,
	"ref_jns_jabstruk_rjjabs_kode" VARCHAR(5) NULL DEFAULT NULL,
	"tup_file" VARCHAR(1000) NULL DEFAULT NULL,
	"tup_jenis_penugasan" CHAR(1) NOT NULL,
	"tup_file_double_penempatan" VARCHAR(100) NULL DEFAULT NULL,
	"tup_keterangan" VARCHAR(1000) NULL DEFAULT NULL,
	"set_file_shar_serv_sfsserv_kod" VARCHAR(5) NULL DEFAULT NULL,
	PRIMARY KEY ("tup_id")
);
CREATE INDEX IF NOT EXISTS "MST_UNIT_MSU_KODE_IDX_TUP" ON "trans_unit_pegawai" ("mst_unit_msu_kode");
CREATE INDEX IF NOT EXISTS "TUP_ISAKTIF" ON "trans_unit_pegawai" ("tup_isaktif");
CREATE INDEX IF NOT EXISTS "TUP_MPG_KODE" ON "trans_unit_pegawai" ("mst_pegawai_mpg_kode");
CREATE INDEX IF NOT EXISTS "TUP_MPG_KODE2" ON "trans_unit_pegawai" ("mst_peg_mpg_kode_pengesah");
CREATE INDEX IF NOT EXISTS "TUP_NO_SK" ON "trans_unit_pegawai" ("tup_no_sk");
CREATE INDEX IF NOT EXISTS "TUP_RJJABS_KODE" ON "trans_unit_pegawai" ("ref_jns_jabstruk_rjjabs_kode");

-- Data exporting was unselected.
;
;
;
;
;

ALTER TABLE "det_mst_kantong_labu_darah" ADD CONSTRAINT "DET_MST_KANTONG_LABU_DARAH_R01" FOREIGN KEY ("mst_kant_labu_darah_mkld_kd") REFERENCES "mst_kantong_labu_darah" ("mkld_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_dist_labu_darah_ekst" ADD CONSTRAINT "DET_TRANS_DIST_LABU_DARAH__R01" FOREIGN KEY ("tr_dist_labu_drh_ekst_tdlde_id") REFERENCES "trans_dist_labu_darah_ekst" ("tdlde_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_dist_labu_darah_ekst" ADD CONSTRAINT "DET_TRANS_DIST_LABU_DARAH__R03" FOREIGN KEY ("tr_krm_labu_drh_ekst_tklde_id") REFERENCES "trans_kirim_labu_darah_ekst" ("tklde_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_labu_darah" ADD CONSTRAINT "DET_TRANS_LABU_DARAH_R01" FOREIGN KEY ("trans_labu_darah_tlabudrh_id") REFERENCES "trans_labu_darah" ("tlabudrh_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_labu_darah" ADD CONSTRAINT "DET_TRANS_LABU_DARAH_R02" FOREIGN KEY ("tr_dist_labu_drh_tdld_id") REFERENCES "trans_distribusi_labu_darah" ("tdld_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_labu_darah" ADD CONSTRAINT "DET_TRANS_LABU_DARAH_R03" FOREIGN KEY ("trans_ply_pasien_tppas_id") REFERENCES "trans_pelayanan_pasien" ("tppas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_transfusi_uptd" ADD CONSTRAINT "DET_TRANS_TRANSFUSI_UPTD_R01" FOREIGN KEY ("trans_transfusi_uptd_ttu_id") REFERENCES "trans_transfusi_uptd" ("ttu_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_uji_gol_darah_uptd" ADD CONSTRAINT "DET_TRANS_UJI_GOL_DARAH_UP_R01" FOREIGN KEY ("tr_uji_gol_darah_uptd_tugdu_id") REFERENCES "trans_uji_golongan_darah_uptd" ("tugdu_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_uji_gol_darah_uptd" ADD CONSTRAINT "DET_TRANS_UJI_GOL_DARAH_UP_R02" FOREIGN KEY ("ref_grade_uji_goldar_rgugd_kd") REFERENCES "ref_grade_uji_golongan_darah" ("rgugd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_trans_uji_gol_darah_uptd" ADD CONSTRAINT "DET_TRANS_UJI_GOL_DARAH_UP_R03" FOREIGN KEY ("ref_uji_gol_dar_rugdu_kode") REFERENCES "ref_uji_golongan_darah_uptd" ("rugdu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_labu_darah_uptd" ADD CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R01" FOREIGN KEY ("tr_krm_labu_drh_uptd_tkldu_id") REFERENCES "trans_kirim_labu_darah_uptd" ("tkldu_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_labu_darah_uptd" ADD CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R02" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_labu_darah_uptd" ADD CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R04" FOREIGN KEY ("ref_volume_labu_drh_rvlb_kd") REFERENCES "ref_volume_labu_darah" ("rvlb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_labu_darah_uptd" ADD CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R05" FOREIGN KEY ("ref_jns_kant_uptd_rjku_kode") REFERENCES "ref_jenis_kantong_uptd" ("rjku_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_labu_darah_uptd" ADD CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R07" FOREIGN KEY ("tr_trm_labu_drh_uptd_ttldu_id") REFERENCES "trans_terima_labu_darah_uptd" ("ttldu_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_labu_darah_uptd" ADD CONSTRAINT "DET_TR_KIRIM_LABU_DARAH_UP_R08" FOREIGN KEY ("ref_lok_proses_uptd_rlpu_kode") REFERENCES "ref_lokasi_proses_uptd" ("rlpu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_sample_uptd" ADD CONSTRAINT "DET_TR_KIRIM_SAMPLE_UPTD_R01" FOREIGN KEY ("tr_krm_labu_drh_uptd_tkldu_id") REFERENCES "trans_kirim_labu_darah_uptd" ("tkldu_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_sample_uptd" ADD CONSTRAINT "DET_TR_KIRIM_SAMPLE_UPTD_R03" FOREIGN KEY ("tr_trm_labu_drh_uptd_ttldu_id") REFERENCES "trans_terima_labu_darah_uptd" ("ttldu_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_kirim_sample_uptd" ADD CONSTRAINT "DET_TR_KIRIM_SAMPLE_UPTD_R04" FOREIGN KEY ("ref_lok_proses_uptd_rlpu_kode") REFERENCES "ref_lokasi_proses_uptd" ("rlpu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_uji_cocok_serasi_uptd" ADD CONSTRAINT "DET_TR_UJI_COCOK_SERASI_UP_R01" FOREIGN KEY ("tr_uji_cocok_serasi_tucru_id") REFERENCES "trans_uji_cocok_serasi_uptd" ("tucru_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_uji_cocok_serasi_uptd" ADD CONSTRAINT "DET_TR_UJI_COCOK_SERASI_UP_R02" FOREIGN KEY ("ref_uji_gol_dar_rugdu_kode") REFERENCES "ref_uji_golongan_darah_uptd" ("rugdu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "det_tr_uji_cocok_serasi_uptd" ADD CONSTRAINT "DET_TR_UJI_COCOK_SERASI_UP_R03" FOREIGN KEY ("ref_grade_uji_serasi_rgus_kd") REFERENCES "ref_grade_uji_serasi" ("rgus_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "hist_trans_mutasi_labu_darah" ADD CONSTRAINT "HIST_TRANS_MUTASI_LABU_DAR_R02" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "hist_trans_mutasi_labu_darah" ADD CONSTRAINT "HIST_TRANS_MUTASI_LABU_DAR_R03" FOREIGN KEY ("mst_ruang_rs_msrrs_kode") REFERENCES "mst_ruang_rs" ("msrrs_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "hist_trans_mutasi_labu_darah" ADD CONSTRAINT "HIST_TRANS_MUTASI_LABU_DAR_R04" FOREIGN KEY ("ref_volume_labu_drh_rvlb_kd") REFERENCES "ref_volume_labu_darah" ("rvlb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "hist_ubah_mst_unit" ADD CONSTRAINT "HIST_UBAH_MST_UNIT_R01" FOREIGN KEY ("mst_unit_msu_kode_lama") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "hist_ubah_mst_unit" ADD CONSTRAINT "HIST_UBAH_MST_UNIT_R02" FOREIGN KEY ("mst_unit_msu_kode_baru") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "map_dokter_unit_instalasi" ADD CONSTRAINT "MAP_DOKTER_UNIT_INSTALASI_FK1" FOREIGN KEY ("mst_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_instansi_luar" ADD CONSTRAINT "MST_INSTANSI_LUAR_R01" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_instansi_luar" ADD CONSTRAINT "MST_INSTANSI_LUAR_R02" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_instansi_luar" ADD CONSTRAINT "MST_INSTANSI_LUAR_R03" FOREIGN KEY ("ref_negara_rne_kode") REFERENCES "ref_negara" ("rne_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_kamar_rawat" ADD CONSTRAINT "MST_KAMAR_RAWAT_REF_KELAS_FK" FOREIGN KEY ("ref_kelas_rlks_kode") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_kamar_rawat" ADD CONSTRAINT "MST_RUANG_MRS_KODE_FK" FOREIGN KEY ("mst_ruang_msr_kode") REFERENCES "mst_ruang" ("msr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_kantong_labu_darah" ADD CONSTRAINT "MST_KANTONG_LABU_DARAH_R01" FOREIGN KEY ("mst_barang_mb_kode") REFERENCES "mst_barang" ("mb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_kantong_labu_darah" ADD CONSTRAINT "MST_KANTONG_LABU_DARAH_R03" FOREIGN KEY ("ref_antikog_labu_darah_rald_kd") REFERENCES "ref_antikogulan_labu_darah" ("rald_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_kantong_labu_darah" ADD CONSTRAINT "MST_KANTONG_LABU_DARAH_R04" FOREIGN KEY ("ref_jns_kant_uptd_rjku_kode") REFERENCES "ref_jenis_kantong_uptd" ("rjku_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_kelompok_donor_darah" ADD CONSTRAINT "MST_KELOMPOK_DONOR_DARAH_R01" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_kelompok_donor_darah" ADD CONSTRAINT "MST_KELOMPOK_DONOR_DARAH_R02" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_R01" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_R02" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_R04" FOREIGN KEY ("ref_kelurahan_rkl_kode") REFERENCES "ref_kelurahan" ("rkl_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_R05" FOREIGN KEY ("ref_propinsi_rpr_kode_ktp") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_R06" FOREIGN KEY ("ref_kotakab_rko_kode_ktp") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_R08" FOREIGN KEY ("ref_kelurahan_rkl_kode_ktp") REFERENCES "ref_kelurahan" ("rkl_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_REF_AGAMA_FK" FOREIGN KEY ("ref_agama_rag_kode") REFERENCES "ref_agama" ("rag_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_REF_GOLDAR_FK" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_REF_NEGARA_FK" FOREIGN KEY ("ref_negara_rne_kode") REFERENCES "ref_negara" ("rne_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_REF_PEKERJAAN_FK" FOREIGN KEY ("ref_pekerjaan_rpk_kode") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_REF_PEKERJAAN_FKV1" FOREIGN KEY ("ref_pekerjaan_rpk_kode_sutri") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_REF_PEKERJAAN_FKV2" FOREIGN KEY ("ref_pekerjaan_rpk_kode_ayah") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pasien" ADD CONSTRAINT "MST_PASIEN_REF_PEKERJAAN_FKV3" FOREIGN KEY ("ref_pekerjaan_rpk_kode_ibu") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pendonor_darah" ADD CONSTRAINT "MST_PENDONOR_DARAH_R01" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pendonor_darah" ADD CONSTRAINT "MST_PENDONOR_DARAH_R02" FOREIGN KEY ("ref_negara_rne_kode") REFERENCES "ref_negara" ("rne_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pendonor_darah" ADD CONSTRAINT "MST_PENDONOR_DARAH_R03" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pendonor_darah" ADD CONSTRAINT "MST_PENDONOR_DARAH_R04" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pendonor_darah" ADD CONSTRAINT "MST_PENDONOR_DARAH_R06" FOREIGN KEY ("ref_kelurahan_rkl_kode") REFERENCES "ref_kelurahan" ("rkl_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pendonor_darah" ADD CONSTRAINT "MST_PENDONOR_DARAH_R07" FOREIGN KEY ("ref_pekerjaan_rpk_kode") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pendonor_darah" ADD CONSTRAINT "MST_PENDONOR_DARAH_R08" FOREIGN KEY ("ref_agama_rag_kode") REFERENCES "ref_agama" ("rag_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_pendonor_darah" ADD CONSTRAINT "MST_PENDONOR_DARAH_R10" FOREIGN KEY ("ref_als_cekal_dnr_drh_racdd_kd") REFERENCES "ref_alasan_cekal_donor_darah" ("racdd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_produk_labu_darah" ADD CONSTRAINT "MST_PRODUK_LABU_DARAH_FK2" FOREIGN KEY ("mplabu_mpro_kode") REFERENCES "mst_produk" ("mpro_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_ruang" ADD CONSTRAINT "MST_RUANG_MST_SMF_FK" FOREIGN KEY ("mst_smf_msmf_kode") REFERENCES "mst_smf" ("msmf_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_ruang" ADD CONSTRAINT "MST_RUANG_R01" FOREIGN KEY ("mst_unit_msu_kode") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_ruang" ADD CONSTRAINT "MST_RUANG_R02" FOREIGN KEY ("mst_unit_inst_mins_kd_ref") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_ruang_rs" ADD CONSTRAINT "MST_RUANG_RS_R03" FOREIGN KEY ("mst_unit_msu_kode") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_smf" ADD CONSTRAINT "MST_SMF_R01" FOREIGN KEY ("mst_unit_msu_kode") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_tempat_cooler_barang_rs" ADD CONSTRAINT "MST_TEMPAT_COOLER_BARANG_RSR01" FOREIGN KEY ("mst_barang_mb_kode") REFERENCES "mst_barang" ("mb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_unit_instalasi" ADD CONSTRAINT "MINS_MSU_KODE_FK" FOREIGN KEY ("mins_msu_kode") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_uptd" ADD CONSTRAINT "MST_UPTD_R01" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "mst_uptd" ADD CONSTRAINT "MST_UPTD_R02" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "ref_kecamatan" ADD CONSTRAINT "REF_KECAMATAN_REF_KOTAKAB_FK" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "ref_kode_kunj_berulang" ADD CONSTRAINT "REF_KODE_KUNJ_BERULANG_R01" FOREIGN KEY ("mst_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "ref_status_labu_uptd" ADD CONSTRAINT "REF_STATUS_LABU_UPTD_R01" FOREIGN KEY ("rslu_userupdate") REFERENCES "mst_user" ("mu_userid") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "ref_uji_golongan_darah_uptd" ADD CONSTRAINT "REF_UJI_GOLONGAN_DARAH_UPTDR01" FOREIGN KEY ("ref_kat_uji_sampl_rkusu_kode") REFERENCES "ref_kategori_uji_sample_uptd" ("rkusu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "set_default_ruang_karantina" ADD CONSTRAINT "SET_DEFAULT_RUANG_KARANTINAR01" FOREIGN KEY ("mst_ruang_rs_msrrs_kode") REFERENCES "mst_ruang_rs" ("msrrs_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "set_printer_komp" ADD CONSTRAINT "SET_PRTR_ATO_RF_PRTR_FK" FOREIGN KEY ("ref_printer_rprint_kode") REFERENCES "ref_printer" ("rprint_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "set_printer_unit" ADD CONSTRAINT "SET_PRINTER_UNIT_R03" FOREIGN KEY ("ref_printer_rprint_kode") REFERENCES "ref_printer" ("rprint_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_agenda_uptd_mobile" ADD CONSTRAINT "TRANS_AGENDA_UPTD_MOBILE_R01" FOREIGN KEY ("mst_kel_donor_drh_mkdd_kd") REFERENCES "mst_kelompok_donor_darah" ("mkdd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_ambil_wo_labu_darah" ADD CONSTRAINT "TRANS_AMBIL_WO_LABU_DARAH_R01" FOREIGN KEY ("trans_labu_darah_tlabudrh_id") REFERENCES "trans_labu_darah" ("tlabudrh_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_cara_bayar" ADD CONSTRAINT "TRANS_CARA_BAYAR_R01" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_cara_bayar" ADD CONSTRAINT "TRANS_CARA_BAYAR_R02" FOREIGN KEY ("ref_kelas_rkls_kode_hak") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_cara_bayar" ADD CONSTRAINT "TRANS_CR_BYR_REF_CR_BYR_FK" FOREIGN KEY ("ref_cr_byr_rcb_kode") REFERENCES "ref_cara_bayar" ("rcb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_cara_bayar" ADD CONSTRAINT "TRANS_CR_BYR_REF_KLS_FK" FOREIGN KEY ("ref_kelas_rkls_kode") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_crossmatch_uptd" ADD CONSTRAINT "TRANS_CROSSMATCH_UPTD_R01" FOREIGN KEY ("mst_penrm_donor_mpdu_kode") REFERENCES "mst_penerima_donor_uptd" ("mpdu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_crossmatch_uptd" ADD CONSTRAINT "TRANS_CROSSMATCH_UPTD_R02" FOREIGN KEY ("trans_labu_drh_tlabudrh_id") REFERENCES "trans_labu_darah" ("tlabudrh_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_crossmatch_uptd" ADD CONSTRAINT "TRANS_CROSSMATCH_UPTD_R03" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_crossmatch_uptd" ADD CONSTRAINT "TRANS_CROSSMATCH_UPTD_R04" FOREIGN KEY ("tr_smpl_pas_labu_drh_tspld_id") REFERENCES "trans_sample_pasien_labu_darah" ("tspld_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_det_notifikasi_sistem" ADD CONSTRAINT "TRANS_DET_NOTIFIKASI_SISTEMR01" FOREIGN KEY ("tr_notif_sys_tns_id") REFERENCES "trans_notifikasi_sistem" ("tns_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_distribusi_labu_darah" ADD CONSTRAINT "TRANS_DISTRIBUSI_LABU_DARAHR01" FOREIGN KEY ("ref_alasan_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_distribusi_labu_darah" ADD CONSTRAINT "TRANS_DISTRIBUSI_LABU_DARAHR02" FOREIGN KEY ("trans_ruang_rawat_trrwt_id") REFERENCES "trans_ruang_rawat" ("trrwt_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_distribusi_labu_darah" ADD CONSTRAINT "TRANS_DISTRIBUSI_LABU_DARAHR03" FOREIGN KEY ("ref_reak_transf_drh_rrtd_kode") REFERENCES "ref_reaksi_transfusi_darah" ("rrtd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_distribusi_labu_darah" ADD CONSTRAINT "TRANS_DISTRIBUSI_LABU_DARAHR04" FOREIGN KEY ("mst_unit_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_dist_labu_darah_ekst" ADD CONSTRAINT "TRANS_DIST_LABU_DARAH_EKST_R02" FOREIGN KEY ("mst_tmp_cool_brg_rs_mtcbrs_kd") REFERENCES "mst_tempat_cooler_barang_rs" ("mtcbrs_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_isian_uptd" ADD CONSTRAINT "TRANS_ISIAN_UPTD_R02" FOREIGN KEY ("mst_kuis_uptd_mku_kode") REFERENCES "mst_kuisioner_uptd" ("mku_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kirim_labu_darah_ekst" ADD CONSTRAINT "TRANS_KIRIM_LABU_DARAH_EKSTR02" FOREIGN KEY ("mst_inst_luar_mil_kode") REFERENCES "mst_instansi_luar" ("mil_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kirim_labu_darah_ekst" ADD CONSTRAINT "TRANS_KIRIM_LABU_DARAH_EKSTR03" FOREIGN KEY ("ref_cara_bayar_rcb_kode") REFERENCES "ref_cara_bayar" ("rcb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kunj_pasien" ADD CONSTRAINT "REF_ALASAN_FK" FOREIGN KEY ("ref_alsn_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kunj_pasien" ADD CONSTRAINT "TRANS_KUNJ_PASIEN_MST_SMF_FK" FOREIGN KEY ("mst_smf_msmf_kode") REFERENCES "mst_smf" ("msmf_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kunj_pasien" ADD CONSTRAINT "TRANS_KUNJ_PASIEN_R02" FOREIGN KEY ("tkpas_id_utama") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kunj_pasien" ADD CONSTRAINT "TRANS_KUNJ_PASIEN_R04" FOREIGN KEY ("tkpas_smf_perujuk") REFERENCES "mst_smf" ("msmf_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kunj_pasien" ADD CONSTRAINT "TRANS_KUNJ_PS_MST_UN_INS_FK" FOREIGN KEY ("mst_unit_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kunj_pasien" ADD CONSTRAINT "TRANS_KUNJ_PS_MST_UN_INS_FKV2" FOREIGN KEY ("mst_unit_ins_mins_kode_perujuk") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_kunj_pasien" ADD CONSTRAINT "TRANS_KUNJ_PS_REF_KELAS_FK" FOREIGN KEY ("ref_kelas_rkls_kode") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TLABUDRH_MST_PRODUK_FK" FOREIGN KEY ("mst_produk_mpro_kode") REFERENCES "mst_produk" ("mpro_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRANS_LABU_DARAH_R01" FOREIGN KEY ("mst_penrm_donor_mpdu_kode") REFERENCES "mst_penerima_donor_uptd" ("mpdu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRANS_LABU_DARAH_R13" FOREIGN KEY ("trans_kunj_pas_tkpas_id_pakai") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRANS_LABU_DARAH_R14" FOREIGN KEY ("tlabudrh_tppas_id_pakai") REFERENCES "trans_pelayanan_pasien" ("tppas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRANS_LABU_DARAH_R15" FOREIGN KEY ("ref_jns_indik_transf_rjit_kode") REFERENCES "ref_jenis_indikasi_transfusi" ("rjit_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRANS_LABU_DARAH_R16" FOREIGN KEY ("ref_goldar_rgd_kode_konf") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRN_LB_DRH_MST_UNT_INST_FK" FOREIGN KEY ("mst_unit_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRN_LB_DRH_RF_ALSN_FK" FOREIGN KEY ("ref_alasan_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRN_LB_DRH_RF_GLDR_FK" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TRN_LB_DRH_TRN_RNG_RWT_FK" FOREIGN KEY ("trans_ruang_rawat_trrwt_id") REFERENCES "trans_ruang_rawat" ("trrwt_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_labu_darah" ADD CONSTRAINT "TR_LB_DR_TPPAS_ID_FK" FOREIGN KEY ("tlabudrh_tppas_id") REFERENCES "trans_pelayanan_pasien" ("tppas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_mr_vital_sign" ADD CONSTRAINT "TRANS_MR_VITAL_SIGN_R07" FOREIGN KEY ("trans_transfusi_uptd_ttu_id") REFERENCES "trans_transfusi_uptd" ("ttu_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_pelayanan_pasien" ADD CONSTRAINT "TRANS_PELAYANAN_PASIEN_R02" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_pelayanan_pasien" ADD CONSTRAINT "TRNS_PLYN_PSIEN_MST_PROD_FK" FOREIGN KEY ("mst_produk_mpro_kode") REFERENCES "mst_produk" ("mpro_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_pelayanan_pasien" ADD CONSTRAINT "TRNS_PLYN_PSIEN_REF_ALSN_FK" FOREIGN KEY ("ref_alasan_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_pelayanan_pasien" ADD CONSTRAINT "TRNS_PLYN_PSIN_MST_UNT_INST_FK" FOREIGN KEY ("mst_unit_instalasi_mins_kode") REFERENCES "mst_unit_instalasi" ("mins_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_penerimaan_darah_luar_rs" ADD CONSTRAINT "TRANS_PENERIMAAN_DARAH_LUA_R02" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_penerimaan_darah_luar_rs" ADD CONSTRAINT "TRANS_PENERIMAAN_DARAH_LUA_R04" FOREIGN KEY ("tpdlrs_rals_kode") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_registrasi_keluar" ADD CONSTRAINT "TRANS_REGISTRASI_KELUAR_R10" FOREIGN KEY ("ref_alasan_rals_kode_pulang") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "SYS_C0033534" FOREIGN KEY ("trans_kegiatan_uptd_tku_id") REFERENCES "trans_kegiatan_uptd" ("tku_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R01" FOREIGN KEY ("ref_agama_rag_kode") REFERENCES "ref_agama" ("rag_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R02" FOREIGN KEY ("ref_propinsi_rpr_kode") REFERENCES "ref_propinsi" ("rpr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R03" FOREIGN KEY ("ref_kotakab_rko_kode") REFERENCES "ref_kotakab" ("rko_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R04" FOREIGN KEY ("ref_kecamatan_rkc_kode") REFERENCES "ref_kecamatan" ("rkc_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R05" FOREIGN KEY ("ref_kelurahan_rkl_kode") REFERENCES "ref_kelurahan" ("rkl_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R06" FOREIGN KEY ("ref_pekerjaan_rpk_kode") REFERENCES "ref_pekerjaan" ("rpk_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R07" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_request_donor_darah" ADD CONSTRAINT "TRANS_REQUEST_DONOR_DARAH_R08" FOREIGN KEY ("trans_agenda_uptd_taum_id") REFERENCES "trans_agenda_uptd_mobile" ("taum_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_ruang_rawat" ADD CONSTRAINT "TRANS_RUANG_RAWAT_R01" FOREIGN KEY ("trans_rrwt_asal") REFERENCES "trans_ruang_rawat" ("trrwt_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_ruang_rawat" ADD CONSTRAINT "TRANS_RUANG_RAWAT_REF_KELAS_FK" FOREIGN KEY ("ref_kelas_rkls_kode") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_ruang_rawat" ADD CONSTRAINT "TRANS_RUANG_RWT_MST_KMR_RWT_FK" FOREIGN KEY ("mst_kmr_rwt_mkrwt_kode") REFERENCES "mst_kamar_rawat" ("mkrwt_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_ruang_rawat" ADD CONSTRAINT "TRANS_RUANG_RWT_MST_RUANG_FK" FOREIGN KEY ("mst_ruang_msr_kode") REFERENCES "mst_ruang" ("msr_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_ruang_rawat" ADD CONSTRAINT "TRANS_RUANG_RWT_MST_SMF_FK" FOREIGN KEY ("mst_smf_msmf_kode") REFERENCES "mst_smf" ("msmf_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_ruang_rawat" ADD CONSTRAINT "TRANS_RUANG_RWT_REF_ALASAN_FK" FOREIGN KEY ("ref_alasan_rals_kode_mut") REFERENCES "ref_alasan" ("rals_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_ruang_rawat" ADD CONSTRAINT "TRANS_RUANG_RWT_REF_KELAS_FK" FOREIGN KEY ("ref_kls_rlks_kode_titip") REFERENCES "ref_kelas" ("rkls_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_sample_pasien_labu_darah" ADD CONSTRAINT "TRANS_SAMPLE_PASIEN_LABU_D_R01" FOREIGN KEY ("trans_labu_drh_tlabudrh_id") REFERENCES "trans_labu_darah" ("tlabudrh_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_skrining_labu_darah" ADD CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R01" FOREIGN KEY ("ref_skrin_tes_drh_rstd_kode") REFERENCES "ref_skrining_tes_darah" ("rstd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_skrining_labu_darah" ADD CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R02" FOREIGN KEY ("ref_reag_skrin_drh_rrsd_kode") REFERENCES "ref_reagan_skrining_darah" ("rrsd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_skrining_labu_darah" ADD CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R03" FOREIGN KEY ("ref_alat_uptd_rau_kode") REFERENCES "ref_alat_uptd" ("rau_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_skrining_labu_darah" ADD CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R04" FOREIGN KEY ("ref_penangguhan_donor_rpd_kd") REFERENCES "ref_penangguhan_donor" ("rpd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_skrining_labu_darah" ADD CONSTRAINT "TRANS_SKRINING_LABU_DARAH_R05" FOREIGN KEY ("ref_als_cekal_dnr_drh_racdd_kd") REFERENCES "ref_alasan_cekal_donor_darah" ("racdd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_stop_hari_rawat" ADD CONSTRAINT "TRANS_STPHRRWT_TKPAS_ID_FK" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_transfusi_uptd" ADD CONSTRAINT "TRANS_TRANSFUSI_UPTD_R01" FOREIGN KEY ("trans_kunj_pasien_tkpas_id") REFERENCES "trans_kunj_pasien" ("tkpas_id") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_transfusi_uptd" ADD CONSTRAINT "TRANS_TRANSFUSI_UPTD_R02" FOREIGN KEY ("ttu_nomr") REFERENCES "mst_pasien" ("mpas_norm") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_transfusi_uptd" ADD CONSTRAINT "TRANS_TRANSFUSI_UPTD_R05" FOREIGN KEY ("ref_reak_transf_drh_rrtd_kode2") REFERENCES "ref_reaksi_transfusi_darah" ("rrtd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_transfusi_uptd" ADD CONSTRAINT "TRANS_TRANSFUSI_UPTD_R06" FOREIGN KEY ("ref_reak_transf_drh_rrtd_kode3") REFERENCES "ref_reaksi_transfusi_darah" ("rrtd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_transfusi_uptd" ADD CONSTRAINT "TRANS_TRANSFUSI_UPTD_R07" FOREIGN KEY ("ref_reak_transf_drh_rrtd_kode4") REFERENCES "ref_reaksi_transfusi_darah" ("rrtd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_uji_golongan_darah_uptd" ADD CONSTRAINT "TRANS_UJI_GOLONGAN_DARAH_U_R05" FOREIGN KEY ("ref_goldar_rgd_kode") REFERENCES "ref_goldar" ("rgd_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE "trans_unit_pegawai" ADD CONSTRAINT "TRANS_UNIT_PEGAWAI_FK2" FOREIGN KEY ("mst_unit_msu_kode") REFERENCES "mst_unit" ("msu_kode") ON UPDATE NO ACTION ON DELETE NO ACTION;


-- Dumping structure for function public.add_months
CREATE OR REPLACE FUNCTION "add_months"(p_date TIMESTAMP, p_months INTEGER) RETURNS TIMESTAMP AS $$
    SELECT p_date + (p_months || ' months')::interval;
$$ LANGUAGE sql;

-- Dumping structure for function public.add_months
CREATE OR REPLACE FUNCTION "add_months"(p_date DATE, p_months INTEGER) RETURNS DATE AS $$
    SELECT (p_date + (p_months || ' months')::interval)::date;
$$ LANGUAGE sql;

-- Dumping structure for function public.f_cek_hak_akses_unit
CREATE OR REPLACE FUNCTION "f_cek_hak_akses_unit"(p_msu_kode VARCHAR, p_user_id INTEGER) RETURNS INTEGER AS $$
DECLARE
    v_cnt_msu INTEGER;
BEGIN
    SELECT COUNT(COALESCE(u.mst_unit_msu_kode, ''))
    INTO v_cnt_msu
    FROM mst_user u
    WHERE u.mu_userid = p_user_id
      AND ('#' || u.mst_unit_msu_kode || '#') LIKE ('%#' || p_msu_kode || '#%');

    IF v_cnt_msu > 0 THEN
        RETURN 1;
    END IF;

    RETURN 0;

EXCEPTION
    WHEN OTHERS THEN
        RAISE NOTICE '%', SQLERRM;
        RETURN 0;
END;
$$ LANGUAGE plpgsql;

-- Dumping structure for function public.f_get_noreg_dist_eks_uptd
CREATE OR REPLACE FUNCTION "f_get_noreg_dist_eks_uptd"() RETURNS TEXT AS $$
    SELECT
        to_char(CURRENT_TIMESTAMP, 'YYMMDD') ||
        lpad((
            SELECT COUNT(tklde.tklde_id) + 1
            FROM trans_kirim_labu_darah_ekst tklde
            WHERE tklde.tklde_tanggal >= date_trunc('day', CURRENT_TIMESTAMP)
                AND tklde.tklde_tanggal < date_trunc('day', CURRENT_TIMESTAMP) + INTERVAL '1 day'
        )::text, 4, '0');
$$ LANGUAGE sql;

-- Dumping structure for function public.f_get_noreg_pencatatan_uptd
CREATE OR REPLACE FUNCTION "f_get_noreg_pencatatan_uptd"() RETURNS TEXT AS $$
    SELECT
        to_char(CURRENT_TIMESTAMP, 'YYMMDD') ||
        lpad((
            SELECT COUNT(tdlde.tdlde_id) + 1
            FROM trans_dist_labu_darah_ekst tdlde
            WHERE tdlde.tdlde_tanggal >= date_trunc('day', CURRENT_TIMESTAMP)
                AND tdlde.tdlde_tanggal < date_trunc('day', CURRENT_TIMESTAMP) + INTERVAL '1 day'
        )::text, 4, '0');
$$ LANGUAGE sql;

-- Dumping structure for function public.f_get_no_box_barcode_uptd
CREATE OR REPLACE FUNCTION "f_get_no_box_barcode_uptd"() RETURNS TEXT AS $$
    SELECT
        'THJ' ||
        to_char(CURRENT_TIMESTAMP, 'YYMMDD') ||
        lpad((
            SELECT COUNT(tklde.tklde_id) + 1
            FROM trans_kirim_labu_darah_ekst tklde
            WHERE tklde.tklde_tanggal >= date_trunc('day', CURRENT_TIMESTAMP)
                AND tklde.tklde_tanggal < date_trunc('day', CURRENT_TIMESTAMP) + INTERVAL '1 day'
        )::text, 5, '0');
$$ LANGUAGE sql;

-- Dumping structure for function public.f_get_no_kartu_donor
CREATE OR REPLACE FUNCTION "f_get_no_kartu_donor"() RETURNS TEXT AS $$
DECLARE
    sec INTEGER;
    tahun TEXT;
BEGIN
    tahun := TO_CHAR(CURRENT_DATE, 'YYYY');

    SELECT
        COALESCE(
            SUBSTRING(MAX(mpd_no_kartu) FROM 5 FOR 5)::INTEGER,
            0
        ) + 1
    INTO sec
    FROM mst_pendonor_darah
    WHERE TO_CHAR(mpd_tgldaftar, 'YYYY') = tahun;

    RETURN tahun || LPAD(sec::TEXT, 5, '0');
END;
$$ LANGUAGE plpgsql;

-- Dumping structure for function public.f_get_no_labu_darah
CREATE OR REPLACE FUNCTION "f_get_no_labu_darah"(prefjenisdarahkode VARCHAR, pparentbarcode VARCHAR, pparentistambahkantong VARCHAR) RETURNS VARCHAR AS $$
DECLARE
    noKunj INTEGER;
    refJenisDarahKode VARCHAR(2);
    noBarcodeFinal VARCHAR(10);
BEGIN
    IF prefjenisdarahkode IS NOT NULL THEN
        refJenisDarahKode := RPAD(prefjenisdarahkode, 2, '0');
    ELSE
        refJenisDarahKode := '00';
    END IF;

    IF pparentbarcode IS NOT NULL THEN
        IF pparentistambahkantong = '1' THEN
            SELECT
                SUBSTR(barcodeHead, 1, 9) ||
                (CAST(SUBSTR(barcodeHead, 10, 1) AS INTEGER) + 1)::TEXT
            INTO noBarcodeFinal
            FROM (
                SELECT MAX(tpld.tpld_kode_labu) AS barcodeHead
                FROM trans_penerimaan_labu_darah tpld
                WHERE tpld.tpld_status_labu IN ('1', '7')
                  AND tpld.tpld_kode_labu LIKE '%' || SUBSTR(pparentbarcode, 1, 9) || '%'
            ) q;
        ELSE
            SELECT SUBSTR(pparentbarcode, 1, 8) || refJenisDarahKode
            INTO noBarcodeFinal;
        END IF;
    ELSE
        SELECT
            CAST(
                SUBSTR(
                    COALESCE(barcodeHead, TO_CHAR(CURRENT_DATE, 'YYMM') || '0000'),
                    1, 8
                ) AS INTEGER
            ) + 1
        INTO noKunj
        FROM (
            SELECT MAX(tpld.tpld_kode_labu) AS barcodeHead
            FROM trans_penerimaan_labu_darah tpld
            WHERE tpld.tpld_kode_labu LIKE TO_CHAR(CURRENT_DATE, 'YYMM') || '%'
        ) q;

        SELECT noKunj::TEXT || refJenisDarahKode
        INTO noBarcodeFinal;
    END IF;

    RETURN noBarcodeFinal;
END;
$$ LANGUAGE plpgsql;

-- Dumping structure for function public.f_get_no_wo_labu
CREATE OR REPLACE FUNCTION "f_get_no_wo_labu"() RETURNS VARCHAR AS $$
DECLARE
    max_wo VARCHAR(20);
BEGIN
    SELECT TO_CHAR(NOW(), 'YYYYMM') || LPAD(NEXTVAL('sc_no_wo_labu')::TEXT, 5, '0')
    INTO max_wo;

    RETURN max_wo;
END;
$$ LANGUAGE plpgsql;

-- Dumping structure for function public.lap_b1_donor
CREATE OR REPLACE FUNCTION "lap_b1_donor"(tglreg1 TEXT, tglreg2 TEXT)
RETURNS TABLE (
    "USIA" TEXT,
    "TOTALDONOR" BIGINT,
    "LAKI" BIGINT,
    "PEREMPUAN" BIGINT,
    "LAIN" BIGINT,
    "SUKARELA" BIGINT,
    "PENGGANTI" BIGINT,
    "SUKARELACEKALPERMANEN" BIGINT,
    "PENGGANTICEKALPERMANEN" BIGINT,
    "SUKARELACEKALSEMENTARA" BIGINT,
    "PENGGANTICEKALSEMENTARA" BIGINT
) AS $$
    SELECT
        xxx."USIA",
        COUNT(xxx.mpd_no_kartu) AS "TOTALDONOR",
        SUM(xxx."LAKI") AS "LAKI",
        SUM(xxx."PEREMPUAN") AS "PEREMPUAN",
        SUM(xxx."LAIN") AS "LAIN",
        SUM(xxx."SUKARELA") AS "SUKARELA",
        SUM(xxx."PENGGANTI") AS "PENGGANTI",
        SUM(xxx."SUKARELACEKALPERMANEN") AS "SUKARELACEKALPERMANEN",
        SUM(xxx."PENGGANTICEKALPERMANEN") AS "PENGGANTICEKALPERMANEN",
        SUM(xxx."SUKARELACEKALSEMENTARA") AS "SUKARELACEKALSEMENTARA",
        SUM(xxx."PENGGANTICEKALSEMENTARA") AS "PENGGANTICEKALSEMENTARA"
    FROM
    (
        SELECT
            mpd.mpd_no_kartu,
            CASE
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) < 18 THEN '18THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 18 AND 24 THEN '18_24THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 25 AND 44 THEN '25_44THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 45 AND 59 THEN '45_59THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) >= 60 THEN '60THN'
            END AS "USIA",
            CASE WHEN mpd.mpd_gender = 'L' THEN 1 ELSE 0 END AS "LAKI",
            CASE WHEN mpd.mpd_gender = 'P' THEN 1 ELSE 0 END AS "PEREMPUAN",
            CASE WHEN mpd.mpd_gender NOT IN ('L', 'P') THEN 1 ELSE 0 END AS "LAIN",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) LIKE '%1%' THEN 1
                ELSE 0
            END AS "SUKARELA",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) NOT LIKE '%1%' THEN 1
                ELSE 0
            END AS "PENGGANTI",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) LIKE '%1%'
                     AND SUM(COALESCE(tsld.tsld_hasil::integer, 0)) > 0 THEN 1
                ELSE 0
            END AS "SUKARELACEKALPERMANEN",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) NOT LIKE '%1%'
                     AND SUM(COALESCE(tsld.tsld_hasil::integer, 0)) > 0 THEN 1
                ELSE 0
            END AS "PENGGANTICEKALPERMANEN",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) LIKE '%1%'
                     AND tmcp.tmcp_status_diterima = '0' THEN 1
                ELSE 0
            END AS "SUKARELACEKALSEMENTARA",
            CASE
                WHEN ('-' || STRING_AGG(tmcp.tmcp_jenis_donor::text, '-' ORDER BY tmcp.tmcp_jenis_donor)) NOT LIKE '%1%'
                     AND tmcp.tmcp_status_diterima = '0' THEN 1
                ELSE 0
            END AS "PENGGANTICEKALSEMENTARA",
            ROW_NUMBER() OVER (
                PARTITION BY mpd.mpd_no_kartu
                ORDER BY tmcp.tmcp_tgl_registrasi DESC
            ) AS ordernumber
        FROM mst_pendonor_darah mpd
        JOIN trans_med_check_pendonor tmcp
          ON tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
         AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
        LEFT JOIN trans_penerimaan_labu_darah tpld
          ON tpld.trans_med_checkup_tmcp_id = tmcp.tmcp_id
         AND COALESCE(tpld.tpld_is_batal, '0') = '0'
        LEFT JOIN trans_skrining_labu_darah tsld
          ON tsld.tsld_kode_labu = tpld.tpld_kode_labu
        LEFT JOIN ref_jenis_darah rjd
          ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
        WHERE tmcp.tmcp_tgl_registrasi BETWEEN
              to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
          AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
        GROUP BY
            mpd.mpd_no_kartu,
            mpd.mpd_tgl_lhr,
            mpd.mpd_gender,
            tmcp.tmcp_jenis_donor,
            tmcp.tmcp_status_diterima,
            tmcp.tmcp_tgl_registrasi
    ) AS xxx
    WHERE xxx.ordernumber = 1
    GROUP BY xxx."USIA"
    ORDER BY xxx."USIA";
$$ LANGUAGE sql;

-- Dumping structure for function public.lap_b2_donor
CREATE OR REPLACE FUNCTION "lap_b2_donor"(tglreg1 TEXT, tglreg2 TEXT)
RETURNS TABLE (
    "USIA" TEXT,
    "TOTALDONOR" BIGINT,
    "OPOSBARU" BIGINT,
    "ONEGBARU" BIGINT,
    "APOSBARU" BIGINT,
    "ANEGBARU" BIGINT,
    "BPOSBARU" BIGINT,
    "BNEGBARU" BIGINT,
    "ABPOSBARU" BIGINT,
    "ABNEGBARU" BIGINT,
    "TDKTAHUPOSBARU" BIGINT,
    "TDKTAHUNEGBARU" BIGINT,
    "OPOS" BIGINT,
    "ONEG" BIGINT,
    "APOS" BIGINT,
    "ANEG" BIGINT,
    "BPOS" BIGINT,
    "BNEG" BIGINT,
    "ABPOS" BIGINT,
    "ABNEG" BIGINT,
    "TDKTAHUPOS" BIGINT,
    "TDKTAHUNEG" BIGINT
) AS $$
    SELECT
        xxx."USIA",
        COUNT(xxx.mpd_no_kartu) AS "TOTALDONOR",
        SUM(xxx."OPOSBARU") AS "OPOSBARU",
        SUM(xxx."ONEGBARU") AS "ONEGBARU",
        SUM(xxx."APOSBARU") AS "APOSBARU",
        SUM(xxx."ANEGBARU") AS "ANEGBARU",
        SUM(xxx."BPOSBARU") AS "BPOSBARU",
        SUM(xxx."BNEGBARU") AS "BNEGBARU",
        SUM(xxx."ABPOSBARU") AS "ABPOSBARU",
        SUM(xxx."ABNEGBARU") AS "ABNEGBARU",
        SUM(xxx."TDKTAHUPOSBARU") AS "TDKTAHUPOSBARU",
        SUM(xxx."TDKTAHUNEGBARU") AS "TDKTAHUNEGBARU",
        SUM(xxx."OPOS") AS "OPOS",
        SUM(xxx."ONEG") AS "ONEG",
        SUM(xxx."APOS") AS "APOS",
        SUM(xxx."ANEG") AS "ANEG",
        SUM(xxx."BPOS") AS "BPOS",
        SUM(xxx."BNEG") AS "BNEG",
        SUM(xxx."ABPOS") AS "ABPOS",
        SUM(xxx."ABNEG") AS "ABNEG",
        SUM(xxx."TDKTAHUPOS") AS "TDKTAHUPOS",
        SUM(xxx."TDKTAHUNEG") AS "TDKTAHUNEG"
    FROM
    (
        SELECT DISTINCT
            mpd.mpd_no_kartu,
            date_trunc('day', tmcp.tmcp_tgl_registrasi) AS tgl_reg,
            CASE
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) < 18 THEN '18THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 18 AND 24 THEN '18_24THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 25 AND 44 THEN '25_44THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN 45 AND 59 THEN '45_59THN'
                WHEN EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) >= 60 THEN '60THN'
            END AS "USIA",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '4' THEN 1 ELSE 0 END AS "OPOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '4' THEN 1 ELSE 0 END AS "ONEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '1' THEN 1 ELSE 0 END AS "APOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '1' THEN 1 ELSE 0 END AS "ANEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '2' THEN 1 ELSE 0 END AS "BPOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '2' THEN 1 ELSE 0 END AS "BNEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '3' THEN 1 ELSE 0 END AS "ABPOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '3' THEN 1 ELSE 0 END AS "ABNEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '5' THEN 1 ELSE 0 END AS "TDKTAHUPOSBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                  AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '5' THEN 1 ELSE 0 END AS "TDKTAHUNEGBARU",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '4' THEN 1 ELSE 0 END AS "OPOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '4' THEN 1 ELSE 0 END AS "ONEG",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '1' THEN 1 ELSE 0 END AS "APOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '1' THEN 1 ELSE 0 END AS "ANEG",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '2' THEN 1 ELSE 0 END AS "BPOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '2' THEN 1 ELSE 0 END AS "BNEG",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '3' THEN 1 ELSE 0 END AS "ABPOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '3' THEN 1 ELSE 0 END AS "ABNEG",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '1'
                      AND tmcp.ref_goldar_rgd_kode = '5' THEN 1 ELSE 0 END AS "TDKTAHUPOS",
            CASE WHEN tmcp.tmcp_tgl_registrasi NOT BETWEEN to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
                                                      AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
                      AND COALESCE(tmcp.tmcp_rhesus, '1') = '2'
                      AND tmcp.ref_goldar_rgd_kode = '5' THEN 1 ELSE 0 END AS "TDKTAHUNEG",
            ROW_NUMBER() OVER (
                PARTITION BY mpd.mpd_no_kartu
                ORDER BY tmcp.tmcp_tgl_registrasi ASC
            ) AS ordernumber
        FROM mst_pendonor_darah mpd
        JOIN trans_med_check_pendonor tmcp
          ON tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
        WHERE tmcp.tmcp_tgl_registrasi BETWEEN
              to_timestamp(tglreg1, 'DD-MM-YYYY HH24:MI')
          AND to_timestamp(tglreg2, 'DD-MM-YYYY HH24:MI')
          AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
        GROUP BY
            mpd.mpd_no_kartu,
            mpd.mpd_tgl_lhr,
            tmcp.tmcp_tgl_registrasi,
            tmcp.tmcp_rhesus,
            tmcp.ref_goldar_rgd_kode,
            tmcp.tmcp_tgl_registrasi
    ) AS xxx
    WHERE xxx.ordernumber = 1
    GROUP BY xxx."USIA"
    ORDER BY xxx."USIA";
$$ LANGUAGE sql;

-- Dumping structure for function public.months_between
CREATE OR REPLACE FUNCTION "months_between"(date1 TIMESTAMP, date2 TIMESTAMP) RETURNS NUMERIC AS $$
DECLARE
    years_diff INT;
    months_diff INT;
    days_diff INT;
BEGIN
    years_diff := EXTRACT(YEAR FROM age(date1, date2));
    months_diff := EXTRACT(MONTH FROM age(date1, date2));
    days_diff := EXTRACT(DAY FROM age(date1, date2));

    RETURN (years_diff * 12 + months_diff) + (days_diff / 30.0);
END;
$$ LANGUAGE plpgsql;

-- Dumping structure for function public.months_between
CREATE OR REPLACE FUNCTION "months_between"(date1 DATE, date2 DATE) RETURNS NUMERIC AS $$
DECLARE
    years_diff INT;
    months_diff INT;
    days_diff INT;
BEGIN
    years_diff := EXTRACT(YEAR FROM age(date1, date2));
    months_diff := EXTRACT(MONTH FROM age(date1, date2));
    days_diff := EXTRACT(DAY FROM age(date1, date2));

    RETURN (years_diff * 12 + months_diff) + (days_diff / 30.0);
END;
$$ LANGUAGE plpgsql;

-- Dumping structure for function public.nvl
CREATE OR REPLACE FUNCTION "nvl"(value1 anycompatible, value2 anycompatible) RETURNS anycompatible AS $$
    SELECT COALESCE(value1, value2);
$$ LANGUAGE sql IMMUTABLE;
