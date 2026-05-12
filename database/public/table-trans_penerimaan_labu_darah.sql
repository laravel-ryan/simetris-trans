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

-- Dumping structure for table public.trans_penerimaan_labu_darah
CREATE TABLE IF NOT EXISTS "trans_penerimaan_labu_darah" (
	"tpld_id" BIGINT NOT NULL,
	"mst_barang_mb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"tpld_kode_labu" VARCHAR(30) NOT NULL,
	"ref_jenis_darah_rjdrh_kode" VARCHAR(20) NOT NULL,
	"tpld_status_penerimaan" VARCHAR(1) NOT NULL,
	"tpld_status_labu" VARCHAR(2) NOT NULL,
	"tpld_tgl_penerimaan" TIMESTAMP NULL DEFAULT NULL,
	"tpld_tgl_mutasi_terakhir" TIMESTAMP NULL DEFAULT NULL,
	"mst_ruang_rs_msrrs_kode" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"tpld_tgl_ed_labu" TIMESTAMP NULL DEFAULT NULL,
	"tpld_insertdate" TIMESTAMP NOT NULL,
	"tpld_userinsert" BIGINT NOT NULL,
	"tpld_lastupdate" TIMESTAMP NOT NULL,
	"tpld_userupdate" BIGINT NOT NULL,
	"tpld_norak" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"ref_volume_labu_drh_rvlb_kd" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tpld_volume_lain" NUMERIC(17,2) NULL DEFAULT NULL::numeric,
	"tpld_status_apheresis" CHAR(1) NOT NULL DEFAULT '0',
	"ref_jns_kant_uptd_rjku_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tpld_status_lokasi_labu" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tpld_kode_fisik" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tpld_is_ppk_lain" CHAR(1) NOT NULL DEFAULT '0',
	"mst_ppkrs_mppkrs_kode" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tpld_nama_ppk" VARCHAR(200) NULL DEFAULT NULL::character varying,
	"trans_med_checkup_tmcp_id" BIGINT NULL DEFAULT NULL,
	"tpld_is_batal" CHAR(1) NOT NULL DEFAULT '0',
	"tpld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tpld_userbatal" BIGINT NULL DEFAULT NULL,
	"tpld_kode_labu_asal" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_goldar_rgd_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"tpld_rhesus" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tpld_tgl_aftaf_drh_luar_rs" TIMESTAMP NULL DEFAULT NULL,
	"tpld_tgl_priksa_drh_luar_rs" TIMESTAMP NULL DEFAULT NULL,
	"tr_pnrm_drh_lrs_tpdlrs_id" BIGINT NULL DEFAULT NULL,
	"tpld_no_lot_aftap" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tpld_merk_kantong" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tpld_durasi_aftap" BIGINT NULL DEFAULT NULL,
	"tpld_no_blood_mixer" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"tpld_no_bed_donor" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mst_pegawai_mpg_kode_aftap" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tpld_nama_petugas_aftap" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tpld_kondisi_kemasan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tpld_warna_antikoagulan" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tpld_kelembaban_kantong" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tpld_kondisi_jarum" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tpld_kondisi_selang" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_lok_proses_uptd_rlpu_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tpld_status_release" CHAR(1) NOT NULL DEFAULT '1',
	"tpld_tgl_status_release" TIMESTAMP NULL DEFAULT NULL,
	"tpld_tgl_olah" TIMESTAMP NULL DEFAULT NULL,
	"tpld_is_for_fractionation" CHAR(1) NOT NULL DEFAULT '0',
	"mst_tmp_cool_brg_rs_mtcbrs_kd" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tpld_no_baris" BIGINT NULL DEFAULT NULL,
	"det_mst_kant_labu_drh_dmkld_kd" VARCHAR(5) NULL DEFAULT NULL::character varying
);
CREATE INDEX "trans_penerimaan_labu_darah_tpld_kode_labu_tpld_id_idx" ON "trans_penerimaan_labu_darah" ("tpld_kode_labu", "tpld_id");
CREATE INDEX "trans_penerimaan_labu_darah_tpld_kode_labu_tpld_id_idx1" ON "trans_penerimaan_labu_darah" ("tpld_kode_labu", "tpld_id");
CREATE INDEX "trans_penerimaan_labu_darah_tmcp_id_idx" ON "trans_penerimaan_labu_darah" ("trans_med_checkup_tmcp_id", "tpld_id");

-- Dumping data for table public.trans_penerimaan_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
