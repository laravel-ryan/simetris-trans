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

-- Dumping structure for table public.trans_kegiatan_uptd
CREATE TABLE IF NOT EXISTS "trans_kegiatan_uptd" (
	"tku_id" BIGINT NOT NULL,
	"tku_nama_penyelenggara" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tku_nama_kegiatan" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"tku_lokasi" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tku_tgl_mulai" TIMESTAMP NULL DEFAULT NULL,
	"tku_tgl_selesai" TIMESTAMP NULL DEFAULT NULL,
	"tku_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tku_insertdate" TIMESTAMP NOT NULL,
	"tku_userinsert" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tku_id")
);

-- Dumping data for table public.trans_kegiatan_uptd: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
