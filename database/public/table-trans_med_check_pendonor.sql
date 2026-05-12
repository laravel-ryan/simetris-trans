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

-- Dumping structure for table public.trans_med_check_pendonor
CREATE TABLE IF NOT EXISTS "trans_med_check_pendonor" (
	"tmcp_id" BIGINT NOT NULL,
	"tmcp_tgl_med_check" TIMESTAMP NULL DEFAULT NULL,
	"mst_pend_drh_mpd_no_kartu" VARCHAR(15) NOT NULL,
	"tmcp_jenis_donor" CHAR(1) NOT NULL,
	"tmcp_is_luar_rs" CHAR(1) NOT NULL,
	"tmcp_norm" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"tmcp_nama_pasien" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmcp_nama_rs" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmcp_bb" BIGINT NULL DEFAULT NULL,
	"tmcp_tb" BIGINT NULL DEFAULT NULL,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tmcp_rhesus" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmcp_tekanan_darah_atas" BIGINT NULL DEFAULT NULL,
	"tmcp_tekanan_darah_bawah" BIGINT NULL DEFAULT NULL,
	"tmcp_tgl_donasi_terakhir" TIMESTAMP NULL DEFAULT NULL,
	"tmcp_donasi_ke" BIGINT NULL DEFAULT NULL,
	"tmcp_uptd_muptd_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tmcp_status_diterima" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_pegawai_mpg_kode_hb" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tmcp_nama_petugas_hb" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_aftap" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tmcp_nama_petugas_aftap" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_dkt" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tmcp_nama_petugas_dkt" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmcp_isbatal" CHAR(1) NOT NULL,
	"tmcp_ket_batal" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmcp_insertdate" TIMESTAMP NOT NULL,
	"tmcp_userinsert" BIGINT NOT NULL,
	"tmcp_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tpbyr_userbatal" BIGINT NULL DEFAULT NULL,
	"tmcp_lastupdate" TIMESTAMP NOT NULL,
	"tmcp_userupdate" BIGINT NOT NULL,
	"tmcp_alasan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tmcp_hb" NUMERIC(5,2) NULL DEFAULT NULL::numeric,
	"tmcp_status_diterima_labu" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tmcp_alasan_labu" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"ref_volume_labu_drh_rvlb_kd" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tmcp_status_apheresis" CHAR(1) NOT NULL,
	"tmcp_volume_labu" BIGINT NULL DEFAULT NULL,
	"ref_jns_kant_uptd_rjku_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mst_peg_resident_mpres_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tmcp_is_resident" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmcp_tgl_registrasi" TIMESTAMP NULL DEFAULT NULL,
	"ref_alasan_rals_kode_med_check" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tmcp_is_mobile_unit" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mst_kel_donor_drh_mkdd_kd" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trans_agenda_uptd_taum_id" BIGINT NULL DEFAULT NULL,
	"tmcp_lokasi_donor" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tmcp_no_lot_reagensia" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmcp_ed_lot_reagensia" TIMESTAMP NULL DEFAULT NULL,
	"tmcp_no_lot_reagen_rhesus" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tmcp_ed_lot_reagen_rhesus" TIMESTAMP NULL DEFAULT NULL,
	"tmcp_anamnesa" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_priksa" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"trans_kunj_pasien_tkpas_id" BIGINT NULL DEFAULT NULL,
	"trans_labu_darah_tlabudrh_id" BIGINT NULL DEFAULT NULL,
	"trans_req_donor_darah_trdd_id" CHAR(32) NULL DEFAULT NULL::bpchar,
	"ref_penangguhan_donor_rpd_kd" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tmcp_is_cekal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_als_cekal_dnr_drh_racdd_kd" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tmcp_is_cekal_permanen" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tmcp_jml_hari_cekal" BIGINT NULL DEFAULT NULL
);
CREATE INDEX "trans_med_check_pendonor_mst_pend_drh_mpd_no_kartu_tmcp_id_idx" ON "trans_med_check_pendonor" ("mst_pend_drh_mpd_no_kartu", "tmcp_id");

-- Dumping data for table public.trans_med_check_pendonor: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
