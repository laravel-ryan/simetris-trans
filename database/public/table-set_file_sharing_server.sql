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

-- Dumping structure for table public.set_file_sharing_server
CREATE TABLE IF NOT EXISTS "set_file_sharing_server" (
	"sfsserv_kode" VARCHAR(5) NOT NULL,
	"sfsserv_nama_fungsi" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"sfsserv_lokasi_server" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"sfsserv_lokasi_lokal" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"sfsserv_username" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"sfsserv_password" VARCHAR(100) NULL DEFAULT NULL::character varying,
	"sfsserv_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"sfsserv_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"sfsserv_userupdate" BIGINT NULL DEFAULT NULL,
	"sfsserv_folder" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"sfsserv_port" VARCHAR(8) NULL DEFAULT NULL::character varying,
	"mst_vendor_app_mva_kode" VARCHAR(2) NULL DEFAULT NULL::character varying,
	"sfsserv_tgl_awal" TIMESTAMP NULL DEFAULT NULL,
	"sfsserv_tgl_akhir" TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY ("sfsserv_kode")
);
CREATE INDEX IF NOT EXISTS "SFSSERV_MVA_KODE" ON "set_file_sharing_server" ("mst_vendor_app_mva_kode");

-- Dumping data for table public.set_file_sharing_server: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
