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

-- Dumping structure for table public.mst_ppkrs
CREATE TABLE IF NOT EXISTS "mst_ppkrs" (
	"mppkrs_kode" VARCHAR(10) NOT NULL,
	"mppkrs_nama" VARCHAR(200) NULL DEFAULT NULL::character varying,
	"mppkrs_alamat" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"mppkrs_notelp" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"mppkrs_cp" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"mppkrs_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"mppkrs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"mppkrs_userupdate" BIGINT NULL DEFAULT NULL,
	"ref_jenis_ppk_rjppk_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"mppkrs_kode_kemenkes" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"mppkrs_is_bpjs" CHAR(1) NOT NULL,
	"ref_propinsi_rpr_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_kotakab_rko_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mppkrs_email" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mppkrs_kode_ahs" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"ref_kecamatan_rkc_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_kelurahan_rkl_kode" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"ref_negara_rne_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("mppkrs_kode")
);
CREATE INDEX IF NOT EXISTS "MPPKRS_KODE_KEMENKES" ON "mst_ppkrs" ("mppkrs_kode_kemenkes");
CREATE INDEX "MPPKRS_RJPPK_KODE" ON "mst_ppkrs" ("ref_jenis_ppk_rjppk_kode");
CREATE INDEX "MPPKRS_RKO_KODE" ON "mst_ppkrs" ("ref_kotakab_rko_kode");
CREATE INDEX "MPPKRS_RPR_KODE" ON "mst_ppkrs" ("ref_propinsi_rpr_kode");
CREATE INDEX "NAMA_PPK_IDX" ON "mst_ppkrs" ("mppkrs_nama");

-- Dumping data for table public.mst_ppkrs: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
