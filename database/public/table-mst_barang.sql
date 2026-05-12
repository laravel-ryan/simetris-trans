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

-- Dumping structure for table public.mst_barang
CREATE TABLE IF NOT EXISTS "mst_barang" (
	"mb_kode" VARCHAR(60) NOT NULL,
	"mb_kode_simak" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mst_gol_brg_mgb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mst_bid_brg_mbb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mst_kel_brg_mkb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mst_sub_kel_brg_msskb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mst_sub2_kel_brg_msskb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"ref_klas_brg_rkb_kode" VARCHAR(60) NOT NULL,
	"ref_satuan_brg_rsbrg_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mb_nama" VARCHAR(1000) NOT NULL,
	"mb_deskripsi" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"mb_isaktif" CHAR(1) NOT NULL,
	"mb_lastupdate" TIMESTAMP NOT NULL,
	"mb_userupdate" BIGINT NOT NULL,
	"mb_spesifikasi" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"mst_grup_sedia_mgp_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mb_kode_obat" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mb_is_obat" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mb_kode_rs" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mb_is_final" CHAR(1) NOT NULL,
	"ref_jns_perk_det_smk_rjpds_kod" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mst_grup_aset_mga_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mb_is_pelayanan" CHAR(1) NOT NULL,
	"mb_standar_waktu_maintenance" BIGINT NULL DEFAULT NULL,
	"mb_jenis_standar_waktu" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mb_kode_simak_gabung" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"ref_gnrk_br_medis_rgbrgm_kod" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mst_gdg_brg_persedia_mgbp_kd" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_jns_akun_persedia_rjap_kd" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"mb_foto_1" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mb_foto_2" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mb_foto_3" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mb_is_barang_range_farmasi" CHAR(1) NOT NULL,
	"mb_kode_sakti" VARCHAR(20) NULL DEFAULT NULL::character varying,
	"mst_rs_mrs_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("mb_kode"),
	UNIQUE ("mb_kode_rs"),
	UNIQUE ("mb_kode_simak_gabung")
);
CREATE INDEX IF NOT EXISTS "MB_KODE_OBAT" ON "mst_barang" ("mb_kode_obat");
CREATE INDEX "MB_KODE_SIMAK" ON "mst_barang" ("mb_kode_simak");
CREATE INDEX "MB_MBB_KODE" ON "mst_barang" ("mst_bid_brg_mbb_kode");
CREATE INDEX "MB_MGA_KODE" ON "mst_barang" ("mst_grup_aset_mga_kode");
CREATE INDEX "MB_MGB_KODE" ON "mst_barang" ("mst_gol_brg_mgb_kode");
CREATE INDEX "MB_MGP_KODE" ON "mst_barang" ("mst_grup_sedia_mgp_kode");
CREATE INDEX "MB_MKB_KODE" ON "mst_barang" ("mst_kel_brg_mkb_kode");
CREATE INDEX "MB_MSKB_KODE" ON "mst_barang" ("mst_sub_kel_brg_msskb_kode");
CREATE INDEX "MB_MSSKB_KODE" ON "mst_barang" ("mst_sub2_kel_brg_msskb_kode");
CREATE INDEX "MB_RJPDS_KOD" ON "mst_barang" ("ref_jns_perk_det_smk_rjpds_kod");
CREATE INDEX "MB_RKB_KODE" ON "mst_barang" ("ref_klas_brg_rkb_kode");
CREATE INDEX "MB_RSBRG_KODE" ON "mst_barang" ("ref_satuan_brg_rsbrg_kode");

-- Dumping data for table public.mst_barang: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
