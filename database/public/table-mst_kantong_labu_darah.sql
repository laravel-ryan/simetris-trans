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

-- Dumping structure for table public.mst_kantong_labu_darah
CREATE TABLE IF NOT EXISTS "mst_kantong_labu_darah" (
	"mkld_kode" VARCHAR(5) NOT NULL,
	"mst_barang_mb_kode" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"mkld_nama_barang" VARCHAR(100) NOT NULL,
	"mkld_pabrik" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"ref_antikog_labu_darah_rald_kd" VARCHAR(2) NOT NULL,
	"mkld_no_ce" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mkld_no_reg_akl" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mkld_volume" NUMERIC(7,2) NULL DEFAULT NULL::numeric,
	"ref_jns_kant_uptd_rjku_kode" VARCHAR(3) NULL DEFAULT NULL::character varying,
	"mkld_berat_komp_sel_drh_merah" NUMERIC(7,2) NULL DEFAULT NULL::numeric,
	"mkld_berat_komp_trombosit" NUMERIC(7,2) NULL DEFAULT NULL::numeric,
	"mkld_berat_komp_plasma" NUMERIC(7,2) NULL DEFAULT NULL::numeric,
	"mkld_is_aktif" CHAR(1) NOT NULL,
	"mkld_insertdate" TIMESTAMP NOT NULL,
	"mkld_userinsert" BIGINT NOT NULL,
	"mkld_lastupdate" TIMESTAMP NOT NULL,
	"mkld_userupdate" BIGINT NOT NULL,
	"mkld_is_batal" CHAR(1) NOT NULL,
	"mkld_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mkld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"mkld_userbatal" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("mkld_kode"),
	CONSTRAINT "MST_KANTONG_LABU_DARAH_R03" FOREIGN KEY ("ref_antikog_labu_darah_rald_kd") REFERENCES "ref_antikogulan_labu_darah" ("rald_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_KANTONG_LABU_DARAH_R04" FOREIGN KEY ("ref_jns_kant_uptd_rjku_kode") REFERENCES "ref_jenis_kantong_uptd" ("rjku_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('6', NULL, 'WEGO Triple 350', 'SWG', '1', NULL, NULL, 350, '003', 37, 29, 31, '1', now(), 2510, now(), 2499, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('11', NULL, 'JMS Triple 350', 'JMS', '1', '0240525001', NULL, 350, '003', 34, 28, 30, '1', now(), 2736, now(), 2736, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('14', NULL, 'JMS Triple 450', 'JMS', '1', NULL, NULL, 450, '003', 40, 29, 31, '1', now(), 2494, now(), 2511, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('3', NULL, 'HL Double 350', 'HLL', '1', NULL, NULL, 350, '002', 34, NULL, 30, '1', now(), 6187, now(), 2510, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('4', NULL, 'TA Haemonetics w/Filter', 'HCSC', '2', NULL, NULL, 1000, '003', NULL, 40, 30, '1', now(), 6187, now(), 2510, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('17', NULL, 'MITRA Double 350', 'JM&CO', '1', NULL, NULL, 350, '002', 34, NULL, 30, '1', now(), 2494, now(), 2511, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('1', NULL, 'HL Triple 450', 'HLL', '1', NULL, NULL, 450, '003', 40, 29, 31, '1', now(), 6187, now(), 2510, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('12', NULL, 'HL Triple 350', 'HLL', '1', NULL, NULL, 350, '003', 34, 28, 30, '1', now(), 2499, now(), 2494, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('13', NULL, 'I CONTROL', NULL, '1', NULL, NULL, 350, '003', 31, NULL, NULL, '1', now(), 2499, now(), 2499, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('15', NULL, 'ZONTIC ', NULL, '1', '-', '-', 350, '002', 34, NULL, 30, '1', now(), 2511, now(), 2511, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('18', NULL, 'MITRA Triple 350', 'JM&CO', '1', NULL, NULL, 350, '003', 34, 28, 30, '1', now(), 2494, now(), 2511, '0', NULL, NULL, NULL);
INSERT INTO mst_kantong_labu_darah (mkld_kode, mst_barang_mb_kode, mkld_nama_barang, mkld_pabrik, ref_antikog_labu_darah_rald_kd, mkld_no_ce, mkld_no_reg_akl, mkld_volume, ref_jns_kant_uptd_rjku_kode, mkld_berat_komp_sel_drh_merah, mkld_berat_komp_trombosit, mkld_berat_komp_plasma, mkld_is_aktif, mkld_insertdate, mkld_userinsert, mkld_lastupdate, mkld_userupdate, mkld_is_batal, mkld_ket_batal, mkld_bataldate, mkld_userbatal) VALUES ('20', NULL, 'FA Fresenius Kabi AMICORE', 'FRE', '2', NULL, NULL, 200, '001', NULL, 40, 30, '1', now(), 2511, now(), 2511, '0', NULL, NULL, NULL);




-- Dumping data for table public.mst_kantong_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
