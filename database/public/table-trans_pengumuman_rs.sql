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

-- Dumping structure for table public.trans_pengumuman_rs
CREATE TABLE IF NOT EXISTS "trans_pengumuman_rs" (
	"tprs_id" BIGINT NOT NULL,
	"tprs_judul" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"tprs_ringkasan" VARCHAR(1000) NULL DEFAULT NULL::character varying,
	"tprs_isi" VARCHAR(4000) NULL DEFAULT NULL::character varying,
	"tprs_kategori" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tprs_tgl_awal_tampil" TIMESTAMP NULL DEFAULT NULL,
	"tprs_tgl_akhir_tampil" TIMESTAMP NULL DEFAULT NULL,
	"tprs_mu_id" BIGINT NULL DEFAULT NULL,
	"tprs_lokasi_image" VARCHAR(255) NULL DEFAULT NULL::character varying,
	"tprs_isaktif" CHAR(1) NULL DEFAULT NULL::bpchar,
	"tprs_lastupdate" TIMESTAMP NULL DEFAULT NULL,
	"tprs_userupdate" BIGINT NULL DEFAULT NULL,
	"tprs_warna" VARCHAR(60) NULL DEFAULT NULL::character varying,
	"tprs_mg_id" BIGINT NULL DEFAULT NULL,
	PRIMARY KEY ("tprs_id")
);

-- Dumping data for table public.trans_pengumuman_rs: -1 rows

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
