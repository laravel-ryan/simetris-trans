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

-- Dumping structure for table public.mst_penerima_donor_uptd
CREATE TABLE IF NOT EXISTS "mst_penerima_donor_uptd" (
	"mpdu_kode" VARCHAR(10) NOT NULL,
	"mpdu_is_pasien_rs" CHAR(1) NOT NULL,
	"mpdu_nomr" VARCHAR(15) NULL DEFAULT NULL::character varying,
	"mpdu_nama" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpdu_tmp_lhr" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"mpdu_tgl_lhr" TIMESTAMP NULL DEFAULT NULL,
	"mpdu_gender" CHAR(1) NOT NULL,
	"mpdu_notelp" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpdu_noident" VARCHAR(30) NULL DEFAULT NULL::character varying,
	"mpdu_alamat" VARCHAR(500) NULL DEFAULT NULL::character varying,
	"ref_goldar_rgd_kode" VARCHAR(5) NOT NULL,
	"mpdu_insertdate" TIMESTAMP NOT NULL,
	"mpdu_userinsert" BIGINT NOT NULL,
	"mpdu_lastupdate" TIMESTAMP NOT NULL,
	"mpdu_userupdate" BIGINT NOT NULL,
	PRIMARY KEY ("mpdu_kode")
);

-- Dumping data for table public.mst_penerima_donor_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
