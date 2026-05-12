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

-- Dumping structure for table public.trans_kirim_labu_darah_uptd
CREATE TABLE IF NOT EXISTS "trans_kirim_labu_darah_uptd" (
	"tkldu_id" BIGINT NOT NULL,
	"tkldu_no_dokumen_kirim" VARCHAR(30) NOT NULL,
	"tkldu_tgl_dokumen_kirim" TIMESTAMP NOT NULL,
	"tkldu_is_kirim_labu" CHAR(1) NOT NULL,
	"tkldu_is_kirim_sample" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_kirim" VARCHAR(5) NOT NULL,
	"tkldu_isbatal" CHAR(1) NOT NULL,
	"tkldu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tkldu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"tkldu_userbatal" BIGINT NULL DEFAULT NULL,
	"tkldu_insertdate" TIMESTAMP NOT NULL,
	"tkldu_userinsert" BIGINT NOT NULL,
	"tkldu_lastupdate" TIMESTAMP NOT NULL,
	"tkldu_userupdate" BIGINT NOT NULL,
	"tkldu_isfinal" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_cek" VARCHAR(5) NULL DEFAULT NULL::character varying,
	PRIMARY KEY ("tkldu_id")
);

-- Dumping data for table public.trans_kirim_labu_darah_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
