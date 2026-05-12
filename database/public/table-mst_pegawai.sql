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

-- Dumping structure for table public.mst_pegawai
CREATE TABLE IF NOT EXISTS "mst_pegawai" (
	"mpg_kode" VARCHAR(5) NOT NULL,
	"mpg_tipe_pegawai" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_handkey" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpg_gelar_depan" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpg_gelar_belakang" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mpg_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_nick" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_nip" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_noktp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_noaskes" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_alamat" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpg_kodepos" VARCHAR(6) NULL DEFAULT NULL::character varying,
	"mpg_jk" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_tinggi" BIGINT NULL DEFAULT NULL,
	"mpg_berat" BIGINT NULL DEFAULT NULL,
	"mpg_no_telp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpg_hp" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpg_hp2" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpg_email" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mpg_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_agama_rag_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_marital_rma_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_goldar_rgd_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mst_smf_msmf_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_is_verif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_jenis_pegawai_rjpg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_tmp_lahir" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_tgl_lahir" TIMESTAMP NULL DEFAULT NULL,
	"mps_is_wna" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_rt" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_rw" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_propinsi_rpr_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"ref_kecamatan_rkc_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mpg_hobi" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"ref_bentuk_rbt_rbr_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_bentuk_muka_rbm_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"ref_warna_kulit_rwk_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mpg_ciri_khusus" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpg_cacat_tubuh" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"mpg_keterangan" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"ref_status_peg_rspg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_inisial" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_no_npwp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_is_meninggal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_is_gunakan_eprescribing" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_is_allow_remun" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_id_kartu" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_jml_anak" BIGINT NULL DEFAULT NULL,
	"mps_is_smf_default" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_sub_smf_mssmf_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_ttd" BYTEA NULL DEFAULT NULL,
	"mpg_nama_kartu" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpg_foto" BYTEA NULL DEFAULT NULL,
	"mpg_paraf" BYTEA NULL DEFAULT NULL,
	"mpg_status_pelayanan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_uid_kartu" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_is_pensiun" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_file_berkas_pendaftaran" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mpg_tgl_update_kartu" TIMESTAMP NULL DEFAULT NULL,
	"mpg_profil_singkat" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"mpg_foto_publish" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"mpg_email_instansi" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_nama_ibu" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_is_allow_wfh" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_norm" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpg_is_punya_komorbid" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_jenis_peny_kom_rjpk_kode" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_is_vaksin" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_prod_imunisasi_mpi_kode" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_tgl_vaksin" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_status_pemberian_gaji" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mpg_nama_npwp" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"mpg_userinsert" BIGINT NULL DEFAULT NULL,
	"mpg_no_karpeg" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_no_nidk" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpg_id_ihs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"set_file_shar_serv_sfsserv_kod" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_sub_tipe_pegawai" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mpg_tgl_vaksin_hepatitis_b" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpg_foto_2" BYTEA NULL DEFAULT NULL
);

-- Dumping data for table public.mst_pegawai: -1 rows
INSERT INTO "mst_pegawai" ("mpg_kode", "mpg_tipe_pegawai", "mpg_handkey", "mpg_gelar_depan", "mpg_gelar_belakang", "mpg_nama", "mpg_nick", "mpg_nip", "mpg_noktp", "mpg_noaskes", "mpg_alamat", "mpg_kodepos", "mpg_jk", "mpg_tinggi", "mpg_berat", "mpg_no_telp", "mpg_hp", "mpg_hp2", "mpg_email", "mpg_isaktif", "mpg_lastupdate", "mpg_userupdate", "ref_kelurahan_rkl_kode", "ref_agama_rag_kode", "ref_marital_rma_kode", "ref_goldar_rgd_kode", "mst_smf_msmf_kode", "mpg_is_verif", "ref_jenis_pegawai_rjpg_kode", "mpg_tmp_lahir", "mpg_tgl_lahir", "mps_is_wna", "ref_negara_rne_kode", "mpg_rt", "mpg_rw", "ref_propinsi_rpr_kode", "ref_kotakab_rko_kode", "ref_kecamatan_rkc_kode", "mpg_hobi", "ref_bentuk_rbt_rbr_kode", "ref_bentuk_muka_rbm_kode", "ref_warna_kulit_rwk_kode", "mpg_ciri_khusus", "mpg_cacat_tubuh", "mpg_keterangan", "ref_status_peg_rspg_kode", "mpg_inisial", "mpg_no_npwp", "mpg_is_meninggal", "mpg_is_gunakan_eprescribing", "mpg_is_allow_remun", "mpg_id_kartu", "mpg_jml_anak", "mps_is_smf_default", "mst_sub_smf_mssmf_kode", "mpg_ttd", "mpg_nama_kartu", "mpg_foto", "mpg_paraf", "mpg_status_pelayanan", "mpg_uid_kartu", "mpg_is_pensiun", "mpg_file_berkas_pendaftaran", "mpg_tgl_update_kartu", "mpg_profil_singkat", "mpg_foto_publish", "mpg_email_instansi", "mpg_nama_ibu", "mpg_is_allow_wfh", "mpg_norm", "mpg_is_punya_komorbid", "ref_jenis_peny_kom_rjpk_kode", "mpg_is_vaksin", "mst_prod_imunisasi_mpi_kode", "mpg_tgl_vaksin", "mpg_status_pemberian_gaji", "mpg_nama_npwp", "mpg_insertdate", "mpg_userinsert", "mpg_no_karpeg", "mpg_no_nidk", "mpg_id_ihs", "set_file_shar_serv_sfsserv_kod", "mpg_sub_tipe_pegawai", "mpg_tgl_vaksin_hepatitis_b", "mpg_foto_2") VALUES
	('1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
