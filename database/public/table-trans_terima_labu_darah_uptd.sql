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

-- Dumping structure for table public.trans_terima_labu_darah_uptd
CREATE TABLE IF NOT EXISTS "trans_terima_labu_darah_uptd" (
	"ttldu_id" BIGINT NOT NULL,
	"ttldu_no_dokumen_terima" VARCHAR(30) NOT NULL,
	"ttldu_tgl_dokumen_terima" TIMESTAMP NOT NULL,
	"ttldu_jenis_terima" CHAR(1) NOT NULL,
	"mst_pegawai_mpg_kode_terima" VARCHAR(5) NOT NULL,
	"ttldu_isbatal" CHAR(1) NOT NULL,
	"ttldu_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"ttldu_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"ttldu_userbatal" BIGINT NULL DEFAULT NULL,
	"ttldu_insertdate" TIMESTAMP NOT NULL,
	"ttldu_userinsert" BIGINT NOT NULL,
	"ttldu_lastupdate" TIMESTAMP NOT NULL,
	"ttldu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("ttldu_id")
);

-- Dumping data for table public.trans_terima_labu_darah_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
