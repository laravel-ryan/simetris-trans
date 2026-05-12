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
	"mst_pabrik_mpbrk_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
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
	CONSTRAINT "MST_KANTONG_LABU_DARAH_R01" FOREIGN KEY ("mst_barang_mb_kode") REFERENCES "mst_barang" ("mb_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_KANTONG_LABU_DARAH_R03" FOREIGN KEY ("ref_antikog_labu_darah_rald_kd") REFERENCES "ref_antikogulan_labu_darah" ("rald_kode") ON UPDATE NO ACTION ON DELETE NO ACTION,
	CONSTRAINT "MST_KANTONG_LABU_DARAH_R04" FOREIGN KEY ("ref_jns_kant_uptd_rjku_kode") REFERENCES "ref_jenis_kantong_uptd" ("rjku_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);
CREATE INDEX IF NOT EXISTS "MKLD_MB_KODE" ON "mst_kantong_labu_darah" ("mst_barang_mb_kode");

-- Dumping data for table public.mst_kantong_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
