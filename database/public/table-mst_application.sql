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

-- Dumping structure for table public.mst_application
CREATE TABLE IF NOT EXISTS "mst_application" (
	"ma_id" INTEGER NOT NULL,
	"ma_nama" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"ma_keterangan" VARCHAR(200) NULL DEFAULT NULL::character varying,
	"ma_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"ma_userupdate" INTEGER NULL DEFAULT NULL,
	"ma_kode_warna" VARCHAR(25) NULL DEFAULT NULL::character varying,
	"ma_nama_folder" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"ma_isaktif" CHAR(1) NOT NULL,
	"ma_urutan" INTEGER NULL DEFAULT NULL,
	"ma_server" VARCHAR(50) NULL DEFAULT NULL::character varying,
	"ma_jenis_aplikasi" CHAR(1) NULL DEFAULT NULL::bpchar,
	PRIMARY KEY ("ma_id")
);

-- Dumping data for table public.mst_application: -1 rows
INSERT INTO "mst_application" ("ma_id", "ma_nama", "ma_keterangan", "ma_lastupdate", "ma_userupdate", "ma_kode_warna", "ma_nama_folder", "ma_isaktif", "ma_urutan", "ma_server", "ma_jenis_aplikasi") VALUES
	(31, 'UPTD', 'Aplikasi UPTD (Unit Pelayanan Transfusi Darah)', '2016-11-17 09:48:10', 42, NULL, 'uptd', '1', NULL, NULL, '1');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
