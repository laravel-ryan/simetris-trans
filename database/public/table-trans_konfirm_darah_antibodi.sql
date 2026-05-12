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

-- Dumping structure for table public.trans_konfirm_darah_antibodi
CREATE TABLE IF NOT EXISTS "trans_konfirm_darah_antibodi" (
	"tkda_id" BIGINT NOT NULL,
	"tkda_no_pemeriksaan" VARCHAR(20) NOT NULL,
	"tkda_tgl_pemeriksaan" TIMESTAMP NOT NULL,
	"tkda_pegawai_periksa" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tkda_pegawai_cek" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"ref_alat_uptd_rau_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"tkda_no_lot_reagent" VARCHAR(10) NULL DEFAULT NULL::character varying,
	"tkda_tgl_exp_reagent" TIMESTAMP NULL DEFAULT NULL,
	"tkda_final" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tkda_is_batal" CHAR(1) NULL DEFAULT NULL::bpchar,
	"ref_alasan_rals_kode" VARCHAR(5) NULL DEFAULT NULL::character varying,
	"tkda_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tkda_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tkda_userbatal" BIGINT NULL DEFAULT NULL,
	"tkda_insertdate" TIMESTAMP NULL DEFAULT NULL,
	"tkda_userinsert" BIGINT NULL DEFAULT NULL,
	"tkda_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tkda_userupdate" BIGINT NULL DEFAULT NULL
);

-- Dumping data for table public.trans_konfirm_darah_antibodi: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
