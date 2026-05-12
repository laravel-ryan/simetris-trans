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

-- Dumping structure for table public.det_mst_kantong_labu_darah
CREATE TABLE IF NOT EXISTS "det_mst_kantong_labu_darah" (
	"dmkld_kode" VARCHAR(5) NOT NULL,
	"mst_kant_labu_darah_mkld_kd" VARCHAR(5) NOT NULL,
	"dmkld_no_lot" VARCHAR(100) NOT NULL,
	"dmkld_tgl_ed" TIMESTAMP NOT NULL,
	"dmkld_is_aktif" CHAR(1) NOT NULL,
	"dmkld_insertdate" TIMESTAMP NOT NULL,
	"dmkld_userinsert" BIGINT NOT NULL,
	"dmkld_lastupdate" TIMESTAMP NOT NULL,
	"dmkld_userupdate" BIGINT NOT NULL,
	"dmkld_is_batal" CHAR(1) NOT NULL,
	"dmkld_ket_batal" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"dmkld_bataldate" TIMESTAMP NULL DEFAULT NULL,
	"dmkld_userbatal" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("dmkld_kode"),
	CONSTRAINT "DET_MST_KANTONG_LABU_DARAH_R01" FOREIGN KEY ("mst_kant_labu_darah_mkld_kd") REFERENCES "mst_kantong_labu_darah" ("mkld_kode") ON UPDATE NO ACTION ON DELETE NO ACTION
);

-- Dumping data for table public.det_mst_kantong_labu_darah: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
